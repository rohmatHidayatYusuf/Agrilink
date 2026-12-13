<?php

namespace App\Controllers;

use App\Libraries\MidtransGatewayService;
use App\Libraries\QrisGatewayService;
use Config\Midtrans as MidtransConfig;
use App\Models\BankAccountModel;
use App\Models\OrderStatusHistoryModel;
use App\Models\PaymentConfigModel;
use App\Models\PaymentProofModel;
use App\Models\PaymentTransactionModel;
use App\Models\ProductModel;
use App\Models\ShippingRateModel;
use App\Models\SupplyOrderItemModel;
use App\Models\SupplyOrderModel;
use App\Models\UserModel;

class CheckoutController extends BaseController
{
    public function syncCart()
    {
        $json = $this->request->getJSON(true);
        $items = $json['items'] ?? $this->request->getPost('items') ?? [];
        if (! is_array($items)) {
            $items = [];
        }

        $clean = [];
        foreach ($items as $item) {
            $pid = (int) ($item['id'] ?? $item['product_id'] ?? 0);
            $qty = (float) ($item['quantity'] ?? $item['qty'] ?? 0);
            if ($pid > 0 && $qty > 0) {
                $clean[$pid] = [
                    'product_id' => $pid,
                    'quantity'   => $qty,
                ];
            }
        }

        session()->set('saprotan_cart', array_values($clean));

        return $this->response->setJSON([
            'ok'    => true,
            'count' => count($clean),
            'csrf'  => csrf_hash(),
        ]);
    }

    public function index()
    {
        $userId = (int) session()->get('user_id');

        // Support direct buy via query params (?product_id=1&qty=2) or session cart
        $directPid = (int) $this->request->getGet('product_id');
        $directQty = (float) $this->request->getGet('qty');

        $cartItems = [];
        if ($directPid > 0 && $directQty > 0) {
            $cartItems = [['product_id' => $directPid, 'quantity' => $directQty]];
        } else {
            $cartItems = session()->get('saprotan_cart') ?? [];
        }

        if (empty($cartItems)) {
            return redirect()->to('/petani/saprotan')->with('error', 'Keranjang belanja Anda masih kosong.');
        }

        $productModel = new ProductModel();
        $supplierGroups = [];
        $grandSubtotal = 0.0;

        foreach ($cartItems as $ci) {
            $pid = (int) ($ci['product_id'] ?? 0);
            $qty = (float) ($ci['quantity'] ?? 0);
            if ($pid <= 0 || $qty <= 0) {
                continue;
            }

            $product = $productModel->select('products.*, users.nama_lengkap as supplier_name, users.alamat as supplier_address, users.telepon as supplier_phone')
                ->join('users', 'users.id = products.supplier_id')
                ->where('products.id', $pid)
                ->where('products.status', 'active')
                ->first();

            if (! $product) {
                continue;
            }

            $qty = min($qty, (float) $product['stock']);
            if ($qty <= 0) {
                continue;
            }

            $lineSubtotal = $qty * (float) $product['price'];
            $grandSubtotal += $lineSubtotal;

            $sid = (int) $product['supplier_id'];
            if (! isset($supplierGroups[$sid])) {
                $supplierGroups[$sid] = [
                    'supplier_id'      => $sid,
                    'supplier_name'    => $product['supplier_name'],
                    'supplier_address' => $product['supplier_address'] ?? 'Alamat supplier belum dilengkapi',
                    'supplier_phone'   => $product['supplier_phone'] ?? '-',
                    'items'            => [],
                    'subtotal'         => 0.0,
                ];
            }

            $supplierGroups[$sid]['items'][] = [
                'product_id'   => $pid,
                'name'         => $product['name'],
                'unit'         => $product['unit'],
                'price'        => (float) $product['price'],
                'stock'        => (float) $product['stock'],
                'quantity'     => $qty,
                'subtotal'     => $lineSubtotal,
                'image'        => $product['image'] ?? '',
            ];
            $supplierGroups[$sid]['subtotal'] += $lineSubtotal;
        }

        if (empty($supplierGroups)) {
            return redirect()->to('/petani/saprotan')->with('error', 'Produk di keranjang tidak tersedia atau stok habis.');
        }

        $user = (new UserModel())->find($userId);
        $shippingRates = (new ShippingRateModel())->where('is_active', 1)->findAll();
        $bankAccounts = (new BankAccountModel())->where('is_active', 1)->findAll();
        $configModel = new PaymentConfigModel();

        return view('petani/checkout', [
            'title'          => 'Checkout Saprotan',
            'subtitle'       => 'Lengkapi informasi pengiriman dan metode pembayaran',
            'supplierGroups' => array_values($supplierGroups),
            'grandSubtotal'  => $grandSubtotal,
            'user'           => $user,
            'shippingRates'  => $shippingRates,
            'bankAccounts'   => $bankAccounts,
            'useUniqueCode'  => $configModel->getValue('use_unique_code', '1') === '1',
            'qrisMode'       => (new QrisGatewayService())->getMode(),
            'isDirectBuy'    => ($directPid > 0 && $directQty > 0),
        ]);
    }

