<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\HargaKomoditasModel;

class HargaKomoditasController extends BaseController
{
    protected $hargaModel;

    public function __construct()
    {
        $this->hargaModel = new HargaKomoditasModel();
    }

    // READ: Menampilkan data harga
    public function index()
    {
        $data = $this->hargaModel->findAll();

        return $this->response->setJSON([
            'status' => 'success',
            'data'   => $data
        ]);
    }

    // CREATE: Menambahkan harga komoditas
    public function store()
    {
        $data = $this->request->getJSON(true) ?? $this->request->getPost();

        if (
            empty($data['nama_komoditas']) ||
            !isset($data['harga_per_kg']) ||
            !is_numeric($data['harga_per_kg']) ||
            $data['harga_per_kg'] <= 0
        ) {
            return $this->response->setStatusCode(400)->setJSON([
                'status'  => 'error',
                'message' => 'Nama komoditas dan harga wajib diisi dengan benar.'
            ]);
        }

        $this->hargaModel->insert([
            'nama_komoditas' => $data['nama_komoditas'],
            'harga_per_kg'   => $data['harga_per_kg'],
            'satuan'         => $data['satuan'] ?? 'kg',
            'tanggal_update' => date('Y-m-d H:i:s'),
            'keterangan'     => $data['keterangan'] ?? null
        ]);

        return $this->response->setJSON([
            'status'  => 'success',
            'message' => 'Harga komoditas berhasil ditambahkan.'
        ]);
    }

    // UPDATE: Mengubah harga komoditas
    public function update($id)
    {
        $harga = $this->hargaModel->find($id);

        if (!$harga) {
            return $this->response->setStatusCode(404)->setJSON([
                'status'  => 'error',
                'message' => 'Data harga tidak ditemukan.'
            ]);
        }

        $data = $this->request->getJSON(true) ?? $this->request->getPost();

        if (
            empty($data['nama_komoditas']) ||
            !isset($data['harga_per_kg']) ||
            !is_numeric($data['harga_per_kg']) ||
            $data['harga_per_kg'] <= 0
        ) {
            return $this->response->setStatusCode(400)->setJSON([
                'status'  => 'error',
                'message' => 'Nama komoditas dan harga wajib diisi dengan benar.'
            ]);
        }

        $this->hargaModel->update($id, [
            'nama_komoditas' => $data['nama_komoditas'],
            'harga_per_kg'   => $data['harga_per_kg'],
            'satuan'         => $data['satuan'] ?? 'kg',
            'tanggal_update' => date('Y-m-d H:i:s'),
            'keterangan'     => $data['keterangan'] ?? null
        ]);

        return $this->response->setJSON([
            'status'  => 'success',
            'message' => 'Harga komoditas berhasil diperbarui.'
        ]);
    }

    // DELETE: Menghapus data harga
    public function delete($id)
    {
        $harga = $this->hargaModel->find($id);

        if (!$harga) {
            return $this->response->setStatusCode(404)->setJSON([
                'status'  => 'error',
                'message' => 'Data harga tidak ditemukan.'
            ]);
        }

        $this->hargaModel->delete($id);

        return $this->response->setJSON([
            'status'  => 'success',
            'message' => 'Data harga berhasil dihapus.'
        ]);
    }
}
