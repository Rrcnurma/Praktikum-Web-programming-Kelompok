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

        <form action="/buku/update/<?= $buku['id'] ?>" method="post">
            <?= csrf_field() ?>

            <label for="judul">Judul Buku</label>
            <input type="text" name="judul" id="judul" value="<?= old('judul', $buku['judul']) ?>">

            <label for="penulis">Penulis</label>
            <input type="text" name="penulis" id="penulis" value="<?= old('penulis', $buku['penulis']) ?>">

            <label for="kategori">Kategori</label>
            <input type="text" name="kategori" id="kategori" value="<?= old('kategori', $buku['kategori']) ?>">

            <label for="stok">Stok</label>
            <input type="number" name="stok" id="stok" value="<?= old('stok', $buku['stok']) ?>">

            <button type="submit" class="btn btn-save">Update</button>
            <a href="/buku" class="btn btn-back">Kembali</a>
        </form>
    </div>
</body>
</html>