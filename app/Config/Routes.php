<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes**/

//Authentikasi Akun
$routes->get('/', 'Home::index');
$routes->get('/login', 'Auth::login');
$routes->post('/login', 'Auth::doLogin');
$routes->get('/register', 'Auth::register');
$routes->post('/register', 'Auth::doRegister');
$routes->get('/logout', 'Auth::logout');

//Customer Dashboard dan Detail Produk
$routes->get('/dashboard', 'Dashboard::index');
$routes->get('/produk/(:num)', 'Produk::detail/$1');
$routes->get('/profil/(:num)', 'SellerPublicProfile::index/$1');

//Customer Negosiasi
$routes->post('/negosiasi/kirim', 'Negosiasi::kirim');
$routes->get('/negosiasi/terima/(:num)', 'Negosiasi::terima/$1');
$routes->get('/negosiasi/tolak/(:num)', 'Negosiasi::tolak/$1');
$routes->post('/negosiasi/counter', 'Negosiasi::counter');
$routes->get('/seller/negotiations', 'Negosiasi::seller_dashboard');
$routes->get('/seller/negosiasi', 'Negosiasi::seller_dashboard');

// Customer: Checkout & Order
$routes->get('/beli/(:num)', 'Order::checkout/$1');
$routes->post('/beli/konfirmasi', 'Order::konfirmasi');
$routes->get('/order/sukses/(:segment)', 'Order::sukses/$1');

$routes->get('/payment/(:segment)', 'Payment::index/$1');

// Customer: Halaman Order
$routes->get('/orders', 'Orders::index');
$routes->post('/orders/batalkan', 'Orders::batalkan');
$routes->post('/orders/terima', 'Orders::terima');
$routes->post('/orders/rating', 'Orders::rating');

$routes->get('/notifikasi', 'CustomerNotifikasi::index');
$routes->post('/notifikasi/read/(:num)', 'CustomerNotifikasi::markRead/$1');
$routes->post('/notifikasi/read-all', 'CustomerNotifikasi::markAllRead');

//Customer Setting Profile
$routes->get('/profile', 'Profile::index');
$routes->post('/profile/update', 'Profile::update');
$routes->post('/profile/upload-foto', 'Profile::uploadFoto');
$routes->post('/profile/toggle-seller', 'Profile::toggleSeller');
$routes->get('/tnc', 'Pages::tnc');

//Customer Wishlist
$routes->get('/wishlist', 'Wishlist::index');
$routes->post('/wishlist/toggle', 'Wishlist::toggle');
$routes->get('/wishlist/cek', 'Wishlist::cek');

//Customer helps
$routes->get('/help', 'Help::index');
$routes->post('/help/laporan', 'Help::kirim');

//Chat Antara Customer dan Seller
$routes->get('/chat',              'Chat::index');
$routes->get('/chat/(:num)',       'Chat::dengan/$1');
$routes->post('/chat/kirim',       'Chat::kirim');
$routes->get('/chat/polling/(:num)', 'Chat::polling/$1');
$routes->get('/chat/unread',       'Chat::unread');

// Seller: Orders
$routes->get('/seller/orders', 'Seller::orders');


$routes->get('/seller/login', 'SellerAuth::login');
$routes->post('/seller/login', 'SellerAuth::doLogin');
$routes->get('/seller/register', 'SellerAuth::register');
$routes->post('/seller/register', 'SellerAuth::doRegister');

$routes->get('/orders/cek-status', 'Orders::cekStatus');

$routes->get('/seller', 'Seller::index');
$routes->get('/seller/listings', 'Seller::listings');
$routes->get('/seller/produk/tambah', 'Seller::tambahProduk');
$routes->post('/seller/produk/simpan', 'Seller::simpanProduk');
$routes->get('/seller/logout', 'Seller::logout');

//Seller chat
$routes->get('/seller/chat',              'Chat::sellerIndex');
$routes->get('/seller/chat/(:num)',       'Chat::sellerDengan/$1');

//Seller Listings Produk
$routes->get('/seller/listings', 'Seller::listings');
$routes->get('/seller/produk/hapus/(:num)', 'Seller::hapusProduk/$1');
$routes->get('/seller/produk/tandai-terjual/(:num)', 'Seller::tandaiTerjual/$1');

$routes->get('/seller/notifikasi', 'SellerNotifikasi::index');
$routes->post('/seller/notifikasi/read/(:num)', 'SellerNotifikasi::markRead/$1');
$routes->post('/seller/notifikasi/read-all', 'SellerNotifikasi::markAllRead');

$routes->get('/seller/produk/edit/(:num)', 'Seller::editProduk/$1');
$routes->post('/seller/produk/update/(:num)', 'Seller::updateProduk/$1');

// Seller
$routes->get('/seller/payment-detail/(:num)', 'Seller::getPaymentDetail/$1');
$routes->post('/seller/verify-payment/(:num)', 'Seller::verifyPayment/$1');
$routes->get('/seller/orders/verify/(:num)',  'Seller::verifyDetail/$1');
$routes->post('/seller/orders/verify/(:num)', 'Seller::konfirmasiVerify/$1');
$routes->post('seller/konfirmasi-verify/(:num)', 'Seller::konfirmasiVerify/$1');

// Payment
// Notifikasi pembayaran dari Midtrans (harus publik, tanpa login)
$routes->post('/midtrans/notification', 'MidtransWebhook::notification');
$routes->get('/payment/status/(:segment)', 'Payment::cekStatus/$1');
$routes->get('/payment/(:segment)', 'Payment::index/$1');

//Seller Reviews
$routes->get('/seller/reviews', 'Seller::reviews');

// Seller Profile & TnC
$routes->get('seller/profile', 'Seller::profile');
$routes->post('seller/profile/update', 'Seller::updateProfile');
$routes->post('seller/profile/upload-foto', 'Seller::uploadFotoSeller');
$routes->get('/seller/tnc', 'SellerProfile::tnc');

// Admin (dilindungi filter 'admin': hanya role admin)
$routes->group('admin', ['filter' => 'admin'], static function ($routes) {
    $routes->get('/', 'Admin::index');
    $routes->get('produk', 'Admin::produk');
    $routes->post('produk/hapus/(:num)', 'Admin::hapusProduk/$1');
    $routes->get('users', 'Admin::users');
    $routes->post('users/ban/(:num)', 'Admin::ban/$1');
    $routes->post('users/unban/(:num)', 'Admin::unban/$1');
    $routes->post('laporan/(:num)/selesai', 'Admin::selesaiLaporan/$1');
});



