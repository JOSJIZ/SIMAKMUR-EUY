<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\RESTful\ResourceController;

class UserController extends ResourceController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    // Menampilkan data pengguna tanpa password
    public function index()
    {
        $data = $this->userModel
            ->select('id_user, nama, email, role, created_at, updated_at')
            ->findAll();

        return $this->respond([
            'status' => 'success',
            'data' => $data
        ]);
    }

    // Menambahkan akun pengguna
    public function store()
    {
        $data = $this->request->getJSON(true) ?? $this->request->getPost();

        $rules = [
            'nama' => 'required|min_length[2]|max_length[100]',
            'email' => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[8]',
            'role' => 'required|max_length[20]'
        ];

        if (!$this->validateData($data, $rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $this->userModel->insert([
            'nama' => $data['nama'],
            'email' => $data['email'],
            'password' => password_hash($data['password'], PASSWORD_DEFAULT),
            'role' => $data['role']
        ]);

        return $this->respondCreated([
            'status' => 'success',
            'message' => 'Akun pengguna berhasil ditambahkan.'
        ]);
    }

    // Mengubah data pengguna
    public function update($id = null)
    {
        $user = $this->userModel->find($id);

        if (!$user) {
            return $this->failNotFound('Pengguna tidak ditemukan.');
        }

        $data = $this->request->getJSON(true) ?? $this->request->getRawInput();

        $rules = [
            'nama' => 'required|min_length[2]|max_length[100]',
            'email' => "required|valid_email|is_unique[users.email,id_user,{$id}]",
            'role' => 'required|max_length[20]'
        ];

        if (!empty($data['password'])) {
            $rules['password'] = 'min_length[8]';
        }

        if (!$this->validateData($data, $rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $updateData = [
            'nama' => $data['nama'],
            'email' => $data['email'],
            'role' => $data['role']
        ];

        if (!empty($data['password'])) {
            $updateData['password'] = password_hash(
                $data['password'],
                PASSWORD_DEFAULT
            );
        }

        $this->userModel->update($id, $updateData);

        return $this->respond([
            'status' => 'success',
            'message' => 'Data pengguna berhasil diperbarui.'
        ]);
    }

    // Menghapus akun pengguna
    public function delete($id = null)
    {
        $user = $this->userModel->find($id);

        if (!$user) {
            return $this->failNotFound('Pengguna tidak ditemukan.');
        }

        try {
            $this->userModel->delete($id);

            return $this->respondDeleted([
                'status' => 'success',
                'message' => 'Akun pengguna berhasil dihapus.'
            ]);
        } catch (\CodeIgniter\Database\Exceptions\DatabaseException $e) {
            return $this->fail(
                'Akun tidak dapat dihapus karena masih terhubung dengan data lain.'
            );
        }
    }
}
