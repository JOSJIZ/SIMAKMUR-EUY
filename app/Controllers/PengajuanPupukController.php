<?php

namespace App\Controllers;

use App\Models\PengajuanPupukModel;
use CodeIgniter\RESTful\ResourceController;

class PengajuanPupukController extends ResourceController
{
    protected $pengajuanModel;

    public function __construct()
    {
        $this->pengajuanModel = new PengajuanPupukModel();
    }

    // Menampilkan data pengajuan pupuk
    public function index()
    {
        if (! session()->get('logged_in')) {
            return $this->failUnauthorized('Silakan masuk untuk melihat data pengajuan.');
        }

        $query = $this->pengajuanModel
            ->select('pengajuan_pupuk.*, petani.nama_petani, produk.nama_produk')
            ->join('petani', 'petani.id_petani = pengajuan_pupuk.id_petani')
            ->join('produk', 'produk.id_produk = pengajuan_pupuk.id_produk');

        if (session()->get('role') !== 'admin') {
            if (session()->get('role') !== 'petani') {
                return $this->failForbidden('Akses petani atau admin diperlukan.');
            }

            $petani = (new \App\Models\PetaniModel())
                ->where('id_user', session()->get('user_id'))
                ->first();
            if (! $petani) {
                return $this->failForbidden('Akun ini tidak terhubung dengan data petani.');
            }

            $query->where('pengajuan_pupuk.id_petani', $petani['id_petani']);
        }

        $data = $query->findAll();
        foreach ($data as &$record) {
            unset($record['dokumen_ktp']);
            if (session()->get('role') !== 'admin') {
                unset($record['id_petani'], $record['nama_petani'], $record['alasan']);
            }
        }
        unset($record);

        return $this->respond([
            'status' => 'success',
            'data' => $data
        ]);
    }

    // Menambahkan pengajuan pupuk
    public function store()
    {
        if (! session()->get('logged_in')) {
            return $this->failUnauthorized('Silakan masuk sebagai petani untuk mengajukan bantuan.');
        }
        if (session()->get('role') !== 'petani') {
            return $this->failForbidden('Pengajuan bantuan hanya tersedia untuk akun petani.');
        }

        $ktp = $this->request->getFile('dokumen_ktp');
        if ($ktp && $ktp->getError() !== UPLOAD_ERR_NO_FILE) {
            return $this->failValidationErrors([
                'dokumen_ktp' => 'Foto KTP hanya dipratinjau di browser dan tidak boleh diunggah.',
            ]);
        }

        $petani = (new \App\Models\PetaniModel())
            ->where('id_user', session()->get('user_id'))
            ->first();
        if (! $petani) {
            return $this->failForbidden('Akun ini tidak terhubung dengan data petani.');
        }

        $data = $this->request->getJSON(true) ?? $this->request->getPost();
        $rules = [
            'id_produk' => 'required|integer',
            'luas_lahan' => 'required|decimal|greater_than[0]',
            'komoditas_tanam' => 'required|min_length[2]|max_length[100]',
            'jumlah_diajukan' => 'required|integer|greater_than[0]',
            'alasan' => 'required|min_length[3]|max_length[400]',
            'tanggal_pengajuan' => 'required|valid_date[Y-m-d]'
        ];

        if (!$this->validateData($data, $rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $idPengajuan = $this->pengajuanModel->insert([
            'id_petani' => $petani['id_petani'],
            'id_produk' => $data['id_produk'],
            'luas_lahan' => $data['luas_lahan'],
            'komoditas_tanam' => $data['komoditas_tanam'],
            'jumlah_diajukan' => $data['jumlah_diajukan'],
            'alasan' => $data['alasan'],
            'status' => 'Menunggu',
            'catatan_admin' => null,
            'dokumen_ktp' => null,
            'tanggal_pengajuan' => $data['tanggal_pengajuan']
        ]);

        if ($idPengajuan === false) {
            return $this->failServerError('Pengajuan pupuk gagal disimpan.');
        }

        return $this->respondCreated([
            'status' => 'success',
            'message' => 'Pengajuan pupuk berhasil ditambahkan.',
            'id_pengajuan' => (int) $idPengajuan,
            'id_petani' => (int) $petani['id_petani']
        ]);
    }

    // Mengubah data pengajuan pupuk
    public function update($id = null)
    {
        if (! session()->get('logged_in') || session()->get('role') !== 'admin') {
            return $this->failForbidden('Akses admin diperlukan.');
        }

        $pengajuan = $this->pengajuanModel->find($id);

        if (!$pengajuan) {
            return $this->failNotFound('Data pengajuan tidak ditemukan.');
        }

        $data = $this->request->getJSON(true) ?? $this->request->getRawInput();

        $rules = [
            'id_petani' => 'required|integer',
            'id_produk' => 'required|integer',
            'luas_lahan' => 'required|decimal|greater_than[0]',
            'komoditas_tanam' => 'required|min_length[2]|max_length[100]',
            'jumlah_diajukan' => 'required|integer|greater_than[0]',
            'alasan' => 'required|min_length[3]|max_length[400]',
            'status' => 'required|in_list[Disetujui,Ditolak]',
            'catatan_admin' => 'permit_empty|max_length[300]',
            'tanggal_pengajuan' => 'required|valid_date[Y-m-d]'
        ];

        if (!$this->validateData($data, $rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $this->pengajuanModel->update($id, [
            'id_petani' => $data['id_petani'],
            'id_produk' => $data['id_produk'],
            'luas_lahan' => $data['luas_lahan'],
            'komoditas_tanam' => $data['komoditas_tanam'],
            'jumlah_diajukan' => $data['jumlah_diajukan'],
            'alasan' => $data['alasan'],
            'status' => $data['status'],
            'catatan_admin' => $data['catatan_admin'] ?? null,
            'tanggal_pengajuan' => $data['tanggal_pengajuan']
        ]);

        return $this->respond([
            'status' => 'success',
            'message' => 'Pengajuan pupuk berhasil diperbarui.'
        ]);
    }

    // Menghapus pengajuan pupuk
    public function delete($id = null)
    {
        if (! session()->get('logged_in') || session()->get('role') !== 'admin') {
            return $this->failForbidden('Akses admin diperlukan.');
        }

        $pengajuan = $this->pengajuanModel->find($id);

        if (!$pengajuan) {
            return $this->failNotFound('Data pengajuan tidak ditemukan.');
        }

        $this->pengajuanModel->delete($id);

        return $this->respondDeleted([
            'status' => 'success',
            'message' => 'Pengajuan pupuk berhasil dihapus.'
        ]);
    }
}
