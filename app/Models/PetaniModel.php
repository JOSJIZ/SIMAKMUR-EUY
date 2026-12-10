<?php

namespace App\Models;

use CodeIgniter\Model;

class PetaniModel extends Model
{
    protected $table            = 'petani';
    protected $primaryKey       = 'id_petani';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    protected $allowedFields = [
        'id_user',
        'nama_petani',
        'alamat',
        'no_telepon',
        'deskripsi'
    ];
}
