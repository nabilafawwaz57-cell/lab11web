<div align="center">

# 🌷 Praktikum 10 — PHP OOP & Framework Modular

<img src="https://img.shields.io/badge/PHP-OOP-FF69B4?style=for-the-badge&logo=php&logoColor=white" />
<img src="https://img.shields.io/badge/MySQL-Database-DB7093?style=for-the-badge&logo=mysql&logoColor=white" />
<img src="https://img.shields.io/badge/HTML-Form-FFC0CB?style=for-the-badge&logo=html5&logoColor=white" />

**Pemrograman Web · Praktikum 10**

*Belajar PHP OOP, class library, database, dan framework modular dengan sentuhan pink 🎀*

</div>

---

## 💗 Tentang Praktikum

Repository ini berisi dokumentasi dan hasil pengerjaan Praktikum 10 Pemrograman Web. Materi yang dipraktikkan meliputi konsep Object-Oriented Programming (OOP) pada PHP, pembuatan class dan object, form dinamis, koneksi database, serta struktur framework modular dengan routing.

## 🎀 Materi & Fitur yang Dipraktikkan

- 🚗 Class dan object `Mobil`
- 🎓 Class `Mahasiswa` dengan constructor, method, dan perubahan program studi
- 📝 Form dinamis menggunakan class `Form`
- 📬 Pemrosesan data form (POST)
- 🗄️ Koneksi dan operasi database menggunakan class `Database`
- 👤 Input pengguna ke database
- 🧩 Struktur module dan template
- 🧭 Routing menggunakan front controller
- 🚫 Penanganan halaman tidak ditemukan (404)

> **Catatan:** Modul artikel pada project ini merupakan contoh penerapan module dan routing. CRUD artikel belum terhubung sepenuhnya ke database.

## 🛠️ Tools yang Digunakan

| Tools | Kegunaan |
|---|---|
| PHP | Bahasa pemrograman server-side |
| MySQL | Database |
| XAMPP | Menjalankan layanan MySQL/phpMyAdmin |
| Visual Studio Code | Editor kode |
| Git & GitHub | Version control dan repository |

## 📂 Struktur Project

```text
praktikum-11-php-oop/
├── class/
│   ├── Form.php
│   └── Database.php
├── module/
│   └── artikel/
│       ├── index.php
│       ├── tambah.php
│       └── ubah.php
├── template/
│   ├── header.php
│   ├── sidebar.php
│   └── footer.php
├── screenshots/
│   └── SS01.png – SS32.png
├── config.php
├── mobil.php
├── mahasiswa.php
├── form_input.php
├── terima.php
├── test-database.php
├── tambah-user.php
├── index.php
├── .htaccess
└── README.md
```

## 🚀 Cara Menjalankan

1. Clone atau download repository ini.
2. Buka folder project di Visual Studio Code.
3. Jalankan MySQL dari XAMPP.
4. Buat database `latihan_oop` dan tabel `users` sesuai praktikum.
5. Sesuaikan pengaturan koneksi pada `config.php` jika diperlukan.
6. Jalankan server PHP dari terminal di folder project:

   ```bash
   php -S localhost:8000
   ```

7. Buka browser ke `http://localhost:8000`.

### 🔗 Halaman yang Diuji

| Halaman | URL |
|---|---|
| Class Mobil | `http://localhost:8000/mobil.php` |
| Class Mahasiswa | `http://localhost:8000/mahasiswa.php` |
| Form Dinamis | `http://localhost:8000/form_input.php` |
| Pemrosesan Form | `http://localhost:8000/terima.php` |
| Tes Database | `http://localhost:8000/test-database.php` |
| Input User | `http://localhost:8000/tambah-user.php` |
| Artikel | `http://localhost:8000/index.php/artikel/index` |
| Tambah Artikel | `http://localhost:8000/index.php/artikel/tambah` |
| Ubah Artikel | `http://localhost:8000/index.php/artikel/ubah` |

---

## 📸 Dokumentasi Screenshot

> Simpan screenshot dengan nama yang tercantum di bawah ke folder `screenshots/`. Nama file dibuat berurutan agar dokumentasi mudah dirapikan. Setelah gambar diunggah ke repository, path gambar di bagian ini dapat digunakan.

### 🌸 A. Class & Object

**SS 01 — Class Mobil: kode program**
<!-- ![SS 01 - Class Mobil](screenshots/SS01.png) -->

**SS 02 — Class Mobil: hasil output**
<!-- ![SS 02 - Output Class Mobil](screenshots/SS02.png) -->

**SS 03 — Class Mahasiswa: kode program**
<!-- ![SS 03 - Class Mahasiswa](screenshots/SS03.png) -->

**SS 04 — Class Mahasiswa: hasil output**
<!-- ![SS 04 - Output Class Mahasiswa](screenshots/SS04.png) -->

