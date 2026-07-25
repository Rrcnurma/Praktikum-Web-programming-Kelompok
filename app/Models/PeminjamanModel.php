<?php

namespace App\Models;

use CodeIgniter\Model;

class PeminjamanModel extends Model
{
    protected $table            = 'peminjaman';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    protected $allowedFields    = ['id_buku', 'id_anggota', 'tanggal_pinjam', 'tanggal_kembali', 'status'];

    protected $useTimestamps    = true;
    protected $dateFormat       = 'datetime';
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';

    // Validasi input
    protected $validationRules = [
        'id_buku'        => 'required|numeric',
        'id_anggota'     => 'required|numeric',
        'tanggal_pinjam' => 'required|valid_date',
        'status'         => 'required|in_list[dipinjam,dikembalikan]',
    ];

    protected $validationMessages = [
        'id_buku' => [
            'required' => 'Buku wajib dipilih',
        ],
        'id_anggota' => [
            'required' => 'Anggota wajib dipilih',
        ],
        'tanggal_pinjam' => [
            'required'   => 'Tanggal pinjam wajib diisi',
            'valid_date' => 'Format tanggal tidak valid',
        ],
    ];

    protected $skipValidation = false;

    // Ambil data peminjaman lengkap dengan nama buku & anggota (join)
    public function getPeminjamanLengkap()
    {
        return $this->select('peminjaman.*, buku.judul as judul_buku, anggota.nama as nama_anggota')
            ->join('buku', 'buku.id = peminjaman.id_buku')
            ->join('anggota', 'anggota.id = peminjaman.id_anggota')
            ->orderBy('peminjaman.id', 'DESC')
            ->findAll();
    }

    // Ambil satu data peminjaman lengkap berdasarkan id
    public function getPeminjamanById($id)
    {
        return $this->select('peminjaman.*, buku.judul as judul_buku, anggota.nama as nama_anggota')
            ->join('buku', 'buku.id = peminjaman.id_buku')
            ->join('anggota', 'anggota.id = peminjaman.id_anggota')
            ->where('peminjaman.id', $id)
            ->first();
    }
}