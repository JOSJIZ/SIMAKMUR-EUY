<?php

namespace App\Models;

use CodeIgniter\Model;

class PenjualanModel extends Model
{
    protected $table            = 'penjualan';
    protected $primaryKey       = 'id_penjualan';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    protected $allowedFields = [
        'id_panen',
        'tanggal_penjualan',
        'jumlah_kg',
        'harga_per_kg',
        'total_harga',
        'status',
        'keterangan'
    ];
}
