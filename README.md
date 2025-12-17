# Pratikum11

# 📚 Laporan Praktikum Pemrograman Web - Praktikum 11: PHP OOP Lanjutan (CRUD Modular)

**Nama Mahasiswa:** [Richie Pranata]
**NIM:** [312410451]
**Mata Kuliah:** Pemrograman Web

## I. Tujuan Praktikum

1.  [cite_start]Memahami konsep dasar Framework Modular[cite: 4].
2.  [cite_start]Memahami konsep dasar Routing[cite: 5].
3.  [cite_start]Membuat Framework sederhana menggunakan PHP OOP[cite: 6].
4.  Mengimplementasikan operasi **CRUD (Create, Read, Update, Delete)** pada arsitektur modular.

---

## II. Langkah-langLangkah Praktikum

### A. Persiapan Struktur Folder

[cite_start]Struktur folder dibuat untuk memisahkan library (`class/`), logika aplikasi (`module/`), dan layout (`template/`)[cite: 11, 19, 23, 30].


| Folder/File | Keterangan |
| :--- | :--- |
| `index.php` | [cite_start]Gerbang Utama dan Logika Routing[cite: 17, 18]. |
| `.htaccess` | [cite_start]Konfigurasi URL Rewrite untuk Routing[cite: 13, 14, 300]. |
| `config.php` | [cite_start]Konfigurasi koneksi Database[cite: 15, 16]. |
| `class/` | [cite_start]Menyimpan *class* inti: `Database.php` dan `Form.php`[cite: 19, 21, 22]. |
| `module/artikel/` | Modul yang menampung file CRUD (`index.php`, `tambah.php`, `edit.php`, `hapus.php`). |
| `template/` | [cite_start]Bagian layout (`header.php`, `footer.php`)[cite: 31]. |

### B. Konfigurasi Dasar dan Class Helper

#### 1. `config.php`

[cite_start]File ini berisi array konfigurasi untuk koneksi MySQL [cite: 213, 215-220].

```php
<?php
$config = [
    'host' => 'localhost',
    'username' => 'root',
    [cite_start]'password' => '', // Sesuaikan password database kamu [cite: 218]
    'db_name' => 'latihan_oop' // Nama database
];
?>

```

#### 2. `class/Database.php`

Class untuk mengelola koneksi dan operasi database (CRUD). Method kunci yang diimplementasikan:

* 
`__construct()`: Membuat koneksi `mysqli`.


* 
`getConfig()`: Mengambil konfigurasi dari `config.php`.


* 
`query($sql)`: Menjalankan query SQL.


* 
`get()`, `insert()`, `update()`: Method untuk operasi CRUD dasar.



#### 3. `class/Form.php`

Class untuk menghasilkan form HTML secara dinamis, mendukung tipe input `text`, `password`, `textarea`, `select`, `radio`, dan `checkbox` .

### C. Implementasi Routing dan Modularity

#### 1. File `.htaccess`

Konfigurasi ini memastikan bahwa semua permintaan URL diarahkan ke `index.php`, yang kemudian akan diproses oleh *router* .

```apache
<IfModule mod_rewrite.c>
RewriteEngine On
RewriteBase /lab11_php_oop/
RewriteCond %{REQUEST_FILENAME} !-d
RewriteCond %{REQUEST_FILENAME} !-f
RewriteRule ^(.*)$ index.php/$1 [L]
</IfModule>

```

#### 2. File `index.php` (Router)

File ini adalah gerbang utama yang:

* Melakukan *include* semua *class* helper .


* Menangkap path URL (`$_SERVER['PATH_INFO']`).


* Memecah path menjadi **Module** (`$mod`) dan **Action/Page** (`$page`).


* Menentukan file yang akan di-*include* (`module/{$mod}/{$page}.php`).


* Memuat template (`header.php` dan `footer.php`) sebelum dan sesudah konten modul.



### D. Implementasi CRUD Modul Artikel

Folder `module/artikel/` menampung semua logika CRUD untuk manajemen artikel.

| File | Operasi | Penjelasan |
| --- | --- | --- |
| **`index.php`** | **Read** | Mengambil semua data dari tabel `artikel` menggunakan `Database::query()` dan menampilkannya dalam tabel. |
| **`tambah.php`** | **Create** | Menampilkan form menggunakan `Form.php`. Logika PHP memanggil `Database::insert()` saat form di-submit.

 |
| **`edit.php`** | **Update** | Memuat data lama menggunakan `Database::get()`. Setelah submit, memanggil `Database::update()` untuk menyimpan perubahan. |
| **`hapus.php`** | **Delete** | Menerima ID dari URL dan memanggil `Database::delete()` untuk menghapus data. |

---

## III. Bukti Implementasi (Screenshot)

### 1. Struktur Folder (Sebelum Implementasi Modul `user`)

### 2. Implementasi Routing

*Screenshot tampilan halaman home, dan halaman artikel/index*

### 3. Implementasi Form Tambah Data (Create)

*Screenshot form input (misalnya: `artikel/tambah`)*

### 4. Implementasi Tampilan Data (Read)

*Screenshot tampilan data artikel dalam tabel*

---

## IV. Kesimpulan

Praktikum 11 berhasil membangun kerangka aplikasi modular berbasis PHP OOP. Dengan memisahkan tugas (koneksi, form, routing, dan logika CRUD) ke dalam *class* dan modul yang berbeda, aplikasi menjadi lebih terstruktur, mudah dikelola, dan siap untuk dikembangkan lebih lanjut (seperti implementasi Autentikasi di praktikum berikutnya).

```

```
