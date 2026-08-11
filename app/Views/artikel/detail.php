<!DOCTYPE html>
<html>

<head>
    <title><?= $artikel['judul']; ?></title>
</head>

<body>
    <h1><?= $artikel['judul']; ?></h1>
    <p><strong>Penulis:</strong> <?= $artikel['penulis']; ?></p>
    <p><strong>Tanggal:</strong> <?= $artikel['tanggal']; ?></p>
    <img src="/uploads/<?= $artikel['gambar']; ?>" alt="<?= $artikel['judul']; ?>" width="300">
    <p><?= $artikel['isi']; ?></p>

</body>

</html>