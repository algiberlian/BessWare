<?php
namespace App\Models;
use CodeIgniter\Model;

class StockLogModel extends Model
{
    protected $table = 'stock_logs';
    protected $primaryKey = 'id';
    protected $allowedFields = ['product_id', 'user_id', 'tipe', 'jumlah', 'keterangan', 'created_at'];
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = '';

    public function getLogs()
    {
        return $this->select('stock_logs.*, products.nama_barang, products.sku, users.username')
                    ->join('products', 'products.id = stock_logs.product_id')
                    ->join('users', 'users.id = stock_logs.user_id')
                    ->orderBy('stock_logs.created_at', 'DESC')
                    ->findAll();
    }
    
    public function getLogsForReport()
    {
        return $this->select ('stock_logs.*, products.nama_barang, products.sku, users.username')
        ->join('products', 'products.id = stock_logs.product_id')
        ->join('users', 'users.id = stock_logs.user_id')
        ->orderBy('stock_logs.created_at', 'ASC')
        ->FindAll();
    }
}