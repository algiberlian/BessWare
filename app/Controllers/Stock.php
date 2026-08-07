<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\StockLogModel;

class Stock extends BaseController
{
    public function updateStock()
    {
        // Proteksi hanya Admin yang bisa melakukan aksi transaksi
        if (session()->get('role') !== 'Admin') {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak!');
        }

        $productModel  = new ProductModel();
        $stockLogModel = new StockLogModel();

        $productId  = $this->request->getPost('product_id');
        $tipe       = $this->request->getPost('tipe'); // 'Masuk' atau 'Keluar'
        $jumlah     = (int) $this->request->getPost('jumlah');
        $keterangan = $this->request->getPost('keterangan');

        $product = $productModel->find($productId);

        if (!$product) {
            return redirect()->to('/dashboard')->with('error', 'Barang tidak ditemukan.');
        }

        if ($tipe === 'Masuk') {
            $stokBaru = $product['stok'] + $jumlah;
        } else {
            if ($product['stok'] < $jumlah) {
                return redirect()->to('/dashboard')->with('error', 'Stok tidak mencukupi!');
            }
            $stokBaru = $product['stok'] - $jumlah;
        }

        // Update stok barang
        $productModel->update($productId, ['stok' => $stokBaru]);

        // Catat ke log tracking
        $stockLogModel->insert([
            'product_id' => $productId,
            'user_id'    => session()->get('user_id'),
            'tipe'       => $tipe,
            'jumlah'     => $jumlah,
            'keterangan' => $keterangan,
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/dashboard')->with('success', 'Transaksi stok berhasil diperbarui!');
    }

    // --- TAMBAHKAN METHOD BARU DI BAWAH INI ---
    public function updateMaster()
    {
        if (session()->get('role') !== 'Admin') {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak!');
        }

        $productModel = new ProductModel();

        $productId = $this->request->getPost('product_id');
        $stok      = $this->request->getPost('stok');

        // Update stok barang berdasarkan product_id yang dipilih dari dropdown modal
        $productModel->update($productId, [
            'stok' => $stok
        ]);

        return redirect()->to('/dashboard')->with('success', 'Data stok barang berhasil diperbarui!');
    }
}