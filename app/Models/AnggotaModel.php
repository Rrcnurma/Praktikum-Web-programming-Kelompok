<?php

namespace App\Models;

use CodeIgniter\Model;

class AnggotaModel extends Model
{
    protected $table            = 'anggota';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    protected $allowedFields    = ['nama', 'nim', 'kontak'];

    protected $useTimestamps    = true;
    protected $dateFormat       = 'datetime';
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';

    // Validasi input
    protected $validationRules = [
        'nama'   => 'required|min_length[3]|max_length[100]',
        'nim'    => 'required|min_length[5]|max_length[20]|is_unique[anggota.nim,id,{id}]',
        'kontak' => 'required|max_length[50]',
    ];

    protected $validationMessages = [
        'nama' => [
            'required'   => 'Nama anggota wajib diisi',
            'min_length' => 'Nama minimal 3 karakter',
        ],
        'nim' => [
            'required'   => 'NIM wajib diisi',
            'is_unique'  => 'NIM sudah terdaftar, gunakan NIM lain',
        ],
        'kontak' => [
            'required'   => 'Kontak wajib diisi',
        ],
    ];

    protected $skipValidation = false;
}
