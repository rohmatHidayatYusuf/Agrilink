<?php

namespace App\Controllers;

use App\Models\HarvestListingModel;
use App\Models\HarvestRecordModel;
use App\Models\SalesOrderItemModel;
use App\Models\SalesOrderModel;

class BuyerController extends BaseController
{
    public function dashboard()
    {
        $userId = (int) session()->get('user_id');
        $orderModel = new SalesOrderModel();
        $listingModel = new HarvestListingModel();

        $totalOrders = $orderModel->where('buyer_id', $userId)->countAllResults();
        $activeListings = $listingModel->where('status', 'active')->where('quantity_available >', 0)->countAllResults();
        $recentOrders = $orderModel->select('sales_orders.*, users.nama_lengkap as seller_name')
            ->join('users', 'users.id = sales_orders.seller_id')
            ->where('sales_orders.buyer_id', $userId)
            ->orderBy('sales_orders.created_at', 'DESC')
            ->limit(5)
            ->findAll();

        return view('buyer/dashboard', [
            'title'          => 'Dashboard Buyer',
            'subtitle'       => 'Ringkasan pencarian hasil tani dan pesanan Anda',
            'totalOrders'    => $totalOrders,
            'activeListings' => $activeListings,
            'recentOrders'   => $recentOrders,
        ]);
    }

    public function katalog()
    {
        $q = trim((string) $this->request->getGet('q'));
        $listingModel = new HarvestListingModel();

        $builder = $listingModel->select('harvest_listings.*, harvest_records.commodity, users.nama_lengkap as seller_name')
            ->join('harvest_records', 'harvest_records.id = harvest_listings.harvest_record_id')
            ->join('users', 'users.id = harvest_listings.seller_id')
            ->where('harvest_listings.status', 'active')
            ->where('harvest_listings.quantity_available >', 0);

        if ($q !== '') {
            $builder->groupStart()
                ->like('harvest_listings.title', $q)
                ->orLike('harvest_records.commodity', $q)
                ->groupEnd();
        }

        $listings = $builder->orderBy('harvest_listings.created_at', 'DESC')->findAll();

        return view('buyer/katalog', [
            'title'    => 'Katalog Hasil Tani',
            'subtitle' => 'Temukan dan pesan hasil pertanian langsung dari petani',
            'listings' => $listings,
            'q'        => $q,
        ]);
    }

    public function placeOrder()
    {
        $userId = (int) session()->get('user_id');
        $listingId = (int) $this->request->getPost('harvest_listing_id');
        $quantity = (float) $this->request->getPost('quantity');
        $address = trim((string) $this->request->getPost('delivery_address'));

        if ($quantity <= 0 || $address === '') {
            return redirect()->back()->with('error', 'Jumlah pesanan dan alamat pengiriman wajib diisi.');
        }

        $db = \Config\Database::connect();
        $db->transStart();

        $listingModel = new HarvestListingModel();
        $listing = $listingModel->where('id', $listingId)->where('status', 'active')->first();

        if (! $listing) {
            $db->transRollback();
            return redirect()->back()->with('error', 'Penawaran tidak tersedia.');
        }

        if ($quantity < (float) $listing['min_order']) {
            $db->transRollback();
            return redirect()->back()->with('error', 'Minimal pemesanan adalah ' . $listing['min_order'] . ' ' . $listing['unit']);
        }

        if ($quantity > (float) $listing['quantity_available']) {
            $db->transRollback();
            return redirect()->back()->with('error', 'Stok tidak mencukupi. Tersedia: ' . $listing['quantity_available'] . ' ' . $listing['unit']);
        }

        $subtotal = $quantity * (float) $listing['price_per_unit'];
        $orderNumber = 'ORD-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));

        $orderId = (new SalesOrderModel())->insert([
            'order_number'     => $orderNumber,
            'buyer_id'         => $userId,
            'seller_id'        => (int) $listing['seller_id'],
            'subtotal'         => $subtotal,
            'shipping_cost'    => 0,
            'total_amount'     => $subtotal,
            'delivery_address' => $address,
            'notes'            => trim((string) $this->request->getPost('notes')),
            'status'           => 'menunggu_konfirmasi',
        ]);

        (new SalesOrderItemModel())->insert([
            'sales_order_id'     => $orderId,
            'harvest_listing_id' => $listingId,
            'harvest_record_id'  => (int) $listing['harvest_record_id'],
            'title'              => $listing['title'],
            'unit'               => $listing['unit'],
            'unit_price'         => (float) $listing['price_per_unit'],
            'quantity'           => $quantity,
            'subtotal'           => $subtotal,
        ]);

        $newAvail = (float) $listing['quantity_available'] - $quantity;
        $listingModel->update($listingId, [
            'quantity_available' => $newAvail,
            'status'             => $newAvail <= 0 ? 'sold_out' : 'active',
        ]);

        $harvestModel = new HarvestRecordModel();
        $record = $harvestModel->find($listing['harvest_record_id']);
        if ($record) {
            $harvestModel->update($record['id'], [
                'quantity_sold' => (float) $record['quantity_sold'] + $quantity,
            ]);
        }

        $db->transComplete();

        return redirect()->to('/buyer/pesanan')->with('success', 'Pesanan ' . $orderNumber . ' berhasil dibuat.');
    }

    public function pesanan()
    {
        $userId = (int) session()->get('user_id');
        $orders = (new SalesOrderModel())->select('sales_orders.*, users.nama_lengkap as seller_name')
            ->join('users', 'users.id = sales_orders.seller_id')
            ->where('sales_orders.buyer_id', $userId)
            ->orderBy('sales_orders.created_at', 'DESC')
            ->findAll();

        return view('buyer/pesanan', [
            'title'    => 'Pesanan Saya',
            'subtitle' => 'Pantau status pembelian hasil pertanian Anda',
            'orders'   => $orders,
        ]);
    }
}
