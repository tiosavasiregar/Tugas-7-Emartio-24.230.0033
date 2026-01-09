<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Pelanggan extends Migration
{
    public function up()
    {
        $this->forge->addField([
        'id_pelanggan' => [
            'type' => 'INT',
            'constraint' => 11,
            'unsigned' => true,
            'auto_increment' => true,
        ],
        'nama_pelanggan' => [
            'type' => 'VARCHAR',
            'constraint' => 255,
        ],
        'alamat' => [
            'type' => 'TEXT',
        ],
        'telepon' => [
            'type' => 'VARCHAR',
            'constraint' => 20,
        ],
        'created_at DATETIME NULL',
        'updated_at DATETIME NULL',
        ]);
        $this->forge->addKey('id_pelanggan', true);
        $this->forge->createTable('pelanggan');
    }

    public function down()
    {
        $this->forge->dropTable('pelanggan');
    }
}
