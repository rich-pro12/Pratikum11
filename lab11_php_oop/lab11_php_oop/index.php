<?php
// Load konfigurasi dan helper
include "config.php";
include "class/Database.php";
include "class/Form.php";

// Mulai Session
session_start();

// ROUTING LOGIC
// Menangkap request path. Contoh: /artikel/tambah
$path = isset($_SERVER['PATH_INFO']) ? $_SERVER['PATH_INFO'] : '/home/index';

// Memecah path menjadi array
$segments = explode('/', trim($path, '/'));

// Menentukan Module (default: home)
$mod = isset($segments[0]) ? $segments[0] : 'home';
// Menentukan Action/Page (default: index)
$page = isset($segments[1]) ? $segments[1] : 'index';

// Struktur folder module adalah module/nama_modul/nama_file.php
$file = "module/{$mod}/{$page}.php";

// LOAD TEMPLATE & KONTEN
include "template/header.php";

// Cek apakah file modul ada
if (file_exists($file)) {
    include $file;
} else {
    echo '<div class="alert alert-danger">Modul tidak ditemukan: ' . $mod . '/' . $page . '</div>';
}

include "template/footer.php";
?>