    public function process()
    {
        $userId = (int) session()->get('user_id');

        $recipientName  = trim((string) $this->request->getPost('recipient_name'));
        $recipientPhone = trim((string) $this->request->getPost('recipient_phone'));
        $shippingAddr   = trim((string) $this->request->getPost('shipping_address'));
        $province       = trim((string) $this->request->getPost('province'));
        $city           = trim((string) $this->request->getPost('city'));
        $district       = trim((string) $this->request->getPost('district'));
        $village        = trim((string) $this->request->getPost('village'));
        $postalCode     = trim((string) $this->request->getPost('postal_code'));
        $notes          = trim((string) $this->request->getPost('notes'));

        $paymentMethod = (string) ($this->request->getPost('payment_method') ?: 'midtrans');
        if ($paymentMethod !== 'midtrans') {
            return redirect()->back()->withInput()->with('error', 'Metode pembayaran hanya tersedia melalui Midtrans.');
        }
        $bankAccountId = (int) $this->request->getPost('bank_account_id');

        $postedItems = $this->request->getPost('items'); // items[supplier_id][product_id] = qty
        $shippingMethods = $this->request->getPost('shipping_method'); // shipping_method[supplier_id] = courier|pickup
        $shippingRateIds = $this->request->getPost('shipping_rate_id'); // shipping_rate_id[supplier_id] = id

        if ($recipientName === '' || $recipientPhone === '') {
            return redirect()->back()->withInput()->with('error', 'Nama penerima dan nomor telepon wajib diisi.');
        }

        if (! in_array($paymentMethod, ['bank_transfer', 'qris', 'midtrans'], true)) {
            return redirect()->back()->withInput()->with('error', 'Metode pembayaran tidak valid.');
        }

        if ($paymentMethod === 'bank_transfer') {
            $bank = (new BankAccountModel())->where('id', $bankAccountId)->where('is_active', 1)->first();
            if (! $bank) {
                return redirect()->back()->withInput()->with('error', 'Silakan pilih rekening bank tujuan.');
            }
        }

        if (! is_array($postedItems) || empty($postedItems)) {
            return redirect()->to('/petani/saprotan')->with('error', 'Tidak ada produk yang diproses.');
        }

        $db = \Config\Database::connect();
        $db->transStart();

        $productModel = new ProductModel();
        $orderModel = new SupplyOrderModel();
        $orderItemModel = new SupplyOrderItemModel();
        $paymentModel = new PaymentTransactionModel();
        $historyModel = new OrderStatusHistoryModel();
        $rateModel = new ShippingRateModel();
        $configModel = new PaymentConfigModel();

        $useUniqueCode = $configModel->getValue('use_unique_code', '1') === '1';
        $expiryMinutes = 1440; // 24 jam
        $expiresAt = date('Y-m-d H:i:s', strtotime('+24 hours'));

        $createdOrderIds = [];
        $orderedProductIds = [];
        $qrisService = new QrisGatewayService();

        foreach ($postedItems as $supplierId => $productsQty) {
            $supplierId = (int) $supplierId;
            if (! is_array($productsQty) || empty($productsQty)) {
                continue;
            }

            $shipMethod = (string) ($shippingMethods[$supplierId] ?? 'courier');
            if (! in_array($shipMethod, ['courier', 'pickup'], true)) {
                $shipMethod = 'courier';
            }

            $shippingCost = 0.0;
            $courierName = null;
            $courierService = null;
            $shippingEtd = null;
            $pickupSchedule = null;
            $pickupNotes = null;

            if ($shipMethod === 'courier') {
                if ($shippingAddr === '' || $province === '' || $city === '') {
                    $db->transRollback();
                    return redirect()->back()->withInput()->with('error', 'Alamat lengkap, provinsi, dan kabupaten/kota wajib diisi untuk pengiriman kurir.');
                }
                $rateId = (int) ($shippingRateIds[$supplierId] ?? 0);
                $rate = $rateModel->where('id', $rateId)->where('is_active', 1)->first();
                if (! $rate) {
                    $db->transRollback();
                    return redirect()->back()->withInput()->with('error', 'Silakan pilih layanan kurir pengiriman.');
                }
                $shippingCost = (float) $rate['base_cost'];
                $courierName = $rate['courier_name'];
                $courierService = $rate['service_name'];
                $shippingEtd = $rate['estimated_days'];
            } else {
                $pickupSchedule = 'Senin - Sabtu, 08:00 - 16:00 WIB';
                $pickupNotes = 'Tunjukkan nomor pesanan kepada petugas supplier saat pengambilan barang.';
            }

            $orderSubtotal = 0.0;
            $itemsToInsert = [];

            foreach ($productsQty as $pid => $qty) {
                $pid = (int) $pid;
                $qty = (float) $qty;
                if ($pid <= 0 || $qty <= 0) {
                    continue;
                }

                $product = $productModel->where('id', $pid)
                    ->where('supplier_id', $supplierId)
                    ->where('status', 'active')
                    ->first();

                if (! $product) {
                    $db->transRollback();
                    return redirect()->back()->withInput()->with('error', 'Salah satu produk tidak tersedia.');
                }

                if ($qty > (float) $product['stock']) {
                    $db->transRollback();
                    return redirect()->back()->withInput()->with('error', 'Stok ' . $product['name'] . ' tidak mencukupi. Tersedia: ' . $product['stock'] . ' ' . $product['unit']);
                }

                $lineSubtotal = $qty * (float) $product['price'];
                $orderSubtotal += $lineSubtotal;

                $itemsToInsert[] = [
                    'product_id'   => $pid,
                    'product_name' => $product['name'],
                    'unit'         => $product['unit'],
                    'unit_price'   => (float) $product['price'],
                    'quantity'     => $qty,
                    'subtotal'     => $lineSubtotal,
                    'new_stock'    => (float) $product['stock'] - $qty,
                ];
                $orderedProductIds[] = $pid;
            }

            if (empty($itemsToInsert)) {
                continue;
            }

            $uniqueCode = ($paymentMethod === 'bank_transfer' && $useUniqueCode) ? random_int(101, 999) : 0;
            $totalAmount = $orderSubtotal + $shippingCost;
            $totalPayable = $totalAmount + $uniqueCode;
            $orderNumber = 'SUP-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));

            $fullAddress = $shipMethod === 'courier'
                ? implode(', ', array_filter([$shippingAddr, $village, $district, $city, $province, $postalCode]))
                : 'Ambil Sendiri (Pick Up) di Lokasi Supplier';

            $orderId = $orderModel->insert([
                'order_number'     => $orderNumber,
                'buyer_id'         => $userId,
                'supplier_id'      => $supplierId,
                'subtotal'         => $orderSubtotal,
                'shipping_cost'    => $shippingCost,
                'additional_fee'   => 0,
                'discount_amount'  => 0,
                'total_amount'     => $totalAmount,
                'shipping_address' => $fullAddress,
                'recipient_name'   => $recipientName,
                'recipient_phone'  => $recipientPhone,
                'province'         => $province,
                'city'             => $city,
                'district'         => $district,
                'village'          => $village,
                'postal_code'      => $postalCode,
                'shipping_method'  => $shipMethod,
                'courier_name'     => $courierName,
                'courier_service'  => $courierService,
                'shipping_etd'     => $shippingEtd,
                'pickup_schedule'  => $pickupSchedule,
                'pickup_notes'     => $pickupNotes,
                'payment_method'   => $paymentMethod,
                'payment_status'   => 'menunggu_pembayaran',
                'notes'            => $notes,
                'status'           => 'menunggu_konfirmasi',
            ]);

            foreach ($itemsToInsert as $item) {
                $orderItemModel->insert([
                    'supply_order_id' => $orderId,
                    'product_id'      => $item['product_id'],
                    'product_name'    => $item['product_name'],
                    'unit'            => $item['unit'],
                    'unit_price'      => $item['unit_price'],
                    'quantity'        => $item['quantity'],
                    'subtotal'        => $item['subtotal'],
                ]);
                $productModel->update($item['product_id'], ['stock' => $item['new_stock']]);
            }

            $txCode = 'PAY-' . date('YmdHis') . '-' . strtoupper(substr(bin2hex(random_bytes(2)), 0, 4));
            $txData = [
                'supply_order_id'  => $orderId,
                'transaction_code' => $txCode,
                'payment_method'   => $paymentMethod,
                'bank_account_id'  => $paymentMethod === 'bank_transfer' ? $bankAccountId : null,
                'amount'           => $totalAmount,
                'unique_code'      => $uniqueCode,
                'total_payable'    => $totalPayable,
                'status'           => 'menunggu_pembayaran',
                'expires_at'       => $expiresAt,
            ];

            if ($paymentMethod === 'qris') {
                $qrisRes = $qrisService->createQrisTransaction($txCode, $totalPayable, [
                    'name'  => $recipientName,
                    'phone' => $recipientPhone,
                ]);
                if (! ($qrisRes['success'] ?? false)) {
                    $db->transRollback();
                    return redirect()->back()->withInput()->with('error', 'Gagal membuat transaksi QRIS: ' . ($qrisRes['error'] ?? 'Unknown error'));
                }
                $txData['gateway_name'] = $qrisRes['gateway_name'];
                $txData['gateway_transaction_id'] = $qrisRes['gateway_transaction_id'];
                $txData['qris_string'] = $qrisRes['qris_string'];
                $txData['qris_url'] = $qrisRes['qris_url'];
                $txData['raw_response'] = $qrisRes['raw_response'];
            } elseif ($paymentMethod === 'midtrans') {
                try {
                    $midtransService = new MidtransGatewayService();
                    $snapParams = [
                        'transaction_details' => [
                            'order_id'     => $txCode,
                            'gross_amount' => (int) round($totalPayable),
                        ],
                        'customer_details' => [
                            'first_name' => $recipientName,
                            'phone'      => $recipientPhone,
                            'email'      => (string) (session()->get('email') ?: 'petani@agrilink.local'),
                        ],
                        'callbacks' => [
                            'finish'   => base_url('payment/finish'),
                            'unfinish' => base_url('payment/unfinish'),
                            'error'    => base_url('payment/error'),
                        ],
                        'expiry' => [
                            'unit'     => 'hours',
                            'duration' => 24,
                        ],
                    ];
                    $snapRes = $midtransService->createTransaction($snapParams);
                    $txData['gateway_name']       = 'midtrans';
                    $txData['transaction_type']   = 'supply_order';
                    $txData['reference_id']       = $orderId;
                    $txData['midtrans_order_id']  = $txCode;
                    $txData['snap_token']         = $snapRes['token'];
                    $txData['redirect_url']       = $snapRes['redirect_url'];
                    $txData['transaction_status'] = 'pending';
                    $txData['expired_at']         = $expiresAt;
                    $txData['raw_response']       = json_encode($snapRes);
                } catch (\Throwable $e) {
                    $db->transRollback();
                    return redirect()->back()->withInput()->with('error', 'Gagal membuat transaksi Midtrans: ' . $e->getMessage());
                }
            }

            $paymentModel->insert($txData);

            $historyModel->insert([
                'order_type' => 'supply',
                'order_id'   => $orderId,
                'old_status' => '',
                'new_status' => 'menunggu_konfirmasi',
                'changed_by' => $userId,
                'notes'      => 'Pesanan dibuat melalui checkout (' . strtoupper($paymentMethod) . ')',
            ]);

            $createdOrderIds[] = $orderId;
        }

        $db->transComplete();

        if ($db->transStatus() === false || empty($createdOrderIds)) {
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan saat memproses pesanan. Keranjang Anda tetap aman.');
        }

        $isDirectBuy = (bool) $this->request->getPost('is_direct_buy');
        if (! $isDirectBuy) {
            // Remove only ordered items from session cart
            $sessionCart = session()->get('saprotan_cart') ?? [];
            $remaining = array_values(array_filter($sessionCart, static function ($item) use ($orderedProductIds) {
                return ! in_array((int) ($item['product_id'] ?? 0), $orderedProductIds, true);
            }));
            session()->set('saprotan_cart', $remaining);
            session()->setFlashdata('ordered_product_ids', $orderedProductIds);
        }

        return redirect()->to('/petani/payment/' . $createdOrderIds[0])
            ->with('success', 'Pesanan berhasil dibuat! Silakan selesaikan pembayaran Anda.');
    }

