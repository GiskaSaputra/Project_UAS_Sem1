<?php
// Fungsi untuk menyimpan data barang ke file
function saveBarang($barang)
{
    file_put_contents('barang.txt', json_encode($barang));
}

// Fungsi untuk memuat data barang dari file
function loadBarang()
{
    if (file_exists('barang.txt')) {
        return json_decode(file_get_contents('barang.txt'), true) ?? [];
    }
    return [];
}

// Fungsi untuk mencari barang berdasarkan nama atau ID
function searchBarang($barang, $search)
{
    return array_filter($barang, function ($item) use ($search) {
        return strpos(strtolower($item['Nama']), strtolower($search)) !== false ||
            strpos(strtolower($item['ID']), strtolower($search)) !== false;
    });
}
?>