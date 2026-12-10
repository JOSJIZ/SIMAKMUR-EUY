<?php

namespace App\Models;

use CodeIgniter\Model;

class DistribusiSaprotanModel extends Model
{
    protected $table            = 'distribusi_saprotan';
    protected $primaryKey       = 'id_distribusi';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    protected $allowedFields = [
        'id_petani',
        'id_produk',
        'jumlah',
        'tanggal_distribusi',
        'status',
        'keterangan'
    ];
}
