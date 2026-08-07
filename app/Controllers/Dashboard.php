<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\StockLogModel;
use Dompdf\Dompdf;
use Dompdf\Options;

class Dashboard extends BaseController
{
    protected $productModel;
    protected $stockLogModel;

    public function __construct()
    {
        $this->productModel  = new ProductModel();
        $this->stockLogModel = new StockLogModel();
    }

    // Helper untuk membuat SKU Otomatis (BRG-001, BRG-002, dst)
    private function generateNextSku()
    {
        $lastProduct = $this->productModel->orderBy('id', 'DESC')->first();

        if (!$lastProduct || !isset($lastProduct['sku'])) {
            return 'BRG-001';
        }

        // Ambil MURNI KARAKTER ANGKA saja (mengabaikan tanda minus/strip)
        $cleanNumber = preg_replace('/[^0-9]/', '', $lastProduct['sku']);
        $number = (int) $cleanNumber;
        $nextNum = $number + 1;

        return 'BRG-' . sprintf('%03d', $nextNum);
    }

    public function index()
    {
        // Tangkap & bersihkan keyword pencarian dari URL/Form
        $searchProduct = trim($this->request->getGet('search_product') ?? '');
        $searchLog     = trim($this->request->getGet('search_log') ?? '');

        // 1. QUERY & PAGINATION STOK BARANG (Limit: 6 data per halaman)
        if ($searchProduct !== '') {
            $this->productModel
                 ->groupStart()
                    ->like('sku', $searchProduct)
                    ->orLike('nama_barang', $searchProduct)
                 ->groupEnd();
        }
        $products     = $this->productModel->paginate(6, 'products');
        $pagerProduct = $this->productModel->pager;

        // 2. QUERY & PAGINATION LOG TRACKING (Limit: 5 data per halaman)
        $logBuilder = $this->stockLogModel
                           ->select('stock_logs.*, products.sku, products.nama_barang, users.username')
                           ->join('products', 'products.id = stock_logs.product_id', 'left')
                           ->join('users', 'users.id = stock_logs.user_id', 'left');

        if ($searchLog !== '') {
            $logBuilder->groupStart()
                        ->like('products.sku', $searchLog)
                        ->orLike('products.nama_barang', $searchLog) // Menggunakan alias tabel presisi
                        ->orLike('users.username', $searchLog)
                        ->orLike('stock_logs.keterangan', $searchLog)
                        ->orLike('stock_logs.tipe', $searchLog)
                       ->groupEnd();
        }
    
        $stockLogs = $logBuilder->orderBy('stock_logs.created_at', 'DESC')
                                ->paginate(5, 'logs');
        $pagerLog  = $this->stockLogModel->pager;

        $data = [
            'products'       => $products,
            'pager_product'  => $pagerProduct,
            'search_product' => $searchProduct,

            'stock_logs'     => $stockLogs,
            'pager_log'      => $pagerLog,
            'search_log'     => $searchLog,

            'role'           => session()->get('role'),
            'username'       => session()->get('username'),
            'next_sku'       => $this->generateNextSku()
        ];

        return view('dashboard/index', $data);
    }

