<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\KategoriModel;

class KategoriController extends BaseController
{
    protected $kategoriModel;

    public function __construct()
    {
        $this->kategoriModel = new KategoriModel();
    }

    // READ: Menampilkan semua kategori
    public function index()
    {
        $data = $this->kategoriModel->findAll();

        return $this->response->setJSON([
            'status' => 'success',
            'data'   => $data
        ]);
    }

    // CREATE: Menambahkan kategori
    public function store()
    {
        $data = $this->request->getJSON(true) ?? $this->request->getPost();

        if (!$this->validate([
            'nama_kategori' => 'required|min_length[2]|max_length[100]',
            'deskripsi'     => 'permit_empty'
        ])) {
            return $this->response
                ->setStatusCode(400)
                ->setJSON([
                    'status' => 'error',
                    'message' => $this->validator->getErrors()
                ]);
        }

        $this->kategoriModel->insert([
            'nama_kategori' => $data['nama_kategori'],
            'deskripsi'     => $data['deskripsi'] ?? null
        ]);

        return $this->response->setJSON([
            'status'  => 'success',
            'message' => 'Kategori berhasil ditambahkan.'
        ]);
    }

    // UPDATE: Mengubah kategori
    public function update($id)
    {
        $kategori = $this->kategoriModel->find($id);

        if (!$kategori) {
            return $this->response
                ->setStatusCode(404)
                ->setJSON([
                    'status' => 'error',
                    'message' => 'Kategori tidak ditemukan.'
                ]);
        }

        $data = $this->request->getJSON(true) ?? $this->request->getPost();

        if (!$this->validate([
            'nama_kategori' => 'required|min_length[2]|max_length[100]',
            'deskripsi'     => 'permit_empty'
        ])) {
            return $this->response
                ->setStatusCode(400)
                ->setJSON([
                    'status' => 'error',
                    'message' => $this->validator->getErrors()
                ]);
        }

        $this->kategoriModel->update($id, [
            'nama_kategori' => $data['nama_kategori'],
            'deskripsi'     => $data['deskripsi'] ?? null
        ]);

        return $this->response->setJSON([
            'status'  => 'success',
            'message' => 'Kategori berhasil diperbarui.'
        ]);
    }

    // DELETE: Menghapus kategori
    public function delete($id)
    {
        $kategori = $this->kategoriModel->find($id);

        if (!$kategori) {
            return $this->response
                ->setStatusCode(404)
                ->setJSON([
                    'status' => 'error',
                    'message' => 'Kategori tidak ditemukan.'
                ]);
        }

        try {
            $this->kategoriModel->delete($id);

            return $this->response->setJSON([
                'status'  => 'success',
                'message' => 'Kategori berhasil dihapus.'
            ]);
        } catch (\CodeIgniter\Database\Exceptions\DatabaseException $e) {
            return $this->response
                ->setStatusCode(400)
                ->setJSON([
                    'status'  => 'error',
                    'message' => 'Kategori tidak dapat dihapus karena masih digunakan oleh produk.'
                ]);
        }
    }
}
