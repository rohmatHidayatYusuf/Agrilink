<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateUsersTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'auto_increment' => true],
            'nama_lengkap' => ['type' => 'VARCHAR', 'constraint' => 100],
            'username'     => ['type' => 'VARCHAR', 'constraint' => 50, 'unique' => true],
            'email'        => ['type' => 'VARCHAR', 'constraint' => 100, 'unique' => true],
            'password'     => ['type' => 'VARCHAR', 'constraint' => 255],
            'role'         => ['type' => 'ENUM', 'constraint' => ['petani', 'supplier', 'buyer', 'admin'], 'default' => 'petani'],
            'telepon'      => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'alamat'       => ['type' => 'TEXT', 'null' => true],
            'foto_profil'  => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'status'       => ['type' => 'ENUM', 'constraint' => ['active', 'inactive', 'suspended'], 'default' => 'active'],
            'created_at'   => ['type' => 'TIMESTAMP', 'null' => true],
            'updated_at'   => ['type' => 'TIMESTAMP', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('users', true);
    }

    public function down()
    {
        $this->forge->dropTable('users', true);
    }
}
