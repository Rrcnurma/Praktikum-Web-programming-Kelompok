<?php

namespace App\Models;

use CodeIgniter\Model;

class BukuModel extends Model
{
    protected $table            = 'buku';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    protected $allowedFields    = ['judul', 'penulis', 'kategori', 'stok'];

    protected $useTimestamps    = true;
    protected $dateFormat       = 'datetime';
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';

    // Validasi input
    protected $validationRules = [
        'judul'    => 'required|min_length[3]|max_length[150]',
        'penulis'  => 'required|min_length[3]|max_length[100]',
        'kategori' => 'required|max_length[50]',
        'stok'     => 'required|numeric',
    ];

    protected $validationMessages = [
        'judul' => [
            'required'   => 'Judul buku wajib diisi',
            'min_length' => 'Judul minimal 3 karakter',
        ],
        'penulis' => [
            'required'   => 'Nama penulis wajib diisi',
        ],
        'kategori' => [
            'required'   => 'Kategori wajib diisi',
        ],
        'stok' => [
            'required'   => 'Stok wajib diisi',
            'numeric'    => 'Stok harus berupa angka',
        ],
    ];

    protected $skipValidation = false;
}