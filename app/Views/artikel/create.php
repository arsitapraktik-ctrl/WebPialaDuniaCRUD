<!DOCTYPE html>
<html>

<head>
    <title>Tambah Artikel</title>
    <!-- load CKEditor dari CDN -->
    <script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>
</head>

<body>
    <h1>Tambah Artikel</h1>
    <?php if (session()->getFlashdata('errors')): ?>
        <ul>
            <?php foreach (session()->getFlashdata('errors') as $error): ?>
                <li><?= $error ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form action="/admin/artikel/store" method="post" enctype="multipart/form-data">
        Judul: <input type="text" name="judul"><br>
        Penulis: <input type="text" name="penulis"><br>
        Kategori: <input type="text" name="kategori"><br>
        Isi: <textarea name="isi" id="isi"></textarea><br>
        Gambar: <input type="file" name="gambar"><br>
        <button type="submit">Simpan</button>
    </form>

    <script>
        CKEDITOR.replace('isi');
    </script>

</body>

</html>