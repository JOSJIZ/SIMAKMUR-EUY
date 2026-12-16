<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;

class AktivitasController extends ResourceController
{
    public function index()
    {
        $db = db_connect();
        $activityQueries = [];
        if (session()->get('logged_in') && session()->get('role') === 'admin') {
            $activityQueries[] = "SELECT id_petani AS tanggal, 'Anggota baru' AS jenis, nama_petani AS judul, alamat AS rincian FROM petani";
        }
        $activityQueries[] = "SELECT tanggal_panen AS tanggal, 'Panen dicatat' AS jenis, nama_komoditas AS judul, CONCAT(jumlah_kg, ' kg') AS rincian FROM hasil_panen";
        $activityQueries[] = "SELECT tanggal_penjualan AS tanggal, 'Penjualan tercatat' AS jenis, status AS judul, CONCAT(total_harga, ' rupiah') AS rincian FROM penjualan";
        $activityQueries[] = "SELECT tanggal_distribusi AS tanggal, 'Distribusi dicatat' AS jenis, status AS judul, CONCAT(jumlah, ' unit') AS rincian FROM distribusi_saprotan";

        $sql = "SELECT tanggal, jenis, judul, rincian FROM (" . implode(' UNION ALL ', $activityQueries) . ") aktivitas ORDER BY tanggal DESC LIMIT 10";
        return $this->respond(['status' => 'success', 'data' => $db->query($sql)->getResultArray()]);
    }
}