    public function payment(int $orderId)
    {
        $userId = (int) session()->get('user_id');
        $order = (new SupplyOrderModel())->select('supply_orders.*, users.nama_lengkap as supplier_name')
            ->join('users', 'users.id = supply_orders.supplier_id')
            ->where('supply_orders.id', $orderId)
            ->where('supply_orders.buyer_id', $userId)
            ->first();

        if (! $order) {
            return redirect()->to('/petani/pesanan')->with('error', 'Pesanan tidak ditemukan.');
        }

        $txModel = new PaymentTransactionModel();
        $tx = $txModel->where('supply_order_id', $orderId)->orderBy('id', 'DESC')->first();

        if ($tx) {
            $syncedStatus = $this->syncMidtransTransactionStatus($tx);
            if ($syncedStatus !== null) {
                $tx['status'] = $syncedStatus;
                $order['payment_status'] = $syncedStatus;
            }
        }

        // Check expiration
        if ($tx && $tx['status'] === 'menunggu_pembayaran' && ! empty($tx['expires_at']) && strtotime($tx['expires_at']) < time()) {
            $txModel->update($tx['id'], ['status' => 'kedaluwarsa']);
            (new SupplyOrderModel())->update($orderId, ['payment_status' => 'kedaluwarsa']);
            $tx['status'] = 'kedaluwarsa';
            $order['payment_status'] = 'kedaluwarsa';
        }

        $bank = null;
        if ($tx && ! empty($tx['bank_account_id'])) {
            $bank = (new BankAccountModel())->find((int) $tx['bank_account_id']);
        }

        $proofs = (new PaymentProofModel())->where('supply_order_id', $orderId)->orderBy('id', 'DESC')->findAll();
        $items = (new SupplyOrderItemModel())->where('supply_order_id', $orderId)->findAll();

        $midtransConfig = new MidtransConfig();

        return view('petani/payment', [
            'title'                => 'Pembayaran Pesanan',
            'subtitle'             => 'Selesaikan pembayaran untuk pesanan ' . $order['order_number'],
            'order'                => $order,
            'tx'                   => $tx,
            'bank'                 => $bank,
            'proofs'               => $proofs,
            'items'                => $items,
            'qrisSimulation'       => (new QrisGatewayService())->isSimulation(),
            'midtransClientKey'    => $midtransConfig->clientKey,
            'midtransIsProduction' => $midtransConfig->isProduction,
            'orderedIds'           => session()->getFlashdata('ordered_product_ids') ?? [],
        ]);
    }

