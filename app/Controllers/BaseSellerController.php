<?php
namespace App\Controllers;
use App\Models\NotifikasiModel;
use App\Models\NegosiasiModel;

class BaseSellerController extends BaseController
{
    protected $sellerNotifData = [];

    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);

        $penjualId = session()->get('user_id');
        if ($penjualId) {
            $notifModel = new NotifikasiModel();
            $negoModel = new NegosiasiModel();

            $this->sellerNotifData = [
                'seller_notif'       => $notifModel->where('user_id', $penjualId)->where('is_read', 0)->orderBy('created_at', 'DESC')->limit(5)->findAll(),
                'seller_unread'      => $notifModel->where('user_id', $penjualId)->where('is_read', 0)->countAllResults(),
                'pendingCount'       => $negoModel->where('penjual_id', $penjualId)->where('status', 'pending')->countAllResults(),
            ];
        }
    }
    
}