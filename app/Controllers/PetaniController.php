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

    private function hasAdminAccess(): bool
    {
        return session()->get('logged_in') && session()->get('role') === 'admin';
    }

    private function denyNonAdmin()
    {
        return $this->response->setStatusCode(403)->setJSON([
            'status' => 'error',
            'message' => 'Akses hanya tersedia untuk Admin.'
        ]);
    }

    // Menampilkan data petani
    public function index()
    {
        if (!$this->hasAdminAccess()) {
            return $this->denyNonAdmin();
        }

        $data = $this->petaniModel
            ->select('petani.*, users.email')
            ->join('users', 'users.id_user = petani.id_user')
            ->findAll();

        return $this->respond([
            'status' => 'success',
            'data' => $data
        ]);
    }

    public function count()
    {
        return $this->respond(['status' => 'success', 'total' => $this->petaniModel->countAllResults()]);
    }

    // Menambahkan data petani
    public function store()
    {
        if (!$this->hasAdminAccess()) {
            return $this->denyNonAdmin();
        }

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
        if (!$this->hasAdminAccess()) {
            return $this->denyNonAdmin();
        }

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

    
// Menghapus akun dan profil petani
public function delete($id = null)
{
    if (!$this->hasAdminAccess()) {
        return $this->denyNonAdmin();
    }

    $petani = $this->petaniModel->find($id);

    if (!$petani) {
        return $this->failNotFound('Data petani tidak ditemukan.');
    }

    $db = \Config\Database::connect();

    // Periksa riwayat yang masih terhubung dengan petani
    $riwayatPanen = $db->table('hasil_panen')
        ->where('id_petani', $id)
        ->countAllResults();

    $riwayatDistribusi = $db->table('distribusi_saprotan')
        ->where('id_petani', $id)
        ->countAllResults();

    $riwayatPengajuan = $db->table('pengajuan_pupuk')
        ->where('id_petani', $id)
        ->countAllResults();

    if ($riwayatPanen > 0 || $riwayatDistribusi > 0 || $riwayatPengajuan > 0) {
        return $this->response->setStatusCode(409)->setJSON([
            'status' => 'error',
            'message' => 'Anggota tidak dapat dihapus karena masih memiliki riwayat panen, distribusi, atau pengajuan pupuk.'
        ]);
    }

    $userModel = new \App\Models\UserModel();

    $db->transBegin();

    try {
        // Hapus profil petani terlebih dahulu
        if (!$this->petaniModel->delete($id)) {
            throw new \RuntimeException('Gagal menghapus profil petani.');
        }

        // Hapus akun pengguna yang terhubung
        if (!$userModel->delete($petani['id_user'])) {
            throw new \RuntimeException('Gagal menghapus akun pengguna.');
        }

        if (!$db->transStatus()) {
            throw new \RuntimeException('Transaksi penghapusan gagal.');
        }

        $db->transCommit();

        return $this->respondDeleted([
            'status' => 'success',
            'message' => 'Akun dan profil petani berhasil dihapus.'
        ]);

    } catch (\Throwable $e) {
        $db->transRollback();

        return $this->response->setStatusCode(500)->setJSON([
            'status' => 'error',
            'message' => 'Penghapusan gagal. Periksa kembali relasi database.'
        ]);
    }
}


// Menambahkan akun dan profil petani melalui Admin
public function storeByAdmin()
{
    if (!$this->hasAdminAccess()) {
        return $this->denyNonAdmin();
    }

    $data = $this->request->getJSON(true) ?? $this->request->getPost();

    $rules = [
        'nama' => 'required|min_length[2]|max_length[100]',
        'email' => 'required|valid_email|is_unique[users.email]',
        'password' => 'required|min_length[8]',
        'alamat' => 'required',
        'no_telepon' => 'required|min_length[8]|max_length[20]'
    ];

    if (!$this->validateData($data, $rules)) {
        return $this->response->setStatusCode(422)->setJSON([
            'status' => 'error',
            'message' => 'Data anggota tidak valid.',
            'errors' => $this->validator->getErrors()
        ]);
    }

    $db = \Config\Database::connect();
    $userModel = new \App\Models\UserModel();

    $db->transBegin();

    try {
        $userId = $userModel->insert([
            'nama' => trim($data['nama']),
            'email' => strtolower(trim($data['email'])),
            'password' => password_hash($data['password'], PASSWORD_DEFAULT),
            'role' => 'petani'
        ], true);

        if (!$userId) {
            throw new \RuntimeException('Gagal membuat akun.');
        }

        $petaniId = $this->petaniModel->insert([
            'id_user' => $userId,
            'nama_petani' => trim($data['nama']),
            'alamat' => trim($data['alamat']),
            'no_telepon' => trim($data['no_telepon'])
        ]);

        if (!$petaniId || !$db->transStatus()) {
            throw new \RuntimeException('Gagal membuat profil petani.');
        }

        $db->transCommit();

        return $this->response->setStatusCode(201)->setJSON([
            'status' => 'success',
            'message' => 'Akun dan data anggota berhasil ditambahkan.'
        ]);

    } catch (\Throwable $e) {
        $db->transRollback();

        return $this->response->setStatusCode(500)->setJSON([
            'status' => 'error',
            'message' => 'Gagal menambahkan anggota. Periksa kembali data dan database.'
        ]);
    }
}

}
