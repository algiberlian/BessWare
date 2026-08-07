<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class WarehouseSeeder extends Seeder
{
    public function run()
    {
        // Insert Data User Default (Password: admin123 & mgmt123)
        $userData = [
            [
                'username' => 'admin',
                'password' => password_hash('admin123', PASSWORD_BCRYPT),
                'role'     => 'Admin'
            ],
            [
                'username' => 'management',
                'password' => password_hash('mgmt123', PASSWORD_BCRYPT),
                'role'     => 'Management'
            ]
        ];
        $this->db->table('users')->insertBatch($userData);

        // Insert Sample Product Data
        $productData = [
            ['sku' => 'BRG-001', 'nama_barang' => 'Laptop Asus Vivobook', 'stok' => 15],
            ['sku' => 'BRG-002', 'nama_barang' => 'Monitor LG 24 Inch', 'stok' => 8],
            ['sku' => 'BRG-003', 'nama_barang' => 'Keyboard Mekanikal RGB', 'stok' => 25],
        ];
        $this->db->table('products')->insertBatch($productData);
    }
}