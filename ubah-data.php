<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Ubah Barang</title>
    <link rel="stylesheet" href="style.css">
    <style>
        table {
            width: 50%;
            border-collapse: collapse;
            margin: 20px 0;
        }

        table, th, td {
            border: 1px solid #ddd;
            text-align: left;
            padding: 8px;
        }

        th {
            background-color: #f4f4f4;
        }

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
        <h2>UBAH BARANG</h2>

        <?php
        require 'buat-data.php';

        // Variabel untuk menyimpan pesan dan data lama serta baru
        $message = "";
        $dataLama = null;
        $dataBaru = null;

        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update'])) {
            $id = $_POST['id'];

            foreach ($barang as &$item) {
                if ($item['ID'] == $id) {
                    // Simpan data lama sebelum perubahan
                    $dataLama = $item;

                    // Ubah data dengan nilai baru
                    $item['Nama'] = $_POST['nama'];
                    $item['Harga'] = $_POST['harga'];
                    $item['Stok'] = $_POST['stok'];

                    // Simpan data baru
                    $dataBaru = $item;

                    // Set pesan sukses
                    $message = "Data berhasil diubah!";
                    break;
                }
            }
            saveBarang($barang); // Simpan perubahan ke file atau database
        }
        ?>

        <!-- Tampilkan data lama dan baru jika ada -->
        <?php if ($dataLama && $dataBaru): ?>
            <h3>Perubahan Data</h3>
            <table>
                <tr>
                    <th>Keterangan</th>
                    <th>Data Lama</th>
                    <th>Data Baru</th>
                </tr>
                <tr>
                    <td>NO</td>
                    <td><?php echo $dataLama['ID']; ?></td>
                    <td><?php echo $dataBaru['ID']; ?></td>
                </tr>
                <tr>
                    <td>NAMA</td>
                    <td><?php echo $dataLama['Nama']; ?></td>
                    <td><?php echo $dataBaru['Nama']; ?></td>
                </tr>
                <tr>
                    <td>HARGA</td>
                    <td><?php echo $dataLama['Harga']; ?></td>
                    <td><?php echo $dataBaru['Harga']; ?></td>
                </tr>
                <tr>
                    <td>STOK</td>
                    <td><?php echo $dataLama['Stok']; ?></td>
                    <td><?php echo $dataBaru['Stok']; ?></td>
                </tr>
            </table>
        <?php endif; ?>

        <!-- Tampilkan pesan di bawah tabel jika ada -->
        <?php if ($message): ?>
            <p class="success"><?php echo $message; ?></p>
        <?php endif; ?>

        <form method="POST" action="">
            <label>NO:</label>
            <input type="text" name="id" required><br>
            <label>NAMA:</label>
            <input type="text" name="nama" required><br>
            <label>HARGA:</label>
            <input type="number" name="harga" required><br>
            <label>STOK:</label>
            <input type="number" name="stok" required><br>
            <input class="tombol" type="submit" name="update" value="UBAH BARANG">
        </form>

    </div>
    <a href="buat-data.html">Kembali</a>
</body>

</html>
