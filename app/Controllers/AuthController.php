<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\PetaniModel;
use CodeIgniter\Controller;

class AuthController extends Controller
{
    protected $userModel;
    protected $petaniModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->petaniModel = new PetaniModel();
    }

    // REGISTRASI PETANI
    public function register()
    {
        $data = $this->request->getJSON(true) ?? $this->request->getPost();

        $rules = [
            'nama' => 'required|min_length[2]|max_length[100]',
            'email' => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[8]',
            'alamat' => 'required',
            'no_telepon' => 'required|min_length[8]|max_length[20]',
        ];

        if (!$this->validateData($data, $rules)) {
            return $this->response->setStatusCode(422)->setJSON([
                'status' => 'error',
                'message' => 'Data pendaftaran tidak valid.',
                'errors' => $this->validator->getErrors()
            ]);
        }

        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            $userId = $this->userModel->insert([
                'nama' => $data['nama'],
                'email' => strtolower(trim($data['email'])),
                'password' => password_hash($data['password'], PASSWORD_DEFAULT),
                'role' => 'petani'
            ], true);

            if (!$userId) {
                throw new \RuntimeException('Gagal membuat akun pengguna.');
            }

            $petaniId = $this->petaniModel->insert([
                'id_user' => $userId,
                'nama_petani' => $data['nama'],
                'alamat' => $data['alamat'],
                'no_telepon' => $data['no_telepon']
            ]);

            if (!$petaniId || !$db->transStatus()) {
                throw new \RuntimeException('Gagal menyimpan data petani.');
            }

            $db->transCommit();

            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Pendaftaran berhasil. Silakan masuk.'
            ]);

        } catch (\Throwable $e) {
            $db->transRollback();

            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Pendaftaran gagal diproses.'
            ]);
        }
    }

    // LOGIN
    public function login()
    {
        $data = $this->request->getJSON(true) ?? $this->request->getPost();

        $email = strtolower(trim($data['email'] ?? ''));
        $password = $data['password'] ?? '';

        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
            return $this->response->setStatusCode(422)->setJSON([
                'status' => 'error',
                'message' => 'Email atau kata sandi tidak valid.'
            ]);
        }

        $user = $this->userModel->where('email', $email)->first();

        if (!$user || !password_verify($password, $user['password'])) {
            return $this->response->setStatusCode(401)->setJSON([
                'status' => 'error',
                'message' => 'Email atau kata sandi tidak sesuai.'
            ]);
        }

        session()->regenerate(true);

        session()->set([
            'user_id' => $user['id_user'],
            'nama' => $user['nama'],
            'email' => $user['email'],
            'role' => $user['role'],
            'logged_in' => true
        ]);

        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Login berhasil.',
            'user' => [
                'id_user' => $user['id_user'],
                'nama' => $user['nama'],
                'email' => $user['email'],
                'role' => $user['role']
            ]
        ]);
    }

    // CEK SESI
    public function me()
    {
        if (!session()->get('logged_in')) {
            return $this->response->setStatusCode(401)->setJSON([
                'status' => 'error',
                'message' => 'Belum login.'
            ]);
        }

        return $this->response->setJSON([
            'status' => 'success',
            'user' => [
                'id_user' => session()->get('user_id'),
                'nama' => session()->get('nama'),
                'email' => session()->get('email'),
                'role' => session()->get('role')
            ]
        ]);
    }

    // LOGOUT
    public function logout()
    {
        session()->destroy();

        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Logout berhasil.'
        ]);
    }
}
