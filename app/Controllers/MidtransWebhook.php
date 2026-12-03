<?php

namespace App\Controllers;

use App\Libraries\MidtransQris;
use App\Libraries\QrisSettlement;
use App\Models\OrderModel;

/**
 * Menerima HTTP notification dari Midtrans.
 * URL ini harus publik (bukan localhost) dan diisi di dashboard Midtrans:
 * Settings > Configuration > Payment Notification URL.
 */
class MidtransWebhook extends BaseController
{
    public function notification()
    {
        $payload = $this->request->getJSON(true);

        if (!is_array($payload)) {
            return $this->response->setStatusCode(400)->setBody('invalid payload');
        }

        $midtrans = new MidtransQris();

        if (!$midtrans->validSignature($payload)) {
            log_message('warning', 'Notifikasi Midtrans dengan signature tidak valid dari ' . $this->request->getIPAddress());
            return $this->response->setStatusCode(403)->setBody('invalid signature');
        }

        $order = (new OrderModel())
            ->where('midtrans_order_id', $payload['order_id'] ?? '')
            ->first();

        // Order tidak dikenal (mis. tombol "Test" di dashboard): balas 200 supaya tidak di-retry
        if (!$order) {
            return $this->response->setStatusCode(200)->setBody('ignored');
        }

        $hasil = (new QrisSettlement())->apply($order, $payload);
        log_message('info', "Notifikasi Midtrans {$payload['order_id']} ({$payload['transaction_status']}) => {$hasil}");

        return $this->response->setStatusCode(200)->setBody('OK');
    }
}
