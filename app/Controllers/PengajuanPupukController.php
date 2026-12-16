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
        $data = $this->pengajuanModel
            ->select('pengajuan_pupuk.*, petani.nama_petani, produk.nama_produk')
            ->join('petani', 'petani.id_petani = pengajuan_pupuk.id_petani')
            ->join('produk', 'produk.id_produk = pengajuan_pupuk.id_produk')
            ->findAll();

        if (!session()->get('logged_in') || session()->get('role') !== 'admin') {
            foreach ($data as &$record) {
                unset(
                    $record['id_petani'],
                    $record['nama_petani'],
                    $record['dokumen_ktp'],
                    $record['alasan'],
                    $record['catatan_admin']
                );
            }
            unset($record);
        }

        return $this->respond([
            'status' => 'success',
            'data' => $data
        ]);
    }

    // Menambahkan pengajuan pupuk
    public function store()
    {
        $data = $this->request->getJSON(true) ?? $this->request->getPost();

        $rules = [
            'id_petani' => 'required|integer',
            'id_produk' => 'required|integer',
            'luas_lahan' => 'required|decimal|greater_than[0]',
            'komoditas_tanam' => 'required|min_length[2]|max_length[100]',
            'jumlah_diajukan' => 'required|integer|greater_than[0]',
            'alasan' => 'required|min_length[3]',
            'status' => 'permit_empty',
            'catatan_admin' => 'permit_empty',
            'dokumen_ktp' => 'permit_empty',
            'tanggal_pengajuan' => 'required'
        ];

        if (!$this->validateData($data, $rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $this->pengajuanModel->insert([
            'id_petani' => $data['id_petani'],
            'id_produk' => $data['id_produk'],
            'luas_lahan' => $data['luas_lahan'],
            'komoditas_tanam' => $data['komoditas_tanam'],
            'jumlah_diajukan' => $data['jumlah_diajukan'],
            'alasan' => $data['alasan'],
            'status' => $data['status'] ?? 'Menunggu',
            'catatan_admin' => $data['catatan_admin'] ?? null,
            'dokumen_ktp' => $data['dokumen_ktp'] ?? null,
            'tanggal_pengajuan' => $data['tanggal_pengajuan']
        ]);

        return $this->respondCreated([
            'status' => 'success',
            'message' => 'Pengajuan pupuk berhasil ditambahkan.'
        ]);
    }

    // Mengubah data pengajuan pupuk
    public function update($id = null)
    {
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
            'alasan' => 'required|min_length[3]',
            'status' => 'permit_empty',
            'catatan_admin' => 'permit_empty',
            'dokumen_ktp' => 'permit_empty',
            'tanggal_pengajuan' => 'required'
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
            'status' => $data['status'] ?? 'Menunggu',
            'catatan_admin' => $data['catatan_admin'] ?? null,
            'dokumen_ktp' => $data['dokumen_ktp'] ?? null,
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
