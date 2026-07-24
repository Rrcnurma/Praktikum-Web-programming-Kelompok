<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; padding: 20px; }
        .container { max-width: 900px; margin: auto; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 0 8px rgba(0,0,0,0.1); }
        h2 { margin-top: 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background: #2c3e50; color: #fff; }
        tr:nth-child(even) { background: #f9f9f9; }
        .btn { display: inline-block; padding: 6px 12px; border-radius: 4px; text-decoration: none; color: #fff; font-size: 14px; border: none; cursor: pointer; }
        .btn-add { background: #27ae60; margin-bottom: 15px; }
        .btn-edit { background: #2980b9; }
        .btn-delete { background: #c0392b; }
        .alert { padding: 10px; border-radius: 4px; margin-bottom: 15px; }
        .alert-success { background: #d4edda; color: #155724; }
        .alert-error { background: #f8d7da; color: #721c24; }
        .action-group { display: flex; gap: 6px; }
    </style>
</head>
<body>
    <div class="container">
        <h2><?= $title ?></h2>

        <?php if (session()->getFlashdata('success')) : ?>
            <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')) : ?>
            <div class="alert alert-error"><?= session()->getFlashdata('error') ?></div>
        <?php endif; ?>

        <a href="/buku/create" class="btn btn-add">+ Tambah Buku</a>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul</th>
                    <th>Penulis</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($buku)) : ?>
                    <tr>
                        <td colspan="6" style="text-align:center;">Belum ada data buku</td>
                    </tr>
                <?php else : ?>
                    <?php $no = 1; ?>
                    <?php foreach ($buku as $row) : ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= esc($row['judul']) ?></td>
                            <td><?= esc($row['penulis']) ?></td>
                            <td><?= esc($row['kategori']) ?></td>
                            <td><?= esc($row['stok']) ?></td>
                            <td class="action-group">
                                <a href="/buku/edit/<?= $row['id'] ?>" class="btn btn-edit">Edit</a>
                                <form action="/buku/delete/<?= $row['id'] ?>" method="post" onsubmit="return confirm('Yakin hapus data ini?');">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-delete">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>