<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddTrackingColumnsToSupplyOrders extends Migration
{
    public function up()
    {
        $this->forge->addColumn('supply_orders', [
            'tracking_number' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true, 'after' => 'shipping_etd'],
            'shipped_at'      => ['type' => 'DATETIME', 'null' => true, 'after' => 'tracking_number'],
        ]);

        $this->db->query("ALTER TABLE supply_orders MODIFY COLUMN status ENUM('menunggu_konfirmasi','dikonfirmasi','diproses','dikemas','siap_diambil','dalam_pengiriman','selesai','dibatalkan','ditolak') NOT NULL DEFAULT 'menunggu_konfirmasi'");
    }

    public function down()
    {
        $this->forge->dropColumn('supply_orders', ['tracking_number', 'shipped_at']);
    }
}
