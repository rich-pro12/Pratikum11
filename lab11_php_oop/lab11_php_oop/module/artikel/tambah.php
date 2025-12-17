<h3>Form Tambah Data User</h3>

<?php
// Instance objek database dan form
$db = new Database();
$form = new Form("tambah", "Simpan Data"); // Action mengarah ke halaman ini sendiri

// 1. Cek apakah ada pengiriman data (Submit)
if ($_POST) {
    // Persiapan data untuk disimpan ke tabel 'users'
    $data = [
        'nama' => $_POST['nama'],
        'email' => $_POST['email'],
        'pass' => password_hash($_POST['pass'], PASSWORD_DEFAULT), // Password di-hash agar aman
        'jenis_kelamin' => $_POST['jenis_kelamin'],
        'agama' => $_POST['agama'],
        'hobi' => implode(",", $_POST['hobi']), // Array hobi diubah jadi string
        'alamat' => $_POST['alamat'],
    ];

    // Proses insert data menggunakan method insert() dari class Database
    $simpan = $db->insert('users', $data);

    if ($simpan) {
        echo "<div style='background-color: #d4edda; color: #155724; padding: 10px; margin-bottom: 10px;'>Data berhasil disimpan! <a href='index'>Lihat Data</a></div>";
    } else {
        echo "<div style='background-color: #f8d7da; color: #721c24; padding: 10px; margin-bottom: 10px;'>Gagal menyimpan data.</div>";
    }
}

// 2. Konfigurasi Form Input (Sesuai modul)
$form->addField("nama", "Nama Lengkap");
$form->addField("email", "Email");
$form->addField("pass", "Password", "password");

$form->addField("jenis_kelamin", "Jenis Kelamin", "radio", [
    'L' => 'Laki-laki',
    'P' => 'Perempuan'
]);

$form->addField("agama", "Agama", "select", [
    'Islam' => 'Islam',
    'Kristen' => 'Kristen',
    'Katolik' => 'Katolik',
    'Hindu' => 'Hindu',
    'Budha' => 'Budha'
]);

$form->addField("hobi", "Hobi", "checkbox", [
    'Membaca' => 'Membaca',
    'Coding' => 'Coding',
    'Traveling' => 'Traveling'
]);

$form->addField("alamat", "Alamat Lengkap", "textarea");

// 3. Tampilkan Form
$form->displayForm();
?>