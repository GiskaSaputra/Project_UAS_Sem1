<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Hapus Barang</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .success {
            color: white;
            background: linear-gradient(135deg, #1900ff3c 0%, #00ccff30 100%);
            padding: 10px;
            border-radius: 5px;
            font-weight: bold;
            text-align: center;
            width: fit-content;
            margin: 20px auto;
        }

        a {
            display: block;
            text-align: center;
            margin-top: 20px;
            text-decoration: none;
            color: #007BFF;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <div>
        <h2 style="text-align: center;">HAPUS BARANG</h2>

        <form method="POST" action="">
            <label for="id">NO: </label>
            <input type="text" name="id" id="id" required>
            <input class="tombol" type="submit" name="delete" value="HAPUS BARANG">
        </form>

        <?php
        require 'buat-data.php';

        $message = ""; // Variabel untuk menyimpan pesan
        
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete'])) {
            $id = $_POST['id'];

            // Periksa apakah ID ditemukan
            $found = false;

            foreach ($barang as $key => $item) {
                if ($item['ID'] === $id) {
                    unset($barang[$key]); // Hapus data
                    $found = true;
                }
            }

            if ($found) {
                $message = "Data berhasil dihapus!";
                saveBarang($barang); // Simpan perubahan
            } else {
                $message = "Barang tidak ditemukan!";
            }
        }
        ?>

        <?php if ($message): ?>
            <p class="success"><?php echo $message; ?></p>
        <?php endif; ?>

    </div>
    <a href="buat-data.html">Kembali</a>
</body>

</html>