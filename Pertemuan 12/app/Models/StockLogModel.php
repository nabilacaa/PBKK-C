<?php

namespace App\Models;

use CodeIgniter\Model;

class StockLogModel extends Model
{
    protected $table         = 'stock_logs';
    protected $primaryKey    = 'id_log';
    protected $returnType    = 'array';
    protected $allowedFields = ['id_product', 'id_user', 'change', 'stock_after', 'note'];
    protected $useTimestamps = true;
    protected $updatedField  = '';

    /**
     * Riwayat terbaru beserta nama produk dan nama pengguna yang mengubah.
     */
    public function terbaru(int $batas = 10, ?int $idProduct = null): array
    {
        $this->select('stock_logs.*, products.name AS product, users.name AS user')
            ->join('products', 'products.id_product = stock_logs.id_product')
            ->join('users', 'users.id_user = stock_logs.id_user', 'left')
            ->orderBy('stock_logs.id_log', 'DESC');

        if ($idProduct !== null) {
            $this->where('stock_logs.id_product', $idProduct);
        }

        return $this->findAll($batas);
    }
}
