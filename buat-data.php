<?php
session_start();

if (!isset($_SESSION['loggedin'])) {
    header("Location: login.php");
    exit();
}

require 'function.php';

// Memuat data barang
$barang = loadBarang();
?>