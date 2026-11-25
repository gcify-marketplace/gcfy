<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Store;
use App\Support\VendorHub;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Vendor Hub "Bulk Update Stock": a CSV with a product code column and a stock column.
 *
 *   sku,name,stock          <- header row (column names, any order; "name" is ignored)
 *   GC-00101,Bond paper,25
 *
 * "sku" also accepts "product_id" / "code"; "stock" also accepts "quantity" / "qty".
 * The whole file is checked first: if any row is wrong, NOTHING is saved and the errors are listed.
 * Only products of the vendor's own store can be updated.
 */
class InventoryImportService
{
    public const MAX_ROWS = 2000;

    private const SKU_HEADERS = ['sku', 'product_id', 'product id', 'code', 'product code'];

    private const STOCK_HEADERS = ['stock', 'quantity', 'qty', 'stock_count', 'new stock'];

    /** CSV the vendor can fill in: every active / sold-out product with its current stock. */
    public static function template(Store $store): string
    {
        $out = fopen('php://temp', 'r+');
        fputcsv($out, ['sku', 'name', 'stock']);
        foreach (Product::where('store_id', $store->store_id)->whereIn('status', ['active', 'sold'])->orderBy('product_id')->get() as $p) {
            fputcsv($out, [VendorHub::sku($p->product_id), $p->name, $p->stock_count]);
        }
        rewind($out);

        return stream_get_contents($out);
    }

    /**
     * @return array<int, array{id:int, stock:int}> the updated products
     *
     * @throws ValidationException
     */
    public static function import(Store $store, UploadedFile $file): array
    {
        $rows = self::parse($file);
        $products = Product::where('store_id', $store->store_id)->whereIn('product_id', array_column($rows, 'id'))->get()->keyBy('product_id');

        $errors = [];
        foreach ($rows as $row) {
            if (! $products->has($row['id'])) {
                $errors[] = "Row {$row['line']}: ".VendorHub::sku($row['id']).' is not one of your products.';
            }
        }
        if ($errors !== []) {
            throw ValidationException::withMessages(['file' => array_slice($errors, 0, 5)]);
        }

        DB::transaction(function () use ($rows, $products) {
            foreach ($rows as $row) {
                $product = $products[$row['id']];
                $product->stock_count = $row['stock'];
                // A sold-out listing that gets stock again goes back on sale.
                if ($product->status === 'sold' && $row['stock'] > 0) {
                    $product->status = 'active';
                }
                $product->save();
            }
        });

        return array_map(fn ($r) => ['id' => $r['id'], 'stock' => $r['stock']], $rows);
    }

    /** @return array<int, array{line:int, id:int, stock:int}> */
    private static function parse(UploadedFile $file): array
    {
        $fail = fn (string|array $message) => throw ValidationException::withMessages(['file' => $message]);

        $handle = fopen($file->getRealPath(), 'r');
        $header = fgetcsv($handle);
        if (! $header) {
            $fail('The file is empty.');
        }

        // Excel saves a UTF-8 BOM in front of the first column name.
        $header = array_map(fn ($h) => strtolower(trim(preg_replace('/^\xEF\xBB\xBF/', '', (string) $h))), $header);
        $skuCol = self::column($header, self::SKU_HEADERS);
        $stockCol = self::column($header, self::STOCK_HEADERS);
        if ($skuCol === null || $stockCol === null) {
            $fail('The first row must name the columns, e.g. "sku,name,stock". Download the template to start.');
        }

        $rows = [];
        $errors = [];
        $seen = [];
        $line = 1;
        while (($cells = fgetcsv($handle)) !== false) {
            $line++;
            if ($cells === [null] || trim(implode('', $cells)) === '') {
                continue; // blank line
            }
            if (count($rows) >= self::MAX_ROWS) {
                $fail('Upload at most '.self::MAX_ROWS.' rows at a time.');
            }

            $id = VendorHub::productIdFromSku((string) ($cells[$skuCol] ?? ''));
            $stockRaw = trim((string) ($cells[$stockCol] ?? ''));

            if ($id === null) {
                $errors[] = "Row {$line}: \"".($cells[$skuCol] ?? '').'" is not a product code like GC-00101.';
            } elseif (! preg_match('/^\d{1,6}$/', $stockRaw) || (int) $stockRaw > 100000) {
                $errors[] = "Row {$line}: stock must be a whole number from 0 to 100000.";
            } elseif (isset($seen[$id])) {
                $errors[] = "Row {$line}: ".VendorHub::sku($id)." is listed twice (also row {$seen[$id]}).";
            } else {
                $seen[$id] = $line;
                $rows[] = ['line' => $line, 'id' => $id, 'stock' => (int) $stockRaw];
            }
        }
        fclose($handle);

        if ($errors !== []) {
            $fail(array_slice($errors, 0, 5));
        }
        if ($rows === []) {
            $fail('No product rows found under the header.');
        }

        return $rows;
    }

    private static function column(array $header, array $names): ?int
    {
        foreach ($header as $i => $name) {
            if (in_array($name, $names, true)) {
                return $i;
            }
        }

        return null;
    }
}
