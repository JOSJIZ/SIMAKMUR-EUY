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

        // Periksa status akun
        if (($user['status_akun'] ?? 'aktif') !== 'aktif') {
            return $this->response->setStatusCode(403)->setJSON([
                'status' => 'error',
                'message' => 'Akun Anda sudah dinonaktifkan.'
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
                'role' => $user['role'],
                'status_akun' => $user['status_akun'] ?? 'aktif'
            ]
        ]);
    }


    // CEK SESI
    
    // CEK SESI
    public function me()
    {
        if (!session()->get('logged_in')) {
            return $this->response->setStatusCode(401)->setJSON([
                'status' => 'error',
                'message' => 'Belum login.'
            ]);
        }

        $user = $this->userModel->find(session()->get('user_id'));

        if (!$user || ($user['status_akun'] ?? 'aktif') !== 'aktif') {
            session()->destroy();

            return $this->response->setStatusCode(401)->setJSON([
                'status' => 'error',
                'message' => 'Sesi berakhir atau akun sudah dinonaktifkan.'
            ]);
        }

        return $this->response->setJSON([
            'status' => 'success',
            'user' => [
                'id_user' => $user['id_user'],
                'nama' => $user['nama'],
                'email' => $user['email'],
                'role' => $user['role'],
                'status_akun' => $user['status_akun']
            ]
        ]);
    }




    // NONAKTIFKAN AKUN PETANI
    public function deactivateAccount()
    {
        if (!session()->get('logged_in')) {
            return $this->response->setStatusCode(401)->setJSON([
                'status' => 'error',
                'message' => 'Silakan login terlebih dahulu.'
            ]);
        }

        if (session()->get('role') !== 'petani') {
            return $this->response->setStatusCode(403)->setJSON([
                'status' => 'error',
                'message' => 'Fitur ini hanya tersedia untuk akun petani.'
            ]);
        }

        $data = $this->request->getJSON(true) ?? $this->request->getPost();
        $password = $data['password'] ?? '';

        if ($password === '') {
            return $this->response->setStatusCode(422)->setJSON([
                'status' => 'error',
                'message' => 'Masukkan kata sandi untuk menonaktifkan akun.'
            ]);
        }

        $userId = session()->get('user_id');
        $user = $this->userModel->find($userId);

        if (!$user || !password_verify($password, $user['password'])) {
            return $this->response->setStatusCode(401)->setJSON([
                'status' => 'error',
                'message' => 'Kata sandi tidak sesuai.'
            ]);
        }

        if (($user['status_akun'] ?? 'aktif') !== 'aktif') {
            return $this->response->setStatusCode(409)->setJSON([
                'status' => 'error',
                'message' => 'Akun sudah dinonaktifkan.'
            ]);
        }

        $updated = $this->userModel->update($userId, [
            'status_akun' => 'nonaktif'
    ]);

    if ($updated === false) {
        return $this->response->setStatusCode(500)->setJSON([
        'status' => 'error',
        'message' => 'Gagal menonaktifkan akun.',
        'errors' => $this->userModel->errors()
        ]);
    }

        session()->destroy();

        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Akun berhasil dinonaktifkan. Seluruh riwayat data tetap tersimpan.'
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
