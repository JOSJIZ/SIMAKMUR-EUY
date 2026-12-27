<?php

namespace App\Controllers;

use App\Libraries\HarvestQuantityValidator;
use App\Models\PenjualanModel;
use CodeIgniter\Database\BaseConnection;
use CodeIgniter\RESTful\ResourceController;

class PenjualanController extends ResourceController
{
    protected $penjualanModel;

    public function __construct()
    {
        $this->penjualanModel = new PenjualanModel();
    }

    // Menampilkan data penjualan
    public function index()
    {
        $data = $this->penjualanModel
            ->select('penjualan.*, hasil_panen.nama_komoditas, petani.nama_petani')
            ->join('hasil_panen', 'hasil_panen.id_panen = penjualan.id_panen')
            ->join('petani', 'petani.id_petani = hasil_panen.id_petani')
            ->findAll();

        if (!session()->get('logged_in') || session()->get('role') !== 'admin') {
            foreach ($data as &$record) {
                unset($record['nama_petani']);
            }
            unset($record);
        }

        return $this->respond([
            'status' => 'success',
            'data' => $data
        ]);
    }

    // Menambahkan data penjualan
    public function store()
    {
        $data = $this->request->getJSON(true) ?? $this->request->getPost();

        $rules = [
            'id_panen' => 'required|integer',
            'tanggal_penjualan' => 'required|valid_date[Y-m-d]',
            'jumlah_kg' => 'required|decimal|greater_than[0]|max_length[20]',
            'harga_per_kg' => 'required|decimal|greater_than[0]',
            'total_harga' => 'required|decimal|greater_than[0]',
            'status' => 'permit_empty',
            'keterangan' => 'permit_empty'
        ];

        if (!$this->validateData($data, $rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $db = db_connect();
        $db->transBegin();

        $exceedsHarvest = $this->exceedsHarvest($db, (int) $data['id_panen'], $data['jumlah_kg']);
        if ($exceedsHarvest === null) {
            $db->transRollback();
            return $this->failNotFound('Data hasil panen tidak ditemukan.');
        }
        if ($exceedsHarvest) {
            $db->transRollback();
            return $this->failValidationErrors([
                'jumlah_kg' => 'Jumlah penjualan melebihi sisa hasil panen.',
            ]);
        }

        $insertedId = $this->penjualanModel->insert([
            'id_panen' => $data['id_panen'],
            'tanggal_penjualan' => $data['tanggal_penjualan'],
            'jumlah_kg' => $data['jumlah_kg'],
            'harga_per_kg' => $data['harga_per_kg'],
            'total_harga' => $data['total_harga'],
            'status' => $data['status'] ?? 'Menunggu',
            'keterangan' => $data['keterangan'] ?? null
        ]);

        if ($insertedId === false || ! $db->transStatus()) {
            $db->transRollback();
            return $this->failServerError('Data penjualan gagal disimpan.');
        }

        $db->transCommit();

        return $this->respondCreated([
            'status' => 'success',
            'message' => 'Data penjualan berhasil ditambahkan.',
            'id_penjualan' => $insertedId
        ]);
    }

    // Mengubah data penjualan
    public function update($id = null)
    {
        $data = $this->request->getJSON(true) ?? $this->request->getRawInput();

        $rules = [
            'id_panen' => 'required|integer',
            'tanggal_penjualan' => 'required|valid_date[Y-m-d]',
            'jumlah_kg' => 'required|decimal|greater_than[0]|max_length[20]',
            'harga_per_kg' => 'required|decimal|greater_than[0]',
            'total_harga' => 'required|decimal|greater_than[0]',
            'status' => 'permit_empty',
            'keterangan' => 'permit_empty'
        ];

        if (!$this->validateData($data, $rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $db = db_connect();
        $db->transBegin();

        $salesTable = $db->protectIdentifiers('penjualan');
        $penjualan = $db->query(
            "SELECT id_penjualan FROM {$salesTable} WHERE id_penjualan = ? FOR UPDATE",
            [$id]
        )->getRowArray();
        if (! $penjualan) {
            $db->transRollback();
            return $this->failNotFound('Data penjualan tidak ditemukan.');
        }

        $exceedsHarvest = $this->exceedsHarvest($db, (int) $data['id_panen'], $data['jumlah_kg'], (int) $id);
        if ($exceedsHarvest === null) {
            $db->transRollback();
            return $this->failNotFound('Data hasil panen tidak ditemukan.');
        }
        if ($exceedsHarvest) {
            $db->transRollback();
            return $this->failValidationErrors([
                'jumlah_kg' => 'Jumlah penjualan melebihi sisa hasil panen.',
            ]);
        }

        $updated = $this->penjualanModel->update($id, [
            'id_panen' => $data['id_panen'],
            'tanggal_penjualan' => $data['tanggal_penjualan'],
            'jumlah_kg' => $data['jumlah_kg'],
            'harga_per_kg' => $data['harga_per_kg'],
            'total_harga' => $data['total_harga'],
            'status' => $data['status'] ?? 'Menunggu',
            'keterangan' => $data['keterangan'] ?? null
        ]);

        if (! $updated || ! $db->transStatus()) {
            $db->transRollback();
            return $this->failServerError('Data penjualan gagal diperbarui.');
        }

        $db->transCommit();

        return $this->respond([
            'status' => 'success',
            'message' => 'Data penjualan berhasil diperbarui.'
        ]);
    }

    // Menghapus data penjualan
    public function delete($id = null)
    {
        $penjualan = $this->penjualanModel->find($id);

        if (!$penjualan) {
            return $this->failNotFound('Data penjualan tidak ditemukan.');
        }

        $this->penjualanModel->delete($id);

        return $this->respondDeleted([
            'status' => 'success',
            'message' => 'Data penjualan berhasil dihapus.'
        ]);
    }

    private function exceedsHarvest(
        BaseConnection $db,
        int $harvestId,
        string|int|float $quantity,
        ?int $excludeSaleId = null
    ): ?bool {
        $harvestTable = $db->protectIdentifiers('hasil_panen');
        $harvest = $db->query(
            "SELECT id_panen, jumlah_kg FROM {$harvestTable} WHERE id_panen = ? FOR UPDATE",
            [$harvestId]
        )->getRowArray();
        if (! $harvest) {
            return null;
        }

        $salesQuery = $db->table('penjualan')
            ->selectSum('jumlah_kg', 'total_sold')
            ->where('id_panen', $harvestId);
        if ($excludeSaleId !== null) {
            $salesQuery->where('id_penjualan !=', $excludeSaleId);
        }
        $sales = $salesQuery->get()->getRowArray();

        return HarvestQuantityValidator::exceedsHarvest(
            $quantity,
            $sales['total_sold'] ?? '0',
            $harvest['jumlah_kg']
        );
    }
}
