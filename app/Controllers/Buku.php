<?php

namespace App\Controllers;

use App\Models\BukuModel;

class Buku extends BaseController
{
    protected $bukuModel;

    public function __construct()
    {
        $this->bukuModel = new BukuModel();
    }

    // Menampilkan semua data buku
    public function index()
    {
        $data = [
            'title' => 'Data Buku',
            'buku'  => $this->bukuModel->orderBy('id', 'DESC')->findAll(),
        ];

        return view('buku/index', $data);
    }

    // Menampilkan form tambah data
    public function create()
    {
        $data = [
            'title' => 'Tambah Buku',
        ];

        return view('buku/create', $data);
    }

    // Menyimpan data baru
    public function store()
    {
        if (!$this->validate([
            'judul'    => 'required|min_length[3]|max_length[150]',
            'penulis'  => 'required|min_length[3]|max_length[100]',
            'kategori' => 'required|max_length[50]',
            'stok'     => 'required|numeric',
        ])) {
            return redirect()->to('/buku/create')->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->bukuModel->save([
            'judul'    => $this->request->getVar('judul'),
            'penulis'  => $this->request->getVar('penulis'),
            'kategori' => $this->request->getVar('kategori'),
            'stok'     => $this->request->getVar('stok'),
        ]);

        return redirect()->to('/buku')->with('success', 'Data buku berhasil ditambahkan');
    }

    // Menampilkan form edit
    public function edit($id)
    {
        $buku = $this->bukuModel->find($id);

        if (!$buku) {
            return redirect()->to('/buku')->with('error', 'Data buku tidak ditemukan');
        }

        $data = [
            'title' => 'Edit Buku',
            'buku'  => $buku,
        ];

        return view('buku/edit', $data);
    }

    // Mengupdate data
    public function update($id)
    {
        $buku = $this->bukuModel->find($id);

        if (!$buku) {
            return redirect()->to('/buku')->with('error', 'Data buku tidak ditemukan');
        }

        if (!$this->validate([
            'judul'    => 'required|min_length[3]|max_length[150]',
            'penulis'  => 'required|min_length[3]|max_length[100]',
            'kategori' => 'required|max_length[50]',
            'stok'     => 'required|numeric',
        ])) {
            return redirect()->to('/buku/edit/' . $id)->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->bukuModel->update($id, [
            'judul'    => $this->request->getVar('judul'),
            'penulis'  => $this->request->getVar('penulis'),
            'kategori' => $this->request->getVar('kategori'),
            'stok'     => $this->request->getVar('stok'),
        ]);

        return redirect()->to('/buku')->with('success', 'Data buku berhasil diperbarui');
    }

    // Menghapus data
    public function delete($id)
    {
        $buku = $this->bukuModel->find($id);

        if (!$buku) {
            return redirect()->to('/buku')->with('error', 'Data buku tidak ditemukan');
        }

        $this->bukuModel->delete($id);

        return redirect()->to('/buku')->with('success', 'Data buku berhasil dihapus');
    }
}