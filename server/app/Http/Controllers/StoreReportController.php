<?php

namespace App\Http\Controllers;

use App\Models\Store;
use App\Services\StoreReportService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

// "Report Seller" on /vendor/{id} and /u/{id}: creates a store_reports row for the admins.
class StoreReportController extends Controller
{
    public function store(Request $request, Store $store): JsonResponse
    {
        $data = $request->validate([
            'reason' => ['required', Rule::in(StoreReportService::REASONS)],
            'details' => ['nullable', 'string', 'max:500'],
            'product_id' => ['nullable', 'integer'],
        ]);

        StoreReportService::report($request->user(), $store, $data['reason'], $data['details'] ?? null, $data['product_id'] ?? null);

        return response()->json(['message' => 'Report submitted. An admin will review it.'], 201);
    }
}
