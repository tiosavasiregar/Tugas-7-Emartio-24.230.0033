<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Transaksi extends Migration
{
    public function up()
    {
        $this->forge->addField([
        'id_transaksi' => [
            'type' => 'INT',
            'constraint' => 11,
            'unsigned' =>true,
            'auto_increment' => true
        ],
        'id_pelanggan' => [
            'type' => 'INT',
            'unsigned' =>true,
        ],
        'tanggal' => [
            'type' => 'DATE'
        ],
        'total' =>[
            'type' => 'INT',
            'constraint' => 11,
        ],
        'created_at DATETIME NULL',
        'updated_at DATETIME NULL',
        ]);
        $this->forge->addKey('id_transaksi', true);
        $this->forge->addForeignKey('id_pelanggan', 'pelanggan','id_transaksi','CASCADE','CASCADE');
        $this->forge->createTable('transaksi');
    }

    public function down()
    {
        $this->forge->dropTable('transaksi');
    }
}
