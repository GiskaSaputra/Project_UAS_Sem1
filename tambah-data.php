<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Tambah Barang</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .success {
            color: white; /* Warna teks putih */
            background: linear-gradient(135deg, #1900ff3c 0%, #00ccff30 100%);
            padding: 10px;
            border-radius: 5px;
            font-weight: bold;
            display: inline-block;
            margin-top: 20px;
        }
    </style>
</head>

<body>
    <div>

        <h2>TAMBAH BARANG</h2>

        <?php
        require 'buat-data.php';

        // Variabel untuk menyimpan pesan
        $message = "";

        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add'])) {
            // Menambah data barang
            $newBarang = [
                "ID" => $_POST['id'],
                "Nama" => $_POST['nama'],
                "Harga" => $_POST['harga'],
                "Stok" => $_POST['stok']
            ];

            // Memuat data barang yang sudah ada
            $barang = loadBarang(); // Fungsi ini harus ada
            $barang[] = $newBarang;
            saveBarang($barang); // Fungsi ini harus ada

            // Set pesan sukses
            $message = "Data barang berhasil ditambahkan!";
        }
        ?>

        <!-- Tampilkan pesan jika ada -->
        <?php if ($message): ?>
            <p class="success"><?php echo $message; ?></p>
        <?php endif; ?>

        <form method="POST" action="">
            <label>NO: </label>
            <input type="text" name="id" required><br>
            <label>NAMA: </label>
            <input type="text" name="nama" required><br>
            <label>HARGA: </label>
            <input type="number" name="harga" required><br>
            <label>STOK: </label>
            <input type="number" name="stok" required><br>

            <input class="tombol" type="submit" name="add" value="TAMBAH BARANG">
        </form>
    </div>
    <a href="buat-data.html">Kembali</a>
</body>

</html>
