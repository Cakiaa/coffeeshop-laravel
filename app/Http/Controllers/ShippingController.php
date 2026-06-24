<?php

namespace App\Http\Controllers;

use App\Services\ShippingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ShippingController extends Controller
{
    public function __construct(private ShippingService $shipping) {}

    public function provinces(): JsonResponse
    {
        return response()->json($this->shipping->provinces());
    }

    public function cities(Request $request): JsonResponse
    {
        $request->validate(['province_id' => 'required|string']);
        return response()->json($this->shipping->cities($request->province_id));
    }

    public function cost(Request $request): JsonResponse
    {
        $request->validate([
            'destination_city_id' => 'required|string',
            'weight'              => 'required|integer|min:1',
        ]);

        if (! $this->shipping->isConfigured()) {
            return response()->json(['error' => 'API ongkir belum dikonfigurasi.'], 503);
        }

        $results = $this->shipping->cost(
            $request->destination_city_id,
            $request->integer('weight'),
        );

        return response()->json($results);
    }
}
