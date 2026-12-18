<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'AuthController::login');
$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::attemptLogin');
$routes->get('demo-login/(:alpha)', 'AuthController::quickLogin/$1');
$routes->get('register', 'AuthController::register');
$routes->post('register', 'AuthController::attemptRegister');
$routes->get('logout', 'AuthController::logout');

$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->get('profile', 'AuthController::profile');
    $routes->post('profile', 'AuthController::updateProfile');
    $routes->post('profile/ktp', 'AuthController::uploadKtp');
});

$routes->group('petani', ['filter' => 'role:petani'], static function ($routes) {
    $routes->get('dashboard', 'PetaniController::dashboard');
    $routes->get('lahan', 'PetaniController::lahan');
    $routes->post('lahan/store', 'PetaniController::storeLahan');
    $routes->post('lahan/archive/(:num)', 'PetaniController::archiveLahan/$1');
    $routes->post('rencana/store', 'PetaniController::storeRencana');
    $routes->get('estimasi', 'PetaniController::estimasi');
    $routes->post('estimasi/store', 'PetaniController::storeEstimasi');
    $routes->post('estimasi/(:num)/item', 'PetaniController::addEstimasiItem/$1');
    $routes->post('estimasi/(:num)/item/(:num)/delete', 'PetaniController::deleteEstimasiItem/$1/$2');
    $routes->post('estimasi/(:num)/item/(:num)/actual', 'PetaniController::updateActualCost/$1/$2');
    $routes->post('estimasi/(:num)/finalize', 'PetaniController::finalizeEstimasi/$1');
    $routes->get('saprotan', 'PetaniController::saprotan');
    $routes->post('saprotan/order', 'PetaniController::orderSaprotan');
    $routes->post('cart/sync', 'CheckoutController::syncCart');
    $routes->get('checkout', 'CheckoutController::index');
    $routes->post('checkout/process', 'CheckoutController::process');
    $routes->get('payment/(:num)', 'CheckoutController::payment/$1');
    $routes->post('payment/(:num)/proof', 'CheckoutController::uploadProof/$1');
    $routes->get('payment/(:num)/status', 'CheckoutController::checkStatus/$1');
    $routes->post('payment/(:num)/simulate-qris', 'CheckoutController::simulateQris/$1');
    $routes->get('payment/(:num)/confirmation', 'CheckoutController::confirmation/$1');
    $routes->get('pesanan/detail/(:num)', 'PetaniController::orderDetail/$1');
    $routes->post('pesanan/(:num)/cancel', 'PetaniController::cancelOrder/$1');
    $routes->get('panen', 'PetaniController::panen');
    $routes->post('panen/store', 'PetaniController::storePanen');
    $routes->get('pasar', 'PetaniController::pasar');
    $routes->get('pasar/tambah', 'PetaniController::createListing');
    $routes->post('pasar/store', 'PetaniController::storeListing');
    $routes->get('pesanan', 'PetaniController::pesanan');
    $routes->post('pesanan/sales/(:num)/status', 'PetaniController::updateSalesOrderStatus/$1');
});

$routes->group('supplier', ['filter' => 'role:supplier'], static function ($routes) {
    $routes->get('dashboard', 'SupplierController::dashboard');
    $routes->get('katalog', 'SupplierController::katalog');
    $routes->get('katalog/tambah', 'SupplierController::createProduct');
    $routes->post('katalog/store', 'SupplierController::storeProduct');
    $routes->post('katalog/update/(:num)', 'SupplierController::updateProduct/$1');
    $routes->get('pesanan', 'SupplierController::pesanan');
    $routes->post('pesanan/(:num)/status', 'SupplierController::updateOrderStatus/$1');
});

$routes->group('buyer', ['filter' => 'role:buyer'], static function ($routes) {
    $routes->get('dashboard', 'BuyerController::dashboard');
    $routes->get('katalog', 'BuyerController::katalog');
    $routes->get('katalog/(:num)', 'BuyerController::detail/$1');
    $routes->post('katalog/order', 'BuyerController::placeOrder');
    $routes->get('keranjang', 'BuyerController::cart');
    $routes->post('keranjang/add', 'BuyerController::addToCart');
    $routes->post('keranjang/update', 'BuyerController::updateCart');
    $routes->post('keranjang/remove', 'BuyerController::removeFromCart');
    $routes->get('checkout', 'BuyerController::checkout');
    $routes->post('checkout/process', 'BuyerController::processCheckout');
    $routes->get('payment/(:num)', 'BuyerController::payment/$1');
    $routes->get('payment/(:num)/status', 'BuyerController::checkPaymentStatus/$1');
    $routes->get('payment/(:num)/confirmation', 'BuyerController::confirmation/$1');
    $routes->get('pesanan', 'BuyerController::pesanan');
    $routes->get('pesanan/(:num)', 'BuyerController::orderDetail/$1');
    $routes->post('pesanan/(:num)/complete', 'BuyerController::completeOrder/$1');
});

$routes->group('admin', ['filter' => 'role:admin'], static function ($routes) {
    $routes->get('dashboard', 'AdminController::dashboard');
    $routes->get('users', 'AdminController::users');
    $routes->post('users/toggle/(:num)', 'AdminController::toggleUserStatus/$1');
    $routes->post('users/verify/(:num)', 'AdminController::verifyUser/$1');
    $routes->get('moderasi', 'AdminController::moderasi');
    $routes->post('moderasi/(:alpha)/(:num)', 'AdminController::moderateItem/$1/$2');
    $routes->get('audit', 'AdminController::audit');
    $routes->get('transaksi', 'AdminController::transaksi');
    $routes->get('transaksi/(:num)', 'AdminController::transaksiDetail/$1');
    $routes->post('transaksi/(:num)/verify', 'AdminController::verifyPayment/$1');
    $routes->post('transaksi/(:num)/status', 'AdminController::updateOrderStatus/$1');
    $routes->get('rekening', 'AdminController::rekening');
    $routes->post('rekening/bank', 'AdminController::storeBank');
    $routes->post('rekening/bank/toggle/(:num)', 'AdminController::toggleBank/$1');
    $routes->post('rekening/config', 'AdminController::updatePaymentConfig');
    $routes->post('rekening/shipping', 'AdminController::storeShippingRate');
});

$routes->post('api/payment/webhook', 'CheckoutController::webhook');
// Payment Gateway
$routes->post(
    'api/payment/notification',
    'PaymentController::notification'
);

$routes->get(
    'payment/finish',
    'PaymentController::finish'
);

$routes->get(
    'payment/unfinish',
    'PaymentController::unfinish'
);

$routes->get(
    'payment/error',
    'PaymentController::error'
);
