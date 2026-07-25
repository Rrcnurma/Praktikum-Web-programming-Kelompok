# Rencana Tugas Kelompok — Praktikum Web Programming Modul 6 (GitHub)

## Info Umum
- **Mata Kuliah:** Praktikum Web Programming
- **Framework:** CodeIgniter 4
- **Kolaborasi:** GitHub
- **Repo:** https://github.com/Rrcnurma/Praktikum-Web-programming-Kelompok
- **Anggota:** 3 orang

## Tema Project
**Sistem Peminjaman Buku Perpustakaan Sederhana**

Dipilih karena punya alur CRUD yang jelas dan bisa dibagi rata jadi 3 modul independen, masing-masing anggota pegang satu modul penuh (dari database sampai tampilan).

## Pembagian Tugas (Rata per Orang)

| Anggota | Modul | Deskripsi Singkat |
|---|---|---|
| **A (leader)** | CRUD Buku | Data buku: judul, penulis, kategori (field text), stok. Sekaligus setup awal project & repo. |
| **B** | CRUD Anggota | Data anggota: nama, NIM, kontak. |
| **C** | CRUD Peminjaman | Relasi ke Buku & Anggota, tanggal pinjam/kembali, status. Dikerjakan setelah modul Buku & Anggota jadi. |

> Catatan: Kategori buku tidak dibuat tabel terpisah, cukup jadi field text di tabel Buku, biar cuma perlu 3 modul dan pembagiannya benar-benar 1:1:1.

## Alur Kerja Teknis

### 1. Setup Awal (sudah/akan dilakukan leader)
- Install CI4 baru khusus project kelompok (terpisah dari project praktikum individu)
- Setup `.env` dan koneksi database
- Push project awal ke branch `main` di repo GitHub
- Invite semua anggota sebagai collaborator

### 2. Kerja Paralel per Anggota
Setiap anggota kerja di **branch sendiri**, jangan langsung commit ke `main`:
```bash
git clone https://github.com/Rrcnurma/Praktikum-Web-programming-Kelompok.git
git checkout -b feature/nama-modul
```
Contoh nama branch:
- `feature/crud-buku`
- `feature/crud-anggota`
- `feature/crud-peminjaman`

Tiap modul mencakup:
- Migration (buat tabel)
- Model
- Controller
- View (list, tambah, edit, hapus)
- Routes

Commit bertahap dengan pesan jelas:
```bash
git add .
git commit -m "tambah fitur tambah data buku"
git push origin feature/nama-modul
```

### 3. Pull Request & Merge
- Setelah modul selesai, buat Pull Request ke `main` di GitHub
- Anggota lain review sebentar sebelum merge
- Setelah Buku & Anggota di-merge ke `main`, baru modul Peminjaman dikerjakan (butuh relasi ke dua tabel itu)

### 4. Commit Rutin
Usahakan commit bertahap (bukan sekali gede di akhir), karena laporan tugas minta **screenshot grafik contributors** dari menu Insights → Contributors, jadi histori kontribusi tiap orang perlu terlihat jelas.

## Yang Perlu Disiapkan untuk Laporan
1. Screenshot source code tiap modul
2. Screenshot tampilan website (list, tambah, edit, hapus data)
3. Screenshot grafik contributors (repo → Insights → Contributors)

## Timeline Usulan (6 Hari)
| Tahap | Target |
|---|---|
| Setup project + repo + invite anggota | Hari 1 |
| Modul Buku & Anggota (paralel) | Hari 2–3 |
| Review + merge ke main | Hari 3 (malam) |
| Modul Peminjaman | Hari 4–5 |
| Testing gabungan + screenshot + susun laporan | Hari 6 |

> Karena waktunya mepet, Modul Buku & Anggota harus mulai dikerjakan **di hari yang sama** dengan setup (tidak perlu nunggu setup 100% kelar, cukup nunggu migration dasar & struktur folder siap). Modul Peminjaman butuh Buku & Anggota sudah merge duluan, jadi jangan molor dari Hari 3.

## Catatan Tambahan
- Semua anggota wajib punya akun GitHub dan sudah di-invite sebagai collaborator sebelum mulai kerja
- Kalau ada konflik saat merge, koordinasi dulu di grup sebelum force push
- Database lokal disamakan struktur tabelnya (share file migration lewat repo, jangan bikin manual beda-beda)
