<?php

namespace App\Models;

use CodeIgniter\Model;

class HargaKomoditasModel extends Model
{
    protected $table            = 'harga_komoditas';
    protected $primaryKey       = 'id_harga';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    protected $allowedFields = [
        'nama_komoditas',
        'harga_per_kg',
        'satuan',
        'tanggal_update',
        'keterangan'
    ];
}
