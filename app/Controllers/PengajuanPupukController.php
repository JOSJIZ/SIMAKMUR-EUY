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

    public function document($id = null)
    {
        if (!session()->get('logged_in') || session()->get('role') !== 'admin') return $this->failForbidden('Akses admin diperlukan.');
        $record = $this->pengajuanModel->find($id);
        if (!$record || empty($record['dokumen_ktp'])) return $this->failNotFound('Dokumen KTP tidak ditemukan.');
        $file = WRITEPATH . 'uploads/' . $record['dokumen_ktp'];
        if (!is_file($file)) return $this->failNotFound('File KTP tidak tersedia.');
        return $this->response->setHeader('Content-Type', mime_content_type($file))->setBody(file_get_contents($file));
    }

    // Menambahkan pengajuan pupuk
    public function store()
    {
        $data = $this->request->getPost();
        $ktp = $this->request->getFile('dokumen_ktp');
        if (empty($data['id_petani']) && session()->get('logged_in')) {
            $userId = session()->get('user_id');
            $petani = (new \App\Models\PetaniModel())->where('id_user', $userId)->first();
            if ($petani) $data['id_petani'] = $petani['id_petani'];
        }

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

        $ktpPath = null;
        if ($ktp && $ktp->isValid() && !$ktp->hasMoved()) {
            if (!in_array($ktp->getMimeType(), ['image/jpeg', 'image/png'], true) || $ktp->getSizeByUnit('mb') > 5) {
                return $this->failValidationErrors(['dokumen_ktp' => 'Foto KTP harus JPG/PNG dan maksimal 5 MB.']);
            }
            $uploadPath = WRITEPATH . 'uploads/ktp';
            if (!is_dir($uploadPath)) mkdir($uploadPath, 0750, true);
            $fileName = $ktp->getRandomName();
            $ktp->move($uploadPath, $fileName);
            $ktpPath = 'ktp/' . $fileName;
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
            'dokumen_ktp' => $ktpPath,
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