    public function uploadProof(int $orderId)
    {
        $userId = (int) session()->get('user_id');
        $orderModel = new SupplyOrderModel();
        $order = $orderModel->where('id', $orderId)->where('buyer_id', $userId)->first();

        if (! $order) {
            return redirect()->back()->with('error', 'Pesanan tidak ditemukan.');
        }

        if ($order['payment_status'] === 'dibayar') {
            return redirect()->back()->with('error', 'Pesanan ini sudah dibayar.');
        }

        if ($order['payment_status'] === 'kedaluwarsa') {
            return redirect()->back()->with('error', 'Batas waktu pembayaran telah kedaluwarsa.');
        }

        $file = $this->request->getFile('proof_file');
        if (! $file || ! $file->isValid()) {
            return redirect()->back()->with('error', 'File bukti transfer wajib diunggah.');
        }

        $ext = strtolower($file->getClientExtension());
        if (! in_array($ext, ['jpg', 'jpeg', 'png', 'pdf'], true)) {
            return redirect()->back()->with('error', 'Format file harus JPG, PNG, atau PDF.');
        }

        if ($file->getSizeByUnit('kb') > 2048) {
            return redirect()->back()->with('error', 'Ukuran file maksimal 2 MB.');
        }

        $uploadDir = FCPATH . 'uploads/proofs';
        if (! is_dir($uploadDir)) {
            mkdir($uploadDir, 0775, true);
        }

        $newName = 'proof_' . $orderId . '_' . time() . '.' . $ext;
        $file->move($uploadDir, $newName);

        $txModel = new PaymentTransactionModel();
        $tx = $txModel->where('supply_order_id', $orderId)->orderBy('id', 'DESC')->first();

        (new PaymentProofModel())->insert([
            'payment_transaction_id' => $tx ? $tx['id'] : 0,
            'supply_order_id'        => $orderId,
            'file_path'              => 'uploads/proofs/' . $newName,
            'sender_name'            => trim((string) $this->request->getPost('sender_name')),
            'bank_origin'            => trim((string) $this->request->getPost('bank_origin')),
            'transfer_amount'        => (float) $this->request->getPost('transfer_amount'),
            'transfer_date'          => date('Y-m-d H:i:s'),
            'notes'                  => trim((string) $this->request->getPost('notes')),
            'verification_status'    => 'pending',
        ]);

        if ($tx) {
            $txModel->update($tx['id'], ['status' => 'menunggu_verifikasi']);
        }
        $orderModel->update($orderId, ['payment_status' => 'menunggu_verifikasi']);

        return redirect()->to('/petani/payment/' . $orderId)->with('success', 'Bukti transfer berhasil diunggah dan sedang menunggu verifikasi admin.');
    }

