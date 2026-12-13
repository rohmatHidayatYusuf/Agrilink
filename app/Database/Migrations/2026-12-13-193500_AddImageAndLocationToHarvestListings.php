<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddImageAndLocationToHarvestListings extends Migration
{
    public function up()
    {
        $this->forge->addColumn('harvest_listings', [
            'image_path' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
                'after'      => 'description',
            ],
            'location' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
                'null'       => true,
                'after'      => 'min_order',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('harvest_listings', ['image_path', 'location']);
    }
}
