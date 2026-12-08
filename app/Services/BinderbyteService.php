<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class BinderbyteService
{
    protected $apiKey;
    protected $baseUrl = 'https://api.binderbyte.com/v1/track';

    public function __construct()
    {
        $this->apiKey = config('services.binderbyte.api_key');
    }

    public function trackPackage($courier, $awb)
    {
        try {
            $response = Http::get($this->baseUrl, [
                'api_key' => $this->apiKey,
                'courier' => $courier,
                'awb' => $awb,
            ]);

            if ($response->successful()) {
                return $response->json();
            }

            return [
                'status' => 400,
                'message' => 'Gagal melacak paket. Silakan periksa nomor resi dan kurir.',
            ];
        } catch (\Exception $e) {
            return [
                'status' => 500,
                'message' => 'Terjadi kesalahan saat menghubungi layanan tracking.',
            ];
        }
    }
}
