<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

class ShippingService
{
    private string $key;
    private string $base;
    private string $origin;

    // Kurir per tier — starter hanya jne/pos/tiki; basic/pro lebih lengkap
    private const COURIERS_BY_TIER = [
        'starter' => ['jne', 'pos', 'tiki'],
        'basic'   => ['jne', 'jnt', 'sicepat', 'anteraja', 'pos', 'tiki', 'wahana', 'lion'],
        'pro'     => ['jne', 'jnt', 'sicepat', 'anteraja', 'pos', 'tiki', 'wahana', 'lion', 'ninja', 'sap'],
    ];

    public function __construct()
    {
        $tier        = config('services.rajaongkir.tier', 'starter');
        $this->key   = config('services.rajaongkir.key', '');
        $this->base  = "https://api.rajaongkir.com/{$tier}";
        $this->origin = config('services.rajaongkir.origin', '501');
    }

    public function isConfigured(): bool
    {
        return ! empty($this->key);
    }

    /** Daftar provinsi (di-cache 24 jam). */
    public function provinces(): array
    {
        return Cache::remember('ro_provinces', 86400, fn () =>
            $this->get('/province') ?? []
        );
    }

    /** Daftar kota per provinsi (di-cache 24 jam). */
    public function cities(string $provinceId): array
    {
        return Cache::remember("ro_cities_{$provinceId}", 86400, fn () =>
            $this->get('/city', ['province' => $provinceId]) ?? []
        );
    }

    /**
     * Ongkir real-time ke destinasi.
     * Memanggil semua kurir yang tersedia di tier saat ini secara berurutan.
     * Mengembalikan flat array layanan yang diurutkan dari termurah.
     */
    public function cost(string $destinationCityId, int $weightGram): array
    {
        $tier     = config('services.rajaongkir.tier', 'starter');
        $couriers = self::COURIERS_BY_TIER[$tier] ?? self::COURIERS_BY_TIER['starter'];
        $results  = [];

        foreach ($couriers as $courier) {
            try {
                $raw = $this->post('/cost', [
                    'origin'      => $this->origin,
                    'destination' => $destinationCityId,
                    'weight'      => max(1, $weightGram),
                    'courier'     => $courier,
                ]);

                foreach ($raw as $item) {
                    foreach ($item['costs'] as $svc) {
                        $results[] = [
                            'courier_code' => $courier,
                            'courier_name' => $this->courierLabel($courier),
                            'service'      => $svc['service'],
                            'description'  => $svc['description'],
                            'cost'         => (int) ($svc['cost'][0]['value'] ?? 0),
                            'etd'          => trim($svc['cost'][0]['etd'] ?? ''),
                        ];
                    }
                }
            } catch (Throwable) {
                // Kurir ini tidak tersedia / rate limit — lewati saja
            }
        }

        usort($results, fn ($a, $b) => $a['cost'] <=> $b['cost']);

        return $results;
    }

    // --- private helpers ---

    private function get(string $path, array $params = []): ?array
    {
        if (! $this->isConfigured()) return null;

        $resp = Http::timeout(8)
            ->withHeaders(['key' => $this->key])
            ->get($this->base . $path, $params);

        return $resp->json('rajaongkir.results');
    }

    private function post(string $path, array $data): array
    {
        if (! $this->isConfigured()) return [];

        $resp = Http::timeout(8)
            ->withHeaders(['key' => $this->key])
            ->post($this->base . $path, $data);

        return $resp->json('rajaongkir.results') ?? [];
    }

    private function courierLabel(string $code): string
    {
        return match ($code) {
            'jne'      => 'JNE',
            'jnt'      => 'J&T Express',
            'sicepat'  => 'SiCepat',
            'anteraja' => 'Anteraja',
            'pos'      => 'POS Indonesia',
            'tiki'     => 'TIKI',
            'wahana'   => 'Wahana',
            'lion'     => 'Lion Parcel',
            'ninja'    => 'Ninja Xpress',
            'sap'      => 'SAP Express',
            default    => strtoupper($code),
        };
    }
}
