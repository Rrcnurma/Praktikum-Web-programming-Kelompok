<?php

namespace App\Controllers;

use App\Models\PeminjamanModel;
use App\Models\BukuModel;
use App\Models\AnggotaModel;

class Peminjaman extends BaseController
{
    protected $peminjamanModel;
    protected $bukuModel;
    protected $anggotaModel;

    public function __construct()
    {
        $this->peminjamanModel = new PeminjamanModel();
        $this->bukuModel       = new BukuModel();
        $this->anggotaModel    = new AnggotaModel();
    }

    // Menampilkan semua data peminjaman
    public function index()
    {
        $data = [
            'title'      => 'Data Peminjaman',
            'peminjaman' => $this->peminjamanModel->getPeminjamanLengkap(),
        ];

        return view('peminjaman/index', $data);
    }

    // Menampilkan form tambah data
    public function create()
    {
        $data = [
            'title'   => 'Tambah Peminjaman',
            'buku'    => $this->bukuModel->findAll(),
            'anggota' => $this->anggotaModel->findAll(),
        ];

        return view('peminjaman/create', $data);
    }

    // Menyimpan data baru
    public function store()
    {
        if (!$this->validate([
            'id_buku'        => 'required|numeric',
            'id_anggota'     => 'required|numeric',
            'tanggal_pinjam' => 'required|valid_date',
        ])) {
            return redirect()->to('/peminjaman/create')->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->peminjamanModel->save([
            'id_buku'         => $this->request->getVar('id_buku'),
            'id_anggota'      => $this->request->getVar('id_anggota'),
            'tanggal_pinjam'  => $this->request->getVar('tanggal_pinjam'),
            'tanggal_kembali' => $this->request->getVar('tanggal_kembali') ?: null,
            'status'          => 'dipinjam',
        ]);

        return redirect()->to('/peminjaman')->with('success', 'Data peminjaman berhasil ditambahkan');
    }

    // Menampilkan form edit
    public function edit($id)
    {
        $peminjaman = $this->peminjamanModel->find($id);

        if (!$peminjaman) {
            return redirect()->to('/peminjaman')->with('error', 'Data peminjaman tidak ditemukan');
        }

        $data = [
            'title'      => 'Edit Peminjaman',
            'peminjaman' => $peminjaman,
            'buku'       => $this->bukuModel->findAll(),
            'anggota'    => $this->anggotaModel->findAll(),
        ];

        return view('peminjaman/edit', $data);
    }

    // Mengupdate data
    public function update($id)
    {
        $peminjaman = $this->peminjamanModel->find($id);

        if (!$peminjaman) {
            return redirect()->to('/peminjaman')->with('error', 'Data peminjaman tidak ditemukan');
        }

        if (!$this->validate([
            'id_buku'        => 'required|numeric',
            'id_anggota'     => 'required|numeric',
            'tanggal_pinjam' => 'required|valid_date',
            'status'         => 'required|in_list[dipinjam,dikembalikan]',
        ])) {
            return redirect()->to('/peminjaman/edit/' . $id)->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->peminjamanModel->update($id, [
            'id_buku'         => $this->request->getVar('id_buku'),
            'id_anggota'      => $this->request->getVar('id_anggota'),
            'tanggal_pinjam'  => $this->request->getVar('tanggal_pinjam'),
            'tanggal_kembali' => $this->request->getVar('tanggal_kembali') ?: null,
            'status'          => $this->request->getVar('status'),
        ]);

        return redirect()->to('/peminjaman')->with('success', 'Data peminjaman berhasil diperbarui');
    }

    // Menghapus data
    public function delete($id)
    {
        $peminjaman = $this->peminjamanModel->find($id);

        if (!$peminjaman) {
            return redirect()->to('/peminjaman')->with('error', 'Data peminjaman tidak ditemukan');
        }

        $this->peminjamanModel->delete($id);

        return redirect()->to('/peminjaman')->with('success', 'Data peminjaman berhasil dihapus');
    }
}