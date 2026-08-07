<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateWarehouseTables extends Migration
{
    public function up()
    {
        // 1. Tabel Users (untuk Role Admin & Management)
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'username'    => ['type' => 'VARCHAR', 'constraint' => 50],
            'password'    => ['type' => 'VARCHAR', 'constraint' => 255],
            'role'        => ['type' => 'ENUM', 'constraint' => ['Admin', 'Management'], 'default' => 'Admin'],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('users');

        // 2. Tabel Products (Stok Barang)
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'sku'         => ['type' => 'VARCHAR', 'constraint' => 50, 'unique' => true],
            'nama_barang' => ['type' => 'VARCHAR', 'constraint' => 100],
            'stok'        => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('products');

        // 3. Tabel StockLogs (Tracking Pergerakan Barang Keluar/Masuk)
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'product_id'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'user_id'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'tipe'        => ['type' => 'ENUM', 'constraint' => ['Masuk', 'Keluar']],
            'jumlah'      => ['type' => 'INT', 'constraint' => 11],
            'keterangan'  => ['type' => 'TEXT', 'null' => true],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('product_id', 'products', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('stock_logs');
    }

    public function down()
    {
        $this->forge->dropTable('stock_logs');
        $this->forge->dropTable('products');
        $this->forge->dropTable('users');
    }
}