    public function checkStatus(int $orderId)
    {
        $userId = (int) session()->get('user_id');
        $order = (new SupplyOrderModel())->where('id', $orderId)->where('buyer_id', $userId)->first();
        if (! $order) {
            return $this->response->setStatusCode(404)->setJSON(['error' => 'Not found']);
        }

        $txModel = new PaymentTransactionModel();
        $tx = $txModel->where('supply_order_id', $orderId)->orderBy('id', 'DESC')->first();

        if ($tx) {
            $syncedStatus = $this->syncMidtransTransactionStatus($tx);
            if ($syncedStatus !== null) {
                $tx['status'] = $syncedStatus;
                $order['payment_status'] = $syncedStatus;
            }
        }

        if ($tx && $tx['status'] === 'menunggu_pembayaran' && ! empty($tx['expires_at']) && strtotime($tx['expires_at']) < time()) {
            $txModel->update($tx['id'], ['status' => 'kedaluwarsa']);
            (new SupplyOrderModel())->update($orderId, ['payment_status' => 'kedaluwarsa']);
            $order['payment_status'] = 'kedaluwarsa';
        }

        return $this->response->setJSON([
            'payment_status' => $order['payment_status'],
            'order_status'   => $order['status'],
        ]);
    }

    public function simulateQris(int $orderId)
    {
        $qrisService = new QrisGatewayService();
        if (! $qrisService->isSimulation()) {
            return redirect()->back()->with('error', 'Simulasi hanya tersedia pada mode development.');
        }

        $userId = (int) session()->get('user_id');
        $order = (new SupplyOrderModel())->where('id', $orderId)->where('buyer_id', $userId)->first();
        $tx = (new PaymentTransactionModel())->where('supply_order_id', $orderId)->orderBy('id', 'DESC')->first();

        if (! $order || ! $tx) {
            return redirect()->back()->with('error', 'Transaksi tidak ditemukan.');
        }

        if ($tx['status'] === 'dibayar') {
            return redirect()->to('/petani/payment/' . $orderId . '/confirmation');
        }

        $grossAmount = (string) ((int) round((float) $tx['total_payable']));
        $sig = $qrisService->generateSimulationSignature($tx['transaction_code'], '200', $grossAmount);

        $this->processWebhookPayload([
            'order_id'           => $tx['transaction_code'],
            'status_code'        => '200',
            'gross_amount'       => $grossAmount,
            'transaction_status' => 'settlement',
            'signature_key'      => $sig,
        ]);

        return redirect()->to('/petani/payment/' . $orderId . '/confirmation')->with('success', 'Pembayaran QRIS berhasil dikonfirmasi!');
    }

