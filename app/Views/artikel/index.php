<!DOCTYPE html>
<html>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<head>
    <title>Daftar Artikel</title>
</head>

<body>
    <h1>Daftar Artikel</h1>
    <ul>
        <?php foreach ($artikel as $row): ?>
            <li>
                <h2><a href="/artikel/<?= $row['id']; ?>"><?= $row['judul']; ?></a></h2>
                <p><strong>Penulis:</strong> <?= $row['penulis']; ?></p>
                <p><strong>Tanggal:</strong> <?= $row['tanggal']; ?></p>
                <p><?= substr($row['isi'], 0, 100); ?>...</p>
            </li>
        <?php endforeach; ?>
    </ul>

    <!-- pagination -->
    <?= $pager->links('default', 'pagination_fontawesome'); ?>

</body>

</html>