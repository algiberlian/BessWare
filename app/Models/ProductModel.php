<?php
namespace APP\Models;
use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table = 'products';
    protected $primaryKey = 'id';
    protected $allowedFields = ['sku', 'nama_barang', 'stok'];
    protected $useTimestamps = true;
}