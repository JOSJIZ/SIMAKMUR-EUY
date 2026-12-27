<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Libraries\HarvestQuantityValidator;
use App\Models\HasilPanenModel;

class HasilPanenController extends BaseController
{
    protected $hasilPanenModel;

    public function __construct()
    {
        $this->hasilPanenModel = new HasilPanenModel();
    }

    // READ: Menampilkan semua hasil panen
    public function index()
    {
        $data = $this->hasilPanenModel
            ->select('hasil_panen.*, petani.nama_petani')
            ->join('petani', 'petani.id_petani = hasil_panen.id_petani')
            ->findAll();

        if (!session()->get('logged_in') || session()->get('role') !== 'admin') {
            foreach ($data as &$record) {
                unset($record['id_petani'], $record['nama_petani']);
            }
            unset($record);
        }

        return $this->response->setJSON([
            'status' => 'success',
            'data'   => $data
        ]);
    }

    // CREATE: Menambahkan hasil panen
    public function store()
    {
        $data = $this->request->getJSON(true) ?? $this->request->getPost();

        $rules = [
            'id_petani'      => 'required|integer',
            'nama_komoditas' => 'required|min_length[2]|max_length[100]',
            'jumlah_kg'      => 'required|decimal|greater_than[0]|max_length[20]',
            'tanggal_panen'  => 'required|valid_date[Y-m-d]'
        ];

        if (!$this->validateData($data, $rules)) {
            return $this->response->setStatusCode(400)->setJSON([
                'status'  => 'error',
                'message' => $this->validator->getErrors()
            ]);
        }

        $this->hasilPanenModel->insert([
            'id_petani'      => $data['id_petani'],
            'nama_komoditas' => $data['nama_komoditas'],
            'jumlah_kg'      => $data['jumlah_kg'],
            'tanggal_panen'  => $data['tanggal_panen'],
            'kualitas'       => $data['kualitas'] ?? null,
            'keterangan'     => $data['keterangan'] ?? null
        ]);

        return $this->response->setJSON([
            'status'  => 'success',
            'message' => 'Data hasil panen berhasil ditambahkan.'
        ]);
    }

    // UPDATE: Mengubah hasil panen
    public function update($id)
    {
        $panen = $this->hasilPanenModel->find($id);

        if (!$panen) {
            return $this->response->setStatusCode(404)->setJSON([
                'status'  => 'error',
                'message' => 'Data hasil panen tidak ditemukan.'
            ]);
        }

        $data = $this->request->getJSON(true) ?? $this->request->getPost();

        $rules = [
            'id_petani'      => 'required|integer',
            'nama_komoditas' => 'required|min_length[2]|max_length[100]',
            'jumlah_kg'      => 'required|decimal|greater_than[0]|max_length[20]',
            'tanggal_panen'  => 'required|valid_date[Y-m-d]'
        ];

        if (!$this->validateData($data, $rules)) {
            return $this->response->setStatusCode(400)->setJSON([
                'status'  => 'error',
                'message' => $this->validator->getErrors()
            ]);
        }

        $db = db_connect();
        $db->transBegin();
        $harvestTable = $db->protectIdentifiers('hasil_panen');
        $lockedHarvest = $db->query(
            "SELECT id_panen FROM {$harvestTable} WHERE id_panen = ? FOR UPDATE",
            [$id]
        )->getRowArray();
        if (! $lockedHarvest) {
            $db->transRollback();
            return $this->response->setStatusCode(404)->setJSON([
                'status'  => 'error',
                'message' => 'Data hasil panen tidak ditemukan.'
            ]);
        }

        $sales = $db->table('penjualan')
            ->selectSum('jumlah_kg', 'total_sold')
            ->where('id_panen', $id)
            ->get()
            ->getRowArray();
        if (HarvestQuantityValidator::exceedsHarvest('0', $sales['total_sold'] ?? '0', $data['jumlah_kg'])) {
            $db->transRollback();
            return $this->response->setStatusCode(400)->setJSON([
                'status'  => 'error',
                'message' => ['jumlah_kg' => 'Jumlah hasil panen tidak boleh kurang dari jumlah yang sudah terjual.']
            ]);
        }

        $updated = $this->hasilPanenModel->update($id, [
            'id_petani'      => $data['id_petani'],
            'nama_komoditas' => $data['nama_komoditas'],
            'jumlah_kg'      => $data['jumlah_kg'],
            'tanggal_panen'  => $data['tanggal_panen'],
            'kualitas'       => $data['kualitas'] ?? null,
            'keterangan'     => $data['keterangan'] ?? null
        ]);
        if (! $updated || ! $db->transStatus()) {
            $db->transRollback();
            return $this->response->setStatusCode(500)->setJSON([
                'status'  => 'error',
                'message' => 'Data hasil panen gagal diperbarui.'
            ]);
        }

        $db->transCommit();

        return $this->response->setJSON([
            'status'  => 'success',
            'message' => 'Data hasil panen berhasil diperbarui.'
        ]);
    }

    // DELETE: Menghapus hasil panen
    public function delete($id)
    {
        $db = db_connect();
        $db->transBegin();
        $harvestTable = $db->protectIdentifiers('hasil_panen');
        $panen = $db->query(
            "SELECT id_panen FROM {$harvestTable} WHERE id_panen = ? FOR UPDATE",
            [$id]
        )->getRowArray();
        if (! $panen) {
            $db->transRollback();
            return $this->response->setStatusCode(404)->setJSON([
                'status'  => 'error',
                'message' => 'Data hasil panen tidak ditemukan.'
            ]);
        }

        $sales = $db->table('penjualan')
            ->selectSum('jumlah_kg', 'total_sold')
            ->where('id_panen', $id)
            ->get()
            ->getRowArray();
        if (HarvestQuantityValidator::exceedsHarvest('0', $sales['total_sold'] ?? '0', '0')) {
            $db->transRollback();
            return $this->response->setStatusCode(409)->setJSON([
                'status'  => 'error',
                'message' => 'Hasil panen tidak dapat dihapus karena sudah memiliki penjualan.'
            ]);
        }

        $deleted = $this->hasilPanenModel->delete($id);
        if (! $deleted || ! $db->transStatus()) {
            $db->transRollback();
            return $this->response->setStatusCode(500)->setJSON([
                'status'  => 'error',
                'message' => 'Data hasil panen gagal dihapus.'
            ]);
        }

        $db->transCommit();

        return $this->response->setJSON([
            'status'  => 'success',
            'message' => 'Data hasil panen berhasil dihapus.'
        ]);
    }
}
