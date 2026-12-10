<?php

namespace App\Models;

use CodeIgniter\Model;

class HasilPanenModel extends Model
{
    protected $table            = 'hasil_panen';
    protected $primaryKey       = 'id_panen';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    protected $allowedFields = [
        'id_petani',
        'nama_komoditas',
        'jumlah_kg',
        'tanggal_panen',
        'kualitas',
        'keterangan'
    ];
}