    public function confirmation(int $orderId)
    {
        $userId = (int) session()->get('user_id');
        $order = (new SupplyOrderModel())->select('supply_orders.*, users.nama_lengkap as supplier_name')
            ->join('users', 'users.id = supply_orders.supplier_id')
            ->where('supply_orders.id', $orderId)
            ->where('supply_orders.buyer_id', $userId)
            ->first();

        if (! $order) {
            return redirect()->to('/petani/pesanan')->with('error', 'Pesanan tidak ditemukan.');
        }

        $items = (new SupplyOrderItemModel())->where('supply_order_id', $orderId)->findAll();
        $tx = (new PaymentTransactionModel())->where('supply_order_id', $orderId)->orderBy('id', 'DESC')->first();

        if ($tx) {
            $syncedStatus = $this->syncMidtransTransactionStatus($tx);
            if ($syncedStatus !== null) {
                $tx['status'] = $syncedStatus;
                $order['payment_status'] = $syncedStatus;
            }
        }

        return view('petani/payment_confirmation', [
            'title'    => 'Konfirmasi Pembayaran',
            'subtitle' => 'Pembayaran Anda telah diterima',
            'order'    => $order,
            'items'    => $items,
            'tx'       => $tx,
        ]);
    }

    public function webhook()
    {
        $payload = $this->request->getJSON(true);
        if (! is_array($payload)) {
            return $this->response->setStatusCode(400)->setJSON(['error' => 'Invalid JSON']);
        }

        $result = $this->processWebhookPayload($payload);
        if (! $result['ok']) {
            return $this->response->setStatusCode($result['code'])->setJSON(['error' => $result['message']]);
        }

        return $this->response->setJSON(['ok' => true]);
    }

