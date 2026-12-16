<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;

class AktivitasController extends ResourceController
{
    public function index()
    {
        $db = db_connect();
        $sql = "SELECT tanggal, jenis, judul, rincian FROM (
            SELECT id_petani AS tanggal, 'Anggota baru' AS jenis, nama_petani AS judul, alamat AS rincian FROM petani
            UNION ALL SELECT tanggal_panen, 'Panen dicatat', nama_komoditas, CONCAT(jumlah_kg, ' kg') FROM hasil_panen
            UNION ALL SELECT tanggal_penjualan, 'Penjualan tercatat', status, CONCAT(total_harga, ' rupiah') FROM penjualan
            UNION ALL SELECT tanggal_distribusi, 'Distribusi dicatat', status, CONCAT(jumlah, ' unit') FROM distribusi_saprotan
        ) aktivitas ORDER BY tanggal DESC LIMIT 10";
        return $this->respond(['status' => 'success', 'data' => $db->query($sql)->getResultArray()]);
    }
}
