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

// Fungsi untuk mencari barang berdasarkan nama atau ID
function searchBarang($barang, $search)
{
    return array_filter($barang, function ($item) use ($search) {
        // Pencarian barang berdasarkan nama atau ID yang cocok dengan $search
        return strpos(strtolower($item['Nama']), strtolower($search)) !== false ||
            strpos(strtolower($item['ID']), strtolower($search)) !== false;
    });
}

// Menangani pencarian barang
$searchResults = [];
if (isset($_GET['search'])) {
    $search = $_GET['search'];
    $searchResults = searchBarang($barang, $search);
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Pencarian Barang</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div>

        <h2>PENCARIAN BARANG</h2>
        <form method="get">
            NAMA / NO : <input type="text" name="search" required><br>
            <input class="tombol" type="submit" value="CARI BARANG">
        </form><br><br>

        <h3>HASIL PENCARIAN</h3>
        <table border="1">
            <tr>
                <th>NO</th>
                <th>NAMA</th>
                <th>HARGA</th>
                <th>STOK</th>
            </tr>
            <?php
            if (!empty($searchResults)) {
                foreach ($searchResults as $item) {
                    echo "<tr>
                        <td>{$item['ID']}</td>
                        <td>{$item['Nama']}</td>
                        <td>{$item['Harga']}</td>
                        <td>{$item['Stok']}</td>
                        </tr>";
                }
            } else {
                echo "<tr><td colspan='4'>Tidak ada hasil ditemukan.</td></tr>";
            }
            ?>
        </table>

        <a href="buat-data.html">Kembali ke Menu Utama</a>
    </div>
    <a href="logout.php">Logout</a>
</body>

</html>