    // Auto SKU Permanent
    public function createProduct()
    {
        $userId = session()->get('user_id');

        if (!$userId) {
            return redirect()->to('/login')->with('error', 'Sesi Anda telah berakhir, silakan login kembali.');
        }

        $rules = [
            'nama_barang' => [
                'rules'  => 'required',
                'errors' => ['required' => 'Nama barang wajib diisi.']
            ],
            'stok_awal' => [
                'rules'  => 'required|numeric|greater_than[0]',
                'errors' => [
                    'required'     => 'Stok awal wajib diisi.',
                    'greater_than' => 'Stok awal harus lebih dari 0.'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            $error = $this->validator->getErrors();
            return redirect()->back()->withInput()->with('error', reset($error));
        }

        // Generate SKU otomatis secara server-side
        $sku        = $this->generateNextSku();
        $namaBarang = $this->request->getPost('nama_barang');
        $stokAwal   = $this->request->getPost('stok_awal');
        $keterangan = $this->request->getPost('keterangan');

        // Validasi ganda mencegah error duplicate entry jika SKU sudah ada di DB
        $existing = $this->productModel->where('sku', $sku)->first();
        if ($existing) {
            $maxProduct = $this->productModel->selectMax('id')->first();
            $nextId     = ($maxProduct['id'] ?? 0) + 1;
            $sku        = 'BRG-' . sprintf('%03d', $nextId);
        }

        $productId = $this->productModel->insert([
            'sku'         => $sku,
            'nama_barang' => $namaBarang,
            'stok'        => $stokAwal,
            'keterangan'  => $keterangan
        ]);

        $currentTime = date('Y-m-d H:i:s');

        $this->stockLogModel->insert([
            'product_id' => $productId,
            'user_id'    => $userId,
            'tipe'       => 'Masuk',
            'jumlah'     => $stokAwal,
            'keterangan' => $keterangan ?: 'Barang Baru Masuk',
            'created_at' => $currentTime
        ]);

        return redirect()->to('/dashboard')->with('success', "Barang baru ($sku) berhasil ditambahkan!");
    }

    // Method Update Barang Master (Edit Nama & Stok)
    public function updateProduct($id)
    {
        $product = $this->productModel->find($id);

        if (!$product) {
            return redirect()->to('/dashboard')->with('error', 'Data barang tidak ditemukan.');
        }

        $namaBarang = $this->request->getPost('nama_barang');
        $stok       = $this->request->getPost('stok');

        $this->productModel->update($id, [
            'nama_barang' => $namaBarang,
            'stok'        => (int) $stok
        ]);

        return redirect()->to('/dashboard')->with('success', 'Data barang berhasil diperbarui!');
    }

    // Method Delete Barang Master
    public function deleteProduct($id)
    {
        $product = $this->productModel->find($id);

        if (!$product) {
            return redirect()->to('/dashboard')->with('error', 'Data barang tidak ditemukan.');
        }

        // Hapus log tracking terkait agar terhindar dari constraint foreign key
        $this->stockLogModel->where('product_id', $id)->delete();
        
        // Hapus barang master
        $this->productModel->delete($id);

        return redirect()->to('/dashboard')->with('success', 'Barang beserta riwayat lognya berhasil dihapus!');
    }

    public function deleteLog($id)
    {
        $log = $this->stockLogModel->find($id);
        if (!$log) {
            return redirect()->back()->with('error', 'Data log tidak ditemukan.');
        }

        $product = $this->productModel->find($log['product_id']);
        if ($product) {
            $newStok = $product['stok'];
            if ($log['tipe'] === 'Masuk') {
                $newStok -= $log['jumlah'];
            } else if ($log['tipe'] === 'Keluar') {
                $newStok += $log['jumlah'];
            }

            $this->productModel->update($log['product_id'], ['stok' => max(0, $newStok)]);
        }

        $this->stockLogModel->delete($id);

        return redirect()->to('/dashboard')->with('success', 'Log transaksi berhasil dihapus dan stok telah disesuaikan.');
    }

    public function updateLog($id)
    {
        $oldLog = $this->stockLogModel->find($id);

        if (!$oldLog) {
            return redirect()->to('/dashboard')->with('error', 'Data log tidak ditemukan.');
        }

        $newProductId = $this->request->getPost('product_id');
        $newTipe      = $this->request->getPost('tipe');
        $newJumlah    = (int)$this->request->getPost('jumlah');
        $keterangan   = $this->request->getPost('keterangan');

        $oldProduct = $this->productModel->find($oldLog['product_id']);
        if ($oldProduct) {
            if ($oldLog['tipe'] === 'Masuk') {
                $rollbackStok = $oldProduct['stok'] - $oldLog['jumlah'];
            } else {
                $rollbackStok = $oldProduct['stok'] + $oldLog['jumlah'];
            }
            $this->productModel->update($oldLog['product_id'], ['stok' => max(0, $rollbackStok)]);
        }

        $newProduct = $this->productModel->find($newProductId);
        if ($newProduct) {
            if ($newTipe === 'Masuk') {
                $finalStok = $newProduct['stok'] + $newJumlah;
            } else {
                $finalStok = $newProduct['stok'] - $newJumlah;
            }
            $this->productModel->update($newProductId, ['stok' => max(0, $finalStok)]);
        }

        $this->stockLogModel->update($id, [
            'product_id' => $newProductId,
            'tipe'       => $newTipe,
            'jumlah'     => $newJumlah,
            'keterangan' => $keterangan,
        ]);

        return redirect()->to('/dashboard')->with('success', 'Log transaksi dan stok berhasil diperbarui.');
    }

    public function exportPdf()
    {
        $logs = $this->stockLogModel->getLogsForReport();

        $totalMasuk = 0;
        $totalKeluar = 0;
        foreach ($logs as $log) {
            if ($log['tipe'] === 'Masuk') {
                $totalMasuk += $log['jumlah'];
            } else {
                $totalKeluar += $log['jumlah'];
            }
        }

        $data = [
            'logs'        => $logs,
            'totalMasuk'  => $totalMasuk,
            'totalKeluar' => $totalKeluar,
            'username'    => session()->get('username') ?? 'Admin',
            'tglCetak'    => date('d-m-Y H:i')
        ];

        $html = view('dashboard/pdf_laporan', $data);

        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $dompdf->stream("Laporan_Pergerakan_Stok_" . date('Ymd_His') . ".pdf", ["Attachment" => false]);
    }
}