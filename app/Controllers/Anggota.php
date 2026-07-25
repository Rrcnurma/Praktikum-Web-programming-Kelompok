<?php

namespace App\Controllers;

use App\Models\AnggotaModel;

class Anggota extends BaseController
{
    protected $anggotaModel;

    public function __construct()
    {
        $this->anggotaModel = new AnggotaModel();
    }

    // Menampilkan semua data anggota
    public function index()
    {
        $data = [
            'title'   => 'Data Anggota',
            'anggota' => $this->anggotaModel->orderBy('id', 'DESC')->findAll(),
        ];

        return view('anggota/index', $data);
    }

    // Menampilkan form tambah data
    public function create()
    {
        $data = [
            'title' => 'Tambah Anggota',
        ];

        return view('anggota/create', $data);
    }

    // Menyimpan data baru
    public function store()
    {
        if (!$this->validate([
            'nama'   => 'required|min_length[3]|max_length[100]',
            'nim'    => 'required|min_length[5]|max_length[20]|is_unique[anggota.nim]',
            'kontak' => 'required|max_length[50]',
        ])) {
            return redirect()->to('/anggota/create')->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->anggotaModel->save([
            'nama'   => $this->request->getVar('nama'),
            'nim'    => $this->request->getVar('nim'),
            'kontak' => $this->request->getVar('kontak'),
        ]);

        return redirect()->to('/anggota')->with('success', 'Data anggota berhasil ditambahkan');
    }

    // Menampilkan form edit
    public function edit($id)
    {
        $anggota = $this->anggotaModel->find($id);

        if (!$anggota) {
            return redirect()->to('/anggota')->with('error', 'Data anggota tidak ditemukan');
        }

        $data = [
            'title'   => 'Edit Anggota',
            'anggota' => $anggota,
        ];

        return view('anggota/edit', $data);
    }

    // Mengupdate data
    public function update($id)
    {
        $anggota = $this->anggotaModel->find($id);

        if (!$anggota) {
            return redirect()->to('/anggota')->with('error', 'Data anggota tidak ditemukan');
        }

        if (!$this->validate([
            'nama'   => 'required|min_length[3]|max_length[100]',
            'nim'    => "required|min_length[5]|max_length[20]|is_unique[anggota.nim,id,{$id}]",
            'kontak' => 'required|max_length[50]',
        ])) {
            return redirect()->to('/anggota/edit/' . $id)->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->anggotaModel->update($id, [
            'nama'   => $this->request->getVar('nama'),
            'nim'    => $this->request->getVar('nim'),
            'kontak' => $this->request->getVar('kontak'),
        ]);

        return redirect()->to('/anggota')->with('success', 'Data anggota berhasil diperbarui');
    }

    // Menghapus data
    public function delete($id)
    {
        $anggota = $this->anggotaModel->find($id);

        if (!$anggota) {
            return redirect()->to('/anggota')->with('error', 'Data anggota tidak ditemukan');
        }

        $this->anggotaModel->delete($id);

        return redirect()->to('/anggota')->with('success', 'Data anggota berhasil dihapus');
    }
}
