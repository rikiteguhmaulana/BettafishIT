<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class ShippingController extends Controller
{
    /**
     * Base URL for emsifa API Wilayah Indonesia
     */
    private $apiBase = 'https://www.emsifa.com/api-wilayah-indonesia/api';

    /**
     * Get all provinces
     */
    public function getProvinces()
    {
        $provinces = Cache::remember('provinces', 60 * 24, function () {
            $response = Http::get("{$this->apiBase}/provinces.json");
            return $response->successful() ? $response->json() : [];
        });

        return response()->json(['success' => true, 'data' => $provinces]);
    }

    /**
     * Get cities/regencies by province ID
     */
    public function getCities($provinceId)
    {
        $cities = Cache::remember("cities_{$provinceId}", 60 * 24, function () use ($provinceId) {
            $response = Http::get("{$this->apiBase}/regencies/{$provinceId}.json");
            return $response->successful() ? $response->json() : [];
        });

        return response()->json(['success' => true, 'data' => $cities]);
    }

    /**
     * Get districts by city/regency ID
     */
    public function getDistricts($cityId)
    {
        $districts = Cache::remember("districts_{$cityId}", 60 * 24, function () use ($cityId) {
            $response = Http::get("{$this->apiBase}/districts/{$cityId}.json");
            return $response->successful() ? $response->json() : [];
        });

        return response()->json(['success' => true, 'data' => $districts]);
    }

    public function getVillages($districtId)
    {
        $villages = Cache::remember("villages_{$districtId}", 60 * 24, function () use ($districtId) {
            $response = Http::get("{$this->apiBase}/villages/{$districtId}.json");
            return $response->successful() ? $response->json() : [];
        });

        return response()->json(['success' => true, 'data' => $villages]);
    }

    /**
     * Calculate shipping cost (simplified flat-rate estimation)
     * Can be upgraded later to use RajaOngkir, Komerce, etc.
     */
    public function calculateCost(Request $request)
    {
        $request->validate([
            'province_name' => 'required|string',
            'city_name' => 'required|string',
            'district_name' => 'required|string',
            'weight' => 'required|numeric|min:1',
            'item_value' => 'required|numeric|min:0',
        ]);

        $provinceName = strtolower($request->province_name);
        $weight = $request->weight; // in grams
        $itemValue = $request->item_value;

        // Determine if destination is within Java (cheaper shipping)
        $javaProvinces = ['jawa barat', 'jawa tengah', 'jawa timur', 'di yogyakarta', 'dki jakarta', 'banten'];
        $isJava = in_array($provinceName, $javaProvinces);

        // Base shipping rates (per kg)
        $baseRatePerKg = $isJava ? 9000 : 18000;
        $weightKg = max(1, ceil($weight / 1000));
        $baseCost = $baseRatePerKg * $weightKg;

        // Packing cost logic
        $packingApplied = false;
        $packingCost = 0;
        $packingReason = '';

        // Check if packing needed (from frontend data or items param)
        if ($request->has('needs_packing') && $request->needs_packing) {
            $packingApplied = true;
            $packingCost = 15000;
            $packingReason = $request->packing_reason ?? 'pesanan memerlukan packing khusus';
        }

        // Generate shipping services
        $regularServices = [
            [
                'courier_name' => 'JNE',
                'service' => 'REG',
                'etd' => $isJava ? '2-3' : '3-5',
                'cost' => $baseCost,
                'packing_cost' => $packingCost,
                'total_cost' => $baseCost + $packingCost,
            ],
            [
                'courier_name' => 'J&T Express',
                'service' => 'EZ',
                'etd' => $isJava ? '2-3' : '3-5',
                'cost' => (int) ($baseCost * 0.95),
                'packing_cost' => $packingCost,
                'total_cost' => (int) ($baseCost * 0.95) + $packingCost,
            ],
            [
                'courier_name' => 'SiCepat',
                'service' => 'REG',
                'etd' => $isJava ? '1-2' : '2-4',
                'cost' => (int) ($baseCost * 1.1),
                'packing_cost' => $packingCost,
                'total_cost' => (int) ($baseCost * 1.1) + $packingCost,
            ],
        ];

        $codServices = [];
        // COD only available in Java
        if ($isJava) {
            $codServices = [
                [
                    'courier_name' => 'J&T Express',
                    'service' => 'EZ COD',
                    'etd' => '2-3',
                    'cost' => (int) ($baseCost * 1.05),
                    'packing_cost' => $packingCost,
                    'total_cost' => (int) ($baseCost * 1.05) + $packingCost,
                ],
                [
                    'courier_name' => 'SiCepat',
                    'service' => 'COD',
                    'etd' => '2-3',
                    'cost' => (int) ($baseCost * 1.15),
                    'packing_cost' => $packingCost,
                    'total_cost' => (int) ($baseCost * 1.15) + $packingCost,
                ],
            ];
        }

        return response()->json([
            'success' => true,
            'regular_services' => $regularServices,
            'cod_services' => $codServices,
            'packing_applied' => $packingApplied,
            'packing_cost' => $packingCost,
            'packing_reason' => $packingReason,
        ]);
    }
}
