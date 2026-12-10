<?php

namespace App\Models;

use CodeIgniter\Model;

class PengajuanPupukModel extends Model
{
    protected $table            = 'pengajuan_pupuk';
    protected $primaryKey       = 'id_pengajuan';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    protected $allowedFields = [
        'id_petani',
        'id_produk',
        'luas_lahan',
        'komoditas_tanam',
        'jumlah_diajukan',
        'alasan',
        'status',
        'catatan_admin',
        'dokumen_ktp',
        'tanggal_pengajuan'
    ];
}
