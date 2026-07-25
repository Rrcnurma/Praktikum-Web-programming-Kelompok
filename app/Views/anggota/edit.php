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
        input { width: 100%; padding: 8px; margin-top: 4px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; }
        .btn { display: inline-block; padding: 8px 16px; border-radius: 4px; text-decoration: none; color: #fff; font-size: 14px; border: none; cursor: pointer; margin-top: 16px; }
        .btn-save { background: #2980b9; }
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

        <form action="/anggota/update/<?= $anggota['id'] ?>" method="post">
            <?= csrf_field() ?>

            <label for="nama">Nama Anggota</label>
            <input type="text" name="nama" id="nama" value="<?= old('nama', $anggota['nama']) ?>">

            <label for="nim">NIM</label>
            <input type="text" name="nim" id="nim" value="<?= old('nim', $anggota['nim']) ?>">

            <label for="kontak">Kontak</label>
            <input type="text" name="kontak" id="kontak" value="<?= old('kontak', $anggota['kontak']) ?>">

            <button type="submit" class="btn btn-save">Update</button>
            <a href="/anggota" class="btn btn-back">Kembali</a>
        </form>
    </div>
</body>
</html>
