<?php

namespace App\Libraries;

/**
 * Client tipis untuk Midtrans Core API (khusus QRIS).
 * Memakai CURLRequest bawaan CodeIgniter (butuh ext-curl aktif di PHP).
 */
class MidtransQris
{
    private string $serverKey;
    private string $baseUrl;
    private int $expiryMinutes;

    public function __construct()
    {
        $cfg = config('Midtrans');
        $this->serverKey     = $cfg->serverKey;
        $this->expiryMinutes = max(15, $cfg->expiryMinutes);
        $this->baseUrl       = $cfg->isProduction
            ? 'https://api.midtrans.com'
            : 'https://api.sandbox.midtrans.com';
    }

    public function expiryMinutes(): int
    {
        return $this->expiryMinutes;
    }

    /** Buat transaksi QRIS. Jumlah item_details harus sama dengan $grossAmount. */
    public function charge(string $orderId, int $grossAmount, array $items, array $customer = []): array
    {
        $body = [
            'payment_type'        => 'qris',
            'transaction_details' => [
                'order_id'     => $orderId,
                'gross_amount' => $grossAmount,
            ],
            'item_details'  => $items,
            'qris'          => ['acquirer' => 'gopay'],
            'custom_expiry' => [
                'order_time'      => date('Y-m-d H:i:s O'),
                'expiry_duration' => $this->expiryMinutes,
                'unit'            => 'minute',
            ],
        ];

        if ($customer) {
            $body['customer_details'] = $customer;
        }

        return $this->request('POST', '/v2/charge', $body);
    }

    /** Ambil status transaksi langsung dari Midtrans. */
    public function status(string $orderId): array
    {
        return $this->request('GET', '/v2/' . rawurlencode($orderId) . '/status');
    }

    /** Matikan QR yang masih pending (mis. saat pembeli membatalkan order). */
    public function expire(string $orderId): array
    {
        return $this->request('POST', '/v2/' . rawurlencode($orderId) . '/expire');
    }

    /**
     * Verifikasi signature notifikasi:
     * SHA512(order_id + status_code + gross_amount + server_key)
     */
    public function validSignature(array $payload): bool
    {
        if ($this->serverKey === '' || empty($payload['signature_key'])) {
            return false;
        }

        $expected = hash('sha512',
            ($payload['order_id'] ?? '')
            . ($payload['status_code'] ?? '')
            . ($payload['gross_amount'] ?? '')
            . $this->serverKey
        );

        return hash_equals($expected, (string) $payload['signature_key']);
    }

    /** Ambil URL gambar QR dari respons charge (utamakan format ASPI / v2). */
    public static function qrUrl(array $response): ?string
    {
        $urls = [];
        foreach (($response['actions'] ?? []) as $action) {
            if (!empty($action['name']) && !empty($action['url'])) {
                $urls[$action['name']] = $action['url'];
            }
        }

        return $urls['generate-qr-code-v2'] ?? $urls['generate-qr-code'] ?? null;
    }

    private function request(string $method, string $path, ?array $json = null): array
    {
        try {
            $options = [
                'headers' => [
                    'Accept'        => 'application/json',
                    'Authorization' => 'Basic ' . base64_encode($this->serverKey . ':'),
                ],
            ];
            if ($json !== null) {
                $options['json'] = $json;
            }

            $client = \Config\Services::curlrequest([
                'baseURI'     => $this->baseUrl,
                'timeout'     => 20,
                'http_errors' => false,
            ]);

            $res  = $client->request($method, $path, $options);
            $data = json_decode((string) $res->getBody(), true);

            return is_array($data)
                ? $data
                : ['status_code' => (string) $res->getStatusCode(), 'status_message' => 'Respons Midtrans tidak valid'];
        } catch (\Throwable $e) {
            log_message('error', 'Midtrans request gagal: ' . $e->getMessage());
            return ['status_code' => '0', 'status_message' => 'Gagal terhubung ke Midtrans'];
        }
    }
}
