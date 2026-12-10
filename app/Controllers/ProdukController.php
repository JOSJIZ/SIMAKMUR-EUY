<?php

namespace App\Controllers;

use App\Models\ProdukModel;
use CodeIgniter\RESTful\ResourceController;

class ProdukController extends ResourceController
{
    protected $produkModel;

    public function __construct()
    {
        $this->produkModel = new ProdukModel();
    }

    // Menampilkan data produk
    public function index()
    {
        $data = $this->produkModel
            ->select('produk.*, kategori.nama_kategori')
            ->join('kategori', 'kategori.id_kategori = produk.id_kategori')
            ->findAll();

        return $this->respond([
            'status' => 'success',
            'data' => $data
        ]);
    }

    // Menambahkan produk
    public function store()
    {
        $data = $this->request->getJSON(true) ?? $this->request->getPost();

        $rules = [
            'id_kategori' => 'required|integer',
            'nama_produk' => 'required|min_length[2]|max_length[100]',
            'harga' => 'required|decimal|greater_than_equal_to[0]',
            'stok' => 'required|integer|greater_than_equal_to[0]',
            'deskripsi' => 'permit_empty',
            'gambar' => 'permit_empty'
        ];

        if (!$this->validateData($data, $rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $this->produkModel->insert([
            'id_kategori' => $data['id_kategori'],
            'nama_produk' => $data['nama_produk'],
            'harga' => $data['harga'],
            'stok' => $data['stok'],
            'deskripsi' => $data['deskripsi'] ?? null,
            'gambar' => $data['gambar'] ?? null
        ]);

        return $this->respondCreated([
            'status' => 'success',
            'message' => 'Produk berhasil ditambahkan.'
        ]);
    }

    // Mengubah data produk
    public function update($id = null)
    {
        $produk = $this->produkModel->find($id);

        if (!$produk) {
            return $this->failNotFound('Produk tidak ditemukan.');
        }

        $data = $this->request->getJSON(true) ?? $this->request->getRawInput();

        $rules = [
            'id_kategori' => 'required|integer',
            'nama_produk' => 'required|min_length[2]|max_length[100]',
            'harga' => 'required|decimal|greater_than_equal_to[0]',
            'stok' => 'required|integer|greater_than_equal_to[0]',
            'deskripsi' => 'permit_empty',
            'gambar' => 'permit_empty'
        ];

        if (!$this->validateData($data, $rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $this->produkModel->update($id, [
            'id_kategori' => $data['id_kategori'],
            'nama_produk' => $data['nama_produk'],
            'harga' => $data['harga'],
            'stok' => $data['stok'],
            'deskripsi' => $data['deskripsi'] ?? null,
            'gambar' => $data['gambar'] ?? null
        ]);

        return $this->respond([
            'status' => 'success',
            'message' => 'Produk berhasil diperbarui.'
        ]);
    }

    // Menghapus produk
    public function delete($id = null)
    {
        $produk = $this->produkModel->find($id);

        if (!$produk) {
            return $this->failNotFound('Produk tidak ditemukan.');
        }

        $this->produkModel->delete($id);

        return $this->respondDeleted([
            'status' => 'success',
            'message' => 'Produk berhasil dihapus.'
        ]);
    }
}
