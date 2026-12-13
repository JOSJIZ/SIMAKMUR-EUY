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

        $petani = null;
        if (session()->get('role') === 'petani') {
            $petani = $this->petaniModel->where('id_user', session()->get('user_id'))->first();
        }

        return $this->response->setJSON([
            'status' => 'success',
            'user' => [
                'id_user' => session()->get('user_id'),
                'nama' => session()->get('nama'),
                'email' => session()->get('email'),
                'role' => session()->get('role'),
                'petani' => $petani
            ]
        ]);
    }

    // PROFIL PETANI
    public function profile()
    {
        if (!session()->get('logged_in')) {
            return $this->response->setStatusCode(401)->setJSON([
                'status' => 'error',
                'message' => 'Belum login.'
            ]);
        }

        if (session()->get('role') !== 'petani') {
            return $this->response->setStatusCode(403)->setJSON([
                'status' => 'error',
                'message' => 'Profil petani hanya tersedia untuk akun petani.'
            ]);
        }

        $petani = $this->petaniModel->where('id_user', session()->get('user_id'))->first();
        if (!$petani) {
            return $this->response->setStatusCode(404)->setJSON([
                'status' => 'error',
                'message' => 'Profil petani tidak ditemukan.'
            ]);
        }

        return $this->response->setJSON([
            'status' => 'success',
            'profile' => [
                'nama' => session()->get('nama'),
                'email' => session()->get('email'),
                'nama_petani' => $petani['nama_petani'],
                'alamat' => $petani['alamat'],
                'no_telepon' => $petani['no_telepon'],
                'deskripsi' => $petani['deskripsi'] ?? ''
            ]
        ]);
    }

    public function updateProfile()
    {
        if (!session()->get('logged_in') || session()->get('role') !== 'petani') {
            return $this->response->setStatusCode(403)->setJSON([
                'status' => 'error',
                'message' => 'Hanya akun petani yang dapat mengubah profil ini.'
            ]);
        }

        $userId = (int) session()->get('user_id');
        $petani = $this->petaniModel->where('id_user', $userId)->first();
        if (!$petani) {
            return $this->response->setStatusCode(404)->setJSON([
                'status' => 'error',
                'message' => 'Profil petani tidak ditemukan.'
            ]);
        }

        $data = $this->request->getJSON(true) ?? $this->request->getPost();
        $rules = [
            'nama' => 'required|min_length[2]|max_length[100]',
            'email' => "required|valid_email|is_unique[users.email,id_user,{$userId}]",
            'alamat' => 'required',
            'no_telepon' => 'required|min_length[8]|max_length[20]',
            'deskripsi' => 'permit_empty'
        ];

        if (!$this->validateData($data, $rules)) {
            return $this->response->setStatusCode(422)->setJSON([
                'status' => 'error',
                'message' => 'Data profil tidak valid.',
                'errors' => $this->validator->getErrors()
            ]);
        }

        $db = \Config\Database::connect();
        $db->transBegin();
        try {
            $this->userModel->update($userId, [
                'nama' => trim($data['nama']),
                'email' => strtolower(trim($data['email']))
            ]);
            $this->petaniModel->update($petani['id_petani'], [
                'nama_petani' => trim($data['nama']),
                'alamat' => trim($data['alamat']),
                'no_telepon' => trim($data['no_telepon']),
                'deskripsi' => trim($data['deskripsi'] ?? '')
            ]);

            if (!$db->transStatus()) {
                throw new \RuntimeException('Gagal memperbarui profil.');
            }
            $db->transCommit();

            session()->set([
                'nama' => trim($data['nama']),
                'email' => strtolower(trim($data['email']))
            ]);

            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Profil petani berhasil diperbarui.'
            ]);
        } catch (\Throwable $e) {
            $db->transRollback();
            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Profil gagal diperbarui.'
            ]);
        }
    }

    // HAPUS AKUN YANG SEDANG LOGIN
    public function deleteAccount()
    {
        if (!session()->get('logged_in')) {
            return $this->response->setStatusCode(401)->setJSON([
                'status' => 'error',
                'message' => 'Belum login.'
            ]);
        }

        if (session()->get('role') !== 'petani') {
            return $this->response->setStatusCode(403)->setJSON([
                'status' => 'error',
                'message' => 'Penghapusan akun mandiri hanya tersedia untuk petani.'
            ]);
        }

        $userId = (int) session()->get('user_id');
        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            $petani = $this->petaniModel->where('id_user', $userId)->first();
            if ($petani) {
                $this->petaniModel->delete($petani['id_petani']);
            }
            $this->userModel->delete($userId);

            if (!$db->transStatus()) {
                throw new \RuntimeException('Gagal menghapus akun.');
            }
            $db->transCommit();
            session()->destroy();

            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Akun berhasil dihapus.'
            ]);
        } catch (\Throwable $e) {
            $db->transRollback();
            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Akun tidak dapat dihapus karena masih terhubung dengan data lain.'
            ]);
        }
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