    protected function processWebhookPayload(array $payload): array
    {
        $qrisService = new QrisGatewayService();
        if (! $qrisService->verifyWebhookSignature($payload)) {
            return ['ok' => false, 'code' => 403, 'message' => 'Invalid signature'];
        }

        $txCode = (string) ($payload['order_id'] ?? '');
        $txStatus = (string) ($payload['transaction_status'] ?? '');

        $txModel = new PaymentTransactionModel();
        $tx = $txModel->where('transaction_code', $txCode)->first();
        if (! $tx) {
            return ['ok' => false, 'code' => 404, 'message' => 'Transaction not found'];
        }

        $newPaymentStatus = match ($txStatus) {
            'settlement', 'capture' => 'dibayar',
            'expire'                => 'kedaluwarsa',
            'cancel', 'deny'        => 'ditolak',
            'refund'                => 'dikembalikan',
            default                 => $tx['status'],
        };

        $txModel->update($tx['id'], [
            'status'       => $newPaymentStatus,
            'paid_at'      => $newPaymentStatus === 'dibayar' ? date('Y-m-d H:i:s') : $tx['paid_at'],
            'raw_response' => json_encode($payload),
        ]);

        (new SupplyOrderModel())->update((int) $tx['supply_order_id'], [
            'payment_status' => $newPaymentStatus,
        ]);

        return ['ok' => true, 'code' => 200, 'message' => 'Updated'];
    }

    protected function syncMidtransTransactionStatus(array $tx): ?string
    {
        if (($tx['payment_method'] ?? '') !== 'midtrans' || ($tx['status'] ?? '') !== 'menunggu_pembayaran') {
            return null;
        }

        $midtransOrderId = (string) ($tx['midtrans_order_id'] ?? $tx['transaction_code'] ?? '');
        if ($midtransOrderId === '') {
            return null;
        }

        try {
            $statusRes = (new MidtransGatewayService())->getTransactionStatus($midtransOrderId);
            $transactionStatus = (string) ($statusRes->transaction_status ?? '');
            $fraudStatus       = (string) ($statusRes->fraud_status ?? '');
            $paymentType       = (string) ($statusRes->payment_type ?? '');
            $transactionId     = (string) ($statusRes->transaction_id ?? '');

            $newStatus = match ($transactionStatus) {
                'settlement'     => 'dibayar',
                'capture'        => ($fraudStatus === 'accept') ? 'dibayar' : 'menunggu_pembayaran',
                'pending'        => 'menunggu_pembayaran',
                'expire'         => 'kedaluwarsa',
                'deny', 'cancel' => 'ditolak',
                'refund'         => 'dikembalikan',
                default          => $tx['status'],
            };

            if ($newStatus !== $tx['status']) {
                (new PaymentTransactionModel())->update((int) $tx['id'], [
                    'status'             => $newStatus,
                    'transaction_id'     => $transactionId ?: ($tx['transaction_id'] ?? null),
                    'payment_type'       => $paymentType ?: ($tx['payment_type'] ?? null),
                    'transaction_status' => $transactionStatus ?: ($tx['transaction_status'] ?? null),
                    'fraud_status'       => $fraudStatus ?: ($tx['fraud_status'] ?? null),
                    'paid_at'            => $newStatus === 'dibayar' ? date('Y-m-d H:i:s') : ($tx['paid_at'] ?? null),
                    'raw_response'       => json_encode($statusRes),
                ]);

                (new SupplyOrderModel())->update((int) $tx['supply_order_id'], [
                    'payment_status' => $newStatus,
                ]);
            }

            return $newStatus;
        } catch (\Throwable $e) {
            return null;
        }
    }
}
