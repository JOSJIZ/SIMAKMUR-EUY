<?php

namespace App\Controllers;

use App\Models\DistribusiSaprotanModel;
use CodeIgniter\RESTful\ResourceController;

class DistribusiSaprotanController extends ResourceController
{
    protected $distribusiModel;

    public function __construct()
    {
        $this->distribusiModel = new DistribusiSaprotanModel();
    }

    // Menampilkan data distribusi saprotan
    public function index()
    {
        $data = $this->distribusiModel
            ->select('distribusi_saprotan.*, petani.nama_petani, produk.nama_produk')
            ->join('petani', 'petani.id_petani = distribusi_saprotan.id_petani')
            ->join('produk', 'produk.id_produk = distribusi_saprotan.id_produk')
            ->findAll();

        if (!session()->get('logged_in') || session()->get('role') !== 'admin') {
            foreach ($data as &$record) {
                unset($record['id_petani'], $record['nama_petani']);
            }
            unset($record);
        }

        return $this->respond([
            'status' => 'success',
            'data' => $data
        ]);
    }

    // Menambahkan data distribusi
    public function store()
    {
        $data = $this->request->getJSON(true) ?? $this->request->getPost();

        $rules = [
            'id_petani' => 'required|integer',
            'id_produk' => 'required|integer',
            'jumlah' => 'required|integer|greater_than[0]',
            'tanggal_distribusi' => 'required|valid_date[Y-m-d]',
            'status' => 'permit_empty',
            'keterangan' => 'permit_empty'
        ];

        if (!$this->validateData($data, $rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $this->distribusiModel->insert([
            'id_petani' => $data['id_petani'],
            'id_produk' => $data['id_produk'],
            'jumlah' => $data['jumlah'],
            'tanggal_distribusi' => $data['tanggal_distribusi'],
            'status' => $data['status'] ?? 'Diproses',
            'keterangan' => $data['keterangan'] ?? null
        ]);

        return $this->respondCreated([
            'status' => 'success',
            'message' => 'Data distribusi berhasil ditambahkan.'
        ]);
    }

    // Mengubah data distribusi
    public function update($id = null)
    {
        $distribusi = $this->distribusiModel->find($id);

        if (!$distribusi) {
            return $this->failNotFound('Data distribusi tidak ditemukan.');
        }

        $data = $this->request->getJSON(true) ?? $this->request->getRawInput();

        $rules = [
            'id_petani' => 'required|integer',
            'id_produk' => 'required|integer',
            'jumlah' => 'required|integer|greater_than[0]',
            'tanggal_distribusi' => 'required|valid_date[Y-m-d]',
            'status' => 'permit_empty',
            'keterangan' => 'permit_empty'
        ];

        if (!$this->validateData($data, $rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $this->distribusiModel->update($id, [
            'id_petani' => $data['id_petani'],
            'id_produk' => $data['id_produk'],
            'jumlah' => $data['jumlah'],
            'tanggal_distribusi' => $data['tanggal_distribusi'],
            'status' => $data['status'] ?? 'Diproses',
            'keterangan' => $data['keterangan'] ?? null
        ]);

        return $this->respond([
            'status' => 'success',
            'message' => 'Data distribusi berhasil diperbarui.'
        ]);
    }

    // Menghapus data distribusi
    public function delete($id = null)
    {
        $distribusi = $this->distribusiModel->find($id);

        if (!$distribusi) {
            return $this->failNotFound('Data distribusi tidak ditemukan.');
        }

        $this->distribusiModel->delete($id);

        return $this->respondDeleted([
            'status' => 'success',
            'message' => 'Data distribusi berhasil dihapus.'
        ]);
    }
}
