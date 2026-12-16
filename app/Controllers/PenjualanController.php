<?php

namespace App\Controllers;

use App\Models\PenjualanModel;
use CodeIgniter\RESTful\ResourceController;

class PenjualanController extends ResourceController
{
    protected $penjualanModel;

    public function __construct()
    {
        $this->penjualanModel = new PenjualanModel();
    }

    // Menampilkan data penjualan
    public function index()
    {
        $data = $this->penjualanModel
            ->select('penjualan.*, hasil_panen.nama_komoditas, petani.nama_petani')
            ->join('hasil_panen', 'hasil_panen.id_panen = penjualan.id_panen')
            ->join('petani', 'petani.id_petani = hasil_panen.id_petani')
            ->findAll();

        if (!session()->get('logged_in') || session()->get('role') !== 'admin') {
            foreach ($data as &$record) {
                unset($record['nama_petani']);
            }
            unset($record);
        }

        return $this->respond([
            'status' => 'success',
            'data' => $data
        ]);
    }

    // Menambahkan data penjualan
    public function store()
    {
        $data = $this->request->getJSON(true) ?? $this->request->getPost();

        $rules = [
            'id_panen' => 'required|integer',
            'tanggal_penjualan' => 'required|valid_date[Y-m-d]',
            'jumlah_kg' => 'required|decimal|greater_than[0]',
            'harga_per_kg' => 'required|decimal|greater_than[0]',
            'total_harga' => 'required|decimal|greater_than[0]',
            'status' => 'permit_empty',
            'keterangan' => 'permit_empty'
        ];

        if (!$this->validateData($data, $rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $this->penjualanModel->insert([
            'id_panen' => $data['id_panen'],
            'tanggal_penjualan' => $data['tanggal_penjualan'],
            'jumlah_kg' => $data['jumlah_kg'],
            'harga_per_kg' => $data['harga_per_kg'],
            'total_harga' => $data['total_harga'],
            'status' => $data['status'] ?? 'Menunggu',
            'keterangan' => $data['keterangan'] ?? null
        ]);

        return $this->respondCreated([
            'status' => 'success',
            'message' => 'Data penjualan berhasil ditambahkan.'
        ]);
    }

    // Mengubah data penjualan
    public function update($id = null)
    {
        $penjualan = $this->penjualanModel->find($id);

        if (!$penjualan) {
            return $this->failNotFound('Data penjualan tidak ditemukan.');
        }

        $data = $this->request->getJSON(true) ?? $this->request->getRawInput();

        $rules = [
            'id_panen' => 'required|integer',
            'tanggal_penjualan' => 'required|valid_date[Y-m-d]',
            'jumlah_kg' => 'required|decimal|greater_than[0]',
            'harga_per_kg' => 'required|decimal|greater_than[0]',
            'total_harga' => 'required|decimal|greater_than[0]',
            'status' => 'permit_empty',
            'keterangan' => 'permit_empty'
        ];

        if (!$this->validateData($data, $rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $this->penjualanModel->update($id, [
            'id_panen' => $data['id_panen'],
            'tanggal_penjualan' => $data['tanggal_penjualan'],
            'jumlah_kg' => $data['jumlah_kg'],
            'harga_per_kg' => $data['harga_per_kg'],
            'total_harga' => $data['total_harga'],
            'status' => $data['status'] ?? 'Menunggu',
            'keterangan' => $data['keterangan'] ?? null
        ]);

        return $this->respond([
            'status' => 'success',
            'message' => 'Data penjualan berhasil diperbarui.'
        ]);
    }

    // Menghapus data penjualan
    public function delete($id = null)
    {
        $penjualan = $this->penjualanModel->find($id);

        if (!$penjualan) {
            return $this->failNotFound('Data penjualan tidak ditemukan.');
        }

        $this->penjualanModel->delete($id);

        return $this->respondDeleted([
            'status' => 'success',
            'message' => 'Data penjualan berhasil dihapus.'
        ]);
    }
}
