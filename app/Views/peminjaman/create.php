<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; padding: 20px; }
        .container { max-width: 500px; margin: auto; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 0 8px rgba(0,0,0,0.1); }
        h2 { margin-top: 0; }
        label { display: block; margin-top: 12px; font-weight: bold; }
        input, select { width: 100%; padding: 8px; margin-top: 4px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; }
        .btn { display: inline-block; padding: 8px 16px; border-radius: 4px; text-decoration: none; color: #fff; font-size: 14px; border: none; cursor: pointer; margin-top: 16px; }
        .btn-save { background: #27ae60; }
        .btn-back { background: #7f8c8d; margin-left: 6px; }
        .error { color: #c0392b; font-size: 13px; margin-top: 4px; }
    </style>
</head>
<body>
    <div class="container">
        <h2><?= $title ?></h2>

        <?php if (session()->getFlashdata('errors')) : ?>
            <?php foreach (session()->getFlashdata('errors') as $error) : ?>
                <div class="error"><?= esc($error) ?></div>
            <?php endforeach; ?>
        <?php endif; ?>

        <?php if (empty($buku) || empty($anggota)) : ?>
            <div class="error">
                Data buku atau anggota masih kosong. Tambahkan data buku dan anggota terlebih dahulu sebelum membuat peminjaman.
            </div>
        <?php endif; ?>

        <form action="/peminjaman/store" method="post">
            <?= csrf_field() ?>

            <label for="id_buku">Buku</label>
            <select name="id_buku" id="id_buku">
                <option value="">-- Pilih Buku --</option>
                <?php foreach ($buku as $b) : ?>
                    <option value="<?= $b['id'] ?>" <?= old('id_buku') == $b['id'] ? 'selected' : '' ?>>
                        <?= esc($b['judul']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="id_anggota">Anggota</label>
            <select name="id_anggota" id="id_anggota">
                <option value="">-- Pilih Anggota --</option>
                <?php foreach ($anggota as $a) : ?>
                    <option value="<?= $a['id'] ?>" <?= old('id_anggota') == $a['id'] ? 'selected' : '' ?>>
                        <?= esc($a['nama']) ?> (<?= esc($a['nim']) ?>)
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="tanggal_pinjam">Tanggal Pinjam</label>
            <input type="date" name="tanggal_pinjam" id="tanggal_pinjam" value="<?= old('tanggal_pinjam') ?>">

            <label for="tanggal_kembali">Tanggal Kembali (opsional)</label>
            <input type="date" name="tanggal_kembali" id="tanggal_kembali" value="<?= old('tanggal_kembali') ?>">

            <button type="submit" class="btn btn-save">Simpan</button>
            <a href="/peminjaman" class="btn btn-back">Kembali</a>
        </form>
    </div>
</body>
</html>