
<?php
session_start();

if (!isset($_SESSION['loggedin'])) {
    header("Location: login.php");
    exit();
}

// Fungsi untuk memuat data barang dari file
function loadBarang()
{
    if (file_exists('barang.txt')) {
        return json_decode(file_get_contents('barang.txt'), true) ?? [];
    }
    return [];
}

// Memuat data barang
$barang = loadBarang();
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Data Barang</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div>

        <h2>Data Barang</h2>
        <table border="1">
            <tr>
                <th>NO</th>
                <th>Nama</th>
                <th>Harga</th>
                <th>Stok</th>
            </tr>
            <?php
            foreach ($barang as $item) {
                echo "<tr>
            <td>{$item['ID']}</td>
            <td>{$item['Nama']}</td>
                    <td>{$item['Harga']}</td>
                    <td>{$item['Stok']}</td>
                  </tr>";
            }
            ?>
        </table>

        <a href="buat-data.html">Kembali ke Menu Utama</a>
    </div>
</body>
<a href="logout.php">Logout</a>

</html>