### 💗 B. Class Form & Form Dinamis

**SS 05 — Struktur folder class dan Form.php**
<!-- ![SS 05 - Form class](screenshots/SS05.png) -->

**SS 06 — Form input: tampilan browser**
<!-- ![SS 06 - Form input](screenshots/SS06.png) -->

**SS 07 — Form dinamis: kode program**
<!-- ![SS 07 - Form dinamis code](screenshots/SS07.png) -->

**SS 08 — Form dinamis: hasil pengisian**
<!-- ![SS 08 - Form dinamis result](screenshots/SS08.png) -->

**SS 09 — Hasil pemrosesan form (POST)**
<!-- ![SS 09 - POST result](screenshots/SS09.png) -->

### 🗄️ C. Database

**SS 10 — File konfigurasi database (`config.php`)**
<!-- ![SS 10 - Database config](screenshots/SS10.png) -->

**SS 11 — Database dan tabel `users` di phpMyAdmin**
<!-- ![SS 11 - Database table](screenshots/SS11.png) -->

**SS 12 — Class Database.php**
<!-- ![SS 12 - Database class](screenshots/SS12.png) -->

**SS 13 — Tes koneksi database**
<!-- ![SS 13 - Database connection test](screenshots/SS13.png) -->

**SS 14 — Form tambah user**
<!-- ![SS 14 - Add user form](screenshots/SS14.png) -->

**SS 15 — Data user berhasil disimpan**
<!-- ![SS 15 - User saved](screenshots/SS15.png) -->

### 🎀 D. Framework Modular

**SS 16 — Struktur folder module dan template**
<!-- ![SS 16 - Modular folder structure](screenshots/SS16.png) -->

**SS 17 — Template `header.php`**
<!-- ![SS 17 - Header template](screenshots/SS17.png) -->

**SS 18 — Template `sidebar.php`**
<!-- ![SS 18 - Sidebar template](screenshots/SS18.png) -->

**SS 19 — Template `footer.php`**
<!-- ![SS 19 - Footer template](screenshots/SS19.png) -->

**SS 20 — Module artikel `index.php`**
<!-- ![SS 20 - Article index module](screenshots/SS20.png) -->

**SS 21 — Module artikel `tambah.php`**
<!-- ![SS 21 - Article add module](screenshots/SS21.png) -->

**SS 22 — Module artikel `ubah.php`**
<!-- ![SS 22 - Article edit module](screenshots/SS22.png) -->

**SS 23 — Router utama `index.php`**
<!-- ![SS 23 - Main router](screenshots/SS23.png) -->

**SS 24 — File `.htaccess`**
<!-- ![SS 24 - htaccess](screenshots/SS24.png) -->

### 🌷 E. Pengujian Routing

**SS 25 — Halaman Data Artikel**
<!-- ![SS 25 - Article page](screenshots/SS25.png) -->

**SS 26 — Halaman Tambah Artikel**
<!-- ![SS 26 - Add article page](screenshots/SS26.png) -->

**SS 27 — Halaman Ubah Artikel**
<!-- ![SS 27 - Edit article page](screenshots/SS27.png) -->

**SS 28 — Halaman 404 (route tidak valid)**
<!-- ![SS 28 - 404 page](screenshots/SS28.png) -->

### 🩷 F. Git & Repository

**SS 29 — Folder project akhir di VS Code**
<!-- ![SS 29 - Project structure](screenshots/SS29.png) -->

**SS 30 — README di repository GitHub**
<!-- ![SS 30 - GitHub README](screenshots/SS30.png) -->

**SS 31 — Git commit berhasil**
<!-- ![SS 31 - Git commit](screenshots/SS31.png) -->

**SS 32 — Repository GitHub**
<!-- ![SS 32 - GitHub repository](screenshots/SS32.png) -->

---

## 🌼 Kendala & Solusi

| Kendala | Solusi |
|---|---|
| File class tidak terbaca | Memastikan path `require_once` benar dan memakai `__DIR__` |
| Koneksi database gagal | Memeriksa konfigurasi `config.php` dan status MySQL |
| Form tidak memproses data | Memeriksa method POST, nama input, dan validasi |
| Routing tidak sesuai | Memeriksa route whitelist dan `PATH_INFO` |
| `.htaccess` tidak berjalan pada server PHP built-in | Pengujian URL menggunakan `index.php/...`; `.htaccess` digunakan pada Apache dengan mod_rewrite |

## ✨ Penutup

Praktikum ini membantu memahami dasar PHP OOP dan penerapannya dalam struktur aplikasi modular, mulai dari class dan object, form, database, template, hingga routing.

<div align="center">

**Thank you for visiting! 💗🌷🎀**

</div>
