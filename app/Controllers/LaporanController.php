<?php
namespace App\Controllers;
use CodeIgniter\RESTful\ResourceController;
class LaporanController extends ResourceController
{
    public function summary()
    {
        $db = db_connect();
        $sales = (float) ($db->table('penjualan')->selectSum('total_harga')->get()->getRow()->total_harga ?? 0);
        $payments = (float) ($db->table('pembayaran_anggota')->selectSum('nominal')->get()->getRow()->nominal ?? 0);
        $costs = (float) ($db->table('biaya_operasional')->selectSum('nominal')->get()->getRow()->nominal ?? 0);
        return $this->respond(['status'=>'success','data'=>['total_penjualan'=>$sales,'pembayaran_anggota'=>$payments,'biaya_operasional'=>$costs,'shu'=>$sales-$payments-$costs]]);
    }
}
