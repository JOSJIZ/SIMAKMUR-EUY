<?php

namespace App\Controllers;

use App\Models\PetaniModel;
use CodeIgniter\RESTful\ResourceController;

class PetaniController extends ResourceController
{
    protected $petaniModel;

    public function __construct()
    {
        $this->petaniModel = new PetaniModel();
    }

    // Menampilkan data petani
    public function index()
    {
        $data = $this->petaniModel
            ->select('petani.*, users.email')
            ->join('users', 'users.id_user = petani.id_user')
            ->findAll();

        return $this->respond([
            'status' => 'success',
            'data' => $data
        ]);
    }

    // Menambahkan data petani
    public function store()
    {
        $data = $this->request->getJSON(true) ?? $this->request->getPost();

        $rules = [
            'id_user' => 'required|integer',
            'nama_petani' => 'required|min_length[2]|max_length[100]',
            'alamat' => 'required',
            'no_telepon' => 'required|min_length[8]|max_length[20]',
            'deskripsi' => 'permit_empty'
        ];

        if (!$this->validateData($data, $rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $this->petaniModel->insert([
            'id_user' => $data['id_user'],
            'nama_petani' => $data['nama_petani'],
            'alamat' => $data['alamat'],
            'no_telepon' => $data['no_telepon'],
            'deskripsi' => $data['deskripsi'] ?? null
        ]);

        return $this->respondCreated([
            'status' => 'success',
            'message' => 'Data petani berhasil ditambahkan.'
        ]);
    }

    // Mengubah data petani
    public function update($id = null)
    {
        $petani = $this->petaniModel->find($id);

        if (!$petani) {
            return $this->failNotFound('Data petani tidak ditemukan.');
        }

        $data = $this->request->getJSON(true) ?? $this->request->getRawInput();

        $rules = [
            'id_user' => 'required|integer',
            'nama_petani' => 'required|min_length[2]|max_length[100]',
            'alamat' => 'required',
            'no_telepon' => 'required|min_length[8]|max_length[20]',
            'deskripsi' => 'permit_empty'
        ];

        if (!$this->validateData($data, $rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $this->petaniModel->update($id, [
            'id_user' => $data['id_user'],
            'nama_petani' => $data['nama_petani'],
            'alamat' => $data['alamat'],
            'no_telepon' => $data['no_telepon'],
            'deskripsi' => $data['deskripsi'] ?? null
        ]);

        return $this->respond([
            'status' => 'success',
            'message' => 'Data petani berhasil diperbarui.'
        ]);
    }

    // Menghapus data petani
    public function delete($id = null)
    {
        $petani = $this->petaniModel->find($id);

        if (!$petani) {
            return $this->failNotFound('Data petani tidak ditemukan.');
        }

        try {
            $this->petaniModel->delete($id);

            return $this->respondDeleted([
                'status' => 'success',
                'message' => 'Data petani berhasil dihapus.'
            ]);
        } catch (\CodeIgniter\Database\Exceptions\DatabaseException $e) {
            return $this->fail(
                'Data petani tidak dapat dihapus karena masih digunakan oleh data lain.'
            );
        }
    }
}
