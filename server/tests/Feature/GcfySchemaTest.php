<?php

namespace Tests\Feature;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\Notification;
use App\Models\Order;
use App\Models\PaymentMethod;
use App\Models\PayoutRequest;
use App\Models\Product;
use App\Models\Promotion;
use App\Models\Store;
use App\Models\StoreReport;
use App\Models\Tag;
use App\Models\User;
use App\Models\UserBlock;
use App\Models\UserPreference;
use App\Models\Voucher;
use App\Models\VoucherRedemption;
use App\Models\WishlistItem;
use App\Support\GcfySchema;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Tests\Concerns\SeedsCatalog;
use Tests\TestCase;

// The website's tables come from Jarell's database/schema/gcfy.sql (39 tables, 61 FKs).
class GcfySchemaTest extends TestCase
{
    use RefreshDatabase, SeedsCatalog;

    public function test_the_database_has_jarells_39_tables_and_61_foreign_keys(): void
    {
        $db = DB::connection()->getDatabaseName();
        $tables = collect(DB::select('SELECT TABLE_NAME AS t FROM information_schema.TABLES WHERE TABLE_SCHEMA = ?', [$db]))->pluck('t');

        foreach (GcfySchema::tables() as $table) {
            $this->assertContains($table, $tables, "table {$table} from gcfy.sql is missing");
        }
        $this->assertCount(39, GcfySchema::tables());

        $fks = DB::select('SELECT UPDATE_RULE AS u, DELETE_RULE AS d FROM information_schema.REFERENTIAL_CONSTRAINTS WHERE CONSTRAINT_SCHEMA = ?', [$db]);
        $this->assertCount(61, $fks);
        foreach ($fks as $fk) {
            $this->assertSame(['CASCADE', 'RESTRICT'], [$fk->u, $fk->d]);
        }
    }

    public function test_only_sections_0_and_1_are_used(): void
    {
        $statements = GcfySchema::statements();

        $this->assertCount(78, $statements); // 39 DROP + 39 CREATE, no INSERT / SELECT / UPDATE
        foreach ($statements as $s) {
            $this->assertMatchesRegularExpression('/^(CREATE|DROP) TABLE/i', $s);
        }
    }

    public function test_the_reader_handles_a_bom_and_explains_missing_markers(): void
    {
        $sql = "\xEF\xBB\xBF-- header\n-- 2. not this one (design notes)\nUSE gcfy;\nDROP TABLE IF EXISTS t;\nCREATE TABLE t (t_id INT PRIMARY KEY); -- note; with semicolon\n-- 2. SAMPLE DATA\nINSERT INTO t VALUES (1);";

        $this->assertSame(['DROP TABLE IF EXISTS t', 'CREATE TABLE t (t_id INT PRIMARY KEY)'], GcfySchema::statements($sql));

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('USE gcfy;');
        GcfySchema::statements("CREATE TABLE t (t_id INT);\n-- 2. SAMPLE DATA");
    }

    public function test_part_b_models_work_on_jarells_tables(): void
    {
        $store = Store::findOrFail(2);
        $buyer = User::factory()->create();
        $product = Product::findOrFail(2);

        // M:N products <-> tags through product_tags (with the is_main pivot column)
        $tag = Tag::create(['name' => 'CCS102']);
        $product->tags()->attach($tag->tag_id, ['is_main' => 1]);
        $this->assertSame('CCS102', $product->tags()->first()->name);
        $this->assertSame(1, (int) $product->tags()->first()->pivot->is_main);

        // M:N users <-> products (wishlist)
        WishlistItem::create(['user_id' => $buyer->user_id, 'product_id' => $product->product_id]);
        $this->assertSame(1, $buyer->wishlistItems()->count());
        $this->assertNotNull($buyer->wishlistItems()->first()->saved_at, 'saved_at comes from DEFAULT CURRENT_TIMESTAMP');

        // payment method -> payout request (the store comes through the payment method: 3NF)
        $method = PaymentMethod::create(['store_id' => $store->store_id, 'provider' => 'gcash', 'account_name' => 'EduStore', 'account_number' => '09170000000']);
        $payout = PayoutRequest::create(['payment_method_id' => $method->payment_method_id, 'amount' => 250]);
        $this->assertSame('pending', $payout->fresh()->status);
        $this->assertSame($store->store_id, $payout->paymentMethod->store_id);

        // promotion M:N products
        $promo = Promotion::create(['store_id' => $store->store_id, 'name' => 'Back to school', 'discount_percent' => 10]);
        $promo->products()->attach($product->product_id);
        $this->assertSame(1, $product->promotions()->count());

        // chat
        $conversation = Conversation::create(['buyer_id' => $buyer->user_id, 'store_id' => $store->store_id, 'product_id' => $product->product_id]);
        Message::create(['conversation_id' => $conversation->conversation_id, 'sender_id' => $buyer->user_id, 'body' => 'Still available?']);
        $this->assertNull(Message::first()->read_at);
        UserBlock::create(['blocker_id' => $buyer->user_id, 'blocked_id' => $store->owner_user_id]);
        $this->assertSame($store->owner_user_id, UserBlock::first()->blocked->user_id);

        // 1:1 where the PK is the FK
        UserPreference::create(['user_id' => $buyer->user_id]);
        $this->assertSame(1, $buyer->preference->notify_orders);

        Notification::create(['user_id' => $buyer->user_id, 'type' => 'order', 'title' => 'Order placed', 'message' => 'Thanks!']);
        $this->assertSame(1, $buyer->gcfyNotifications()->count());

        StoreReport::create(['reporter_id' => $buyer->user_id, 'store_id' => $store->store_id, 'reason' => 'No-show on meet up']);
        $this->assertSame('open', $store->reports()->first()->status);
    }

    public function test_one_voucher_per_order_is_enforced_by_the_database(): void
    {
        $buyer = User::factory()->create();
        $order = Order::create(['order_number' => 'GC-TEST-0001', 'buyer_id' => $buyer->user_id, 'store_id' => 1]);
        $voucher = Voucher::create(['code' => 'GCFY10', 'title' => '10% off', 'discount_type' => 'percent', 'discount_value' => 10]);

        VoucherRedemption::create(['voucher_id' => $voucher->voucher_id, 'order_id' => $order->order_id, 'discount_amount' => 5]);

        $this->expectException(QueryException::class); // 1062: order_id is UNIQUE
        VoucherRedemption::create(['voucher_id' => $voucher->voucher_id, 'order_id' => $order->order_id, 'discount_amount' => 5]);
    }
}
