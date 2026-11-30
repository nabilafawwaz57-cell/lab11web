
<div align="center">

# 🌷 PRAKTIKUM 10
# PHP OOP & FRAMEWORK MODULAR

<img src="https://img.shields.io/badge/PHP-Object_Oriented-ff69b4?style=for-the-badge&logo=php&logoColor=white">
<img src="https://img.shields.io/badge/MySQL-Database-DB7093?style=for-the-badge&logo=mysql&logoColor=white">
<img src="https://img.shields.io/badge/HTML-Form-ffc0cb?style=for-the-badge&logo=html5&logoColor=white">
<img src="https://img.shields.io/badge/Documentation-Pink-ffb6c1?style=for-the-badge">

### 💕 Pemrograman Web · Praktikum 10

**PHP Object-Oriented Programming (OOP) dan Framework Modular**

*Class · Object · Form · Database · Routing*

🌸 *Made with love and pink vibes* 🌸

</div>

---

## 🎀 Deskripsi Praktikum

Praktikum 10 membahas penerapan konsep Object-Oriented Programming (OOP) menggunakan PHP serta pembuatan framework modular sederhana.

Pada praktikum ini dipelajari pembuatan class dan object, penggunaan constructor, property dan method, pengaturan visibility, pembuatan form dinamis, pengolahan data menggunakan method POST, koneksi PHP dengan database MySQL, serta penerapan struktur aplikasi modular yang terdiri dari class, module, dan template.

Praktikum ini bertujuan agar aplikasi PHP dapat dibuat dengan struktur yang lebih terorganisir, kode dapat digunakan kembali, dan setiap bagian aplikasi mempunyai fungsi serta tanggung jawab masing-masing.

---

## 🌷 Tujuan Praktikum

- Memahami konsep dasar Object-Oriented Programming (OOP) pada PHP.
- Memahami class dan object.
- Menggunakan property, method, dan constructor.
- Memahami visibility `public`, `private`, dan `protected`.
- Membuat form dinamis menggunakan class.
- Mengolah data form menggunakan method POST.
- Menghubungkan PHP dengan database MySQL.
- Membuat struktur aplikasi modular.
- Memahami penggunaan template dan routing.
- Mengimplementasikan front controller dan whitelist routing.

---

## 💗 Materi yang Dipelajari

| No. | Materi | Penjelasan |
|---|---|---|
| 1 | Class | Cetak biru untuk membentuk object. |
| 2 | Object | Instance yang dibuat berdasarkan class. |
| 3 | Constructor | Method yang dijalankan ketika object dibuat. |
| 4 | Property | Variabel yang menjadi bagian dari class. |
| 5 | Method | Fungsi yang dimiliki class. |
| 6 | Visibility | Pengaturan akses `public`, `private`, dan `protected`. |
| 7 | Form Dinamis | Pembuatan form HTML melalui class PHP. |
| 8 | POST | Mengirim data form untuk diproses oleh PHP. |
| 9 | Database | Menghubungkan aplikasi dengan database MySQL. |
| 10 | Modular Framework | Pemisahan aplikasi menjadi class, module, dan template. |
| 11 | Routing | Mengarahkan request URL ke halaman yang sesuai. |
| 12 | Whitelist | Membatasi route yang diperbolehkan diakses. |

---

## 🩷 Teknologi yang Digunakan

| Teknologi | Fungsi |
|---|---|
| PHP | Bahasa pemrograman server-side. |
| MySQL | Menyimpan dan mengelola data. |
| HTML | Membuat struktur halaman web. |
| XAMPP | Menjalankan MySQL dan phpMyAdmin. |
| Visual Studio Code | Editor untuk menulis kode program. |
| Git | Mengelola versi dan perubahan project. |
| GitHub | Menyimpan repository project secara online. |

---

## 📂 Struktur Project

```text
praktikum-11-php-oop/
│
├── class/
│   ├── Form.php
│   └── Database.php
│
├── module/
│   └── artikel/
│       ├── index.php
│       ├── tambah.php
│       └── ubah.php
│
├── template/
│   ├── header.php
│   ├── sidebar.php
│   └── footer.php
│
├── screenshots/
│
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

### Penjelasan Struktur File

| File/Folder | Fungsi |
|---|---|
| `class/` | Menyimpan class yang dapat digunakan kembali. |
| `Form.php` | Membuat form HTML secara dinamis menggunakan class. |
| `Database.php` | Mengelola koneksi dan operasi database. |
| `module/` | Menyimpan module atau fitur aplikasi. |
| `module/artikel/` | Berisi halaman artikel index, tambah, dan ubah. |
| `template/` | Menyimpan bagian tampilan yang digunakan bersama. |
| `header.php` | Menampilkan bagian atas halaman. |
| `sidebar.php` | Menampilkan navigasi halaman. |
| `footer.php` | Menampilkan bagian bawah halaman. |
| `config.php` | Menyimpan konfigurasi database. |
| `mobil.php` | Contoh class dan object Mobil. |
| `mahasiswa.php` | Contoh class Mahasiswa. |
| `form_input.php` | Menampilkan form dinamis. |
| `terima.php` | Memproses data yang dikirim melalui form. |
| `test-database.php` | Menguji koneksi database. |
| `tambah-user.php` | Mengintegrasikan form input dengan database. |
| `index.php` | Front controller yang mengatur routing. |
| `.htaccess` | Konfigurasi URL rewriting pada Apache. |

---

## 🚀 Cara Menjalankan Project

### 1. Persiapan

Pastikan PHP sudah terinstall dan MySQL berjalan melalui XAMPP.

### 2. Buka Project

Buka folder project `praktikum-11-php-oop` melalui Visual Studio Code.

### 3. Jalankan Server PHP

Buka terminal pada folder project, kemudian jalankan:

```bash
php -S localhost:8000
```

### 4. Buka Browser

Akses alamat:

```text
http://localhost:8000
```

### 5. Persiapkan Database

Buka phpMyAdmin dan pastikan database `latihan_oop` beserta tabel `users` telah dibuat sesuai praktikum.

---

## 🗄️ Database

**Nama Database:** `latihan_oop`

**Nama Tabel:** `users`

| Kolom | Tipe Data | Keterangan |
|---|---|---|
| `id` | INT | Primary key dan auto increment |
| `nama` | VARCHAR(100) | Menyimpan nama pengguna |
| `email` | VARCHAR(120) | Menyimpan email pengguna |

Database digunakan untuk menyimpan data user yang dimasukkan melalui form PHP.

---

## 🔗 Daftar Halaman Pengujian

| Halaman | URL |
|---|---|
| Class Mobil | `http://localhost:8000/mobil.php` |
| Class Mahasiswa | `http://localhost:8000/mahasiswa.php` |
| Form Input | `http://localhost:8000/form_input.php` |
| Pemrosesan Form | `http://localhost:8000/terima.php` |
| Tes Database | `http://localhost:8000/test-database.php` |
| Tambah User | `http://localhost:8000/tambah-user.php` |
| Data Artikel | `http://localhost:8000/index.php/artikel/index` |
| Tambah Artikel | `http://localhost:8000/index.php/artikel/tambah` |
| Ubah Artikel | `http://localhost:8000/index.php/artikel/ubah` |
| Route Tidak Valid | `http://localhost:8000/index.php/halaman-salah` |

---

# 📸 DOKUMENTASI PRAKTIKUM

## 🌸 A. Class & Object Mobil

### 01 — Class Mobil (Kode Program)

**Nama file:** `01-class-mobil-code.png`

![Class Mobil Code](screenshots/01-class-mobil-code.png)

**Penjelasan:**  
Screenshot ini menampilkan kode class Mobil yang berisi property dan method. Class berfungsi sebagai cetak biru untuk membuat object Mobil.

### 02 — Class Mobil (Output)

**Nama file:** `02-class-mobil-output.png`

![Class Mobil Output](screenshots/02-class-mobil-output.png)

**Penjelasan:**  
Screenshot ini menunjukkan hasil program class Mobil setelah dijalankan. Output membuktikan bahwa object dapat dibuat dari class dan method dapat digunakan untuk menampilkan informasi object.

---

## 🎓 B. Class Mahasiswa

### 03 — Class Mahasiswa (Kode Program)

**Nama file:** `03-class-mahasiswa-code.png`

![Class Mahasiswa Code](screenshots/03-class-mahasiswa-code.png)

**Penjelasan:**  
Screenshot ini menampilkan class Mahasiswa yang memiliki property NIM, nama, dan program studi. Class menggunakan constructor untuk menginisialisasi data serta method untuk menampilkan dan mengubah program studi.

### 04 — Class Mahasiswa (Output)

**Nama file:** `04-class-mahasiswa-output.png`

![Class Mahasiswa Output](screenshots/04-class-mahasiswa-output.png)

**Penjelasan:**  
Screenshot ini menunjukkan hasil penggunaan beberapa object Mahasiswa. Setiap object memiliki data masing-masing dan perubahan program studi dilakukan melalui method yang tersedia.

---

## 💗 C. Class Form & Form Dinamis

### 05 — Class Form (Kode Program)

**Nama file:** `05-form-class-code.png`

![Form Class Code](screenshots/05-form-class-code.png)

**Penjelasan:**  
Screenshot ini menampilkan class Form yang digunakan untuk membuat elemen form HTML melalui PHP. Class membantu mengurangi penulisan kode form yang berulang.

### 06 — Tampilan Form pada Browser

**Nama file:** `06-form-browser.png`

![Form Browser](screenshots/06-form-browser.png)

**Penjelasan:**  
Screenshot ini menunjukkan tampilan form yang dibuat menggunakan class Form. Form berisi beberapa jenis input yang dapat digunakan pengguna untuk memasukkan data.

### 07 — Form Dinamis (Kode Program)

**Nama file:** `07-form-dinamis-code.png`

![Form Dinamis Code](screenshots/07-form-dinamis-code.png)

**Penjelasan:**  
Screenshot ini menampilkan kode pengembangan form dinamis, termasuk penambahan jenis field, pengaturan required, dan nilai default pada input.

### 08 — Pengisian Form Dinamis

**Nama file:** `08-form-dinamis-input.png`

![Form Dinamis Input](screenshots/08-form-dinamis-input.png)

**Penjelasan:**  
Screenshot ini menunjukkan form dinamis pada browser yang telah diisi dengan data. Data siap dikirim untuk diproses oleh PHP.

### 09 — Hasil Pemrosesan Form (POST)

**Nama file:** `09-form-post-result.png`

![Form POST Result](screenshots/09-form-post-result.png)

**Penjelasan:**  
Screenshot ini menunjukkan data yang diterima setelah form dikirim menggunakan method POST. PHP memproses data input dan menampilkan hasilnya pada halaman penerima.

---

## 🗄️ D. Database MySQL

### 10 — Konfigurasi Database

**Nama file:** `10-database-config.png`

![Database Config](screenshots/10-database-config.png)

**Penjelasan:**  
Screenshot ini menunjukkan file config.php yang berisi pengaturan koneksi database, seperti host, username, password, dan nama database. Konfigurasi dipisahkan agar lebih mudah dikelola.

### 11 — Database dan Tabel Users

**Nama file:** `11-database-users-table.png`

![Database Users Table](screenshots/11-database-users-table.png)

**Penjelasan:**  
Screenshot ini menunjukkan database latihan_oop dan tabel users yang dibuat melalui phpMyAdmin. Tabel digunakan untuk menyimpan data pengguna berupa nama dan email.

### 12 — Class Database (Kode Program)

**Nama file:** `12-database-class-code.png`

![Database Class Code](screenshots/12-database-class-code.png)

**Penjelasan:**  
Screenshot ini menunjukkan class Database yang menangani koneksi ke MySQL serta operasi data. Class menyediakan method untuk menjalankan query, membaca data, menambahkan data, dan menghapus data.

### 13 — Tes Koneksi Database

**Nama file:** `13-database-connection-test.png`

![Database Connection Test](screenshots/13-database-connection-test.png)

**Penjelasan:**  
Screenshot ini menunjukkan hasil pengujian koneksi database melalui file test-database.php. Pesan keberhasilan menunjukkan bahwa PHP berhasil terhubung dengan MySQL.

### 14 — Form Tambah User

**Nama file:** `14-add-user-form.png`

![Add User Form](screenshots/14-add-user-form.png)

**Penjelasan:**  
Screenshot ini menunjukkan form untuk memasukkan nama dan email pengguna. Data yang dimasukkan akan diproses dan disimpan ke database.

### 15 — Data User Berhasil Disimpan

**Nama file:** `15-user-insert-success.png`

![User Insert Success](screenshots/15-user-insert-success.png)

**Penjelasan:**  
Screenshot ini menunjukkan hasil pengiriman form pengguna. Data yang valid diproses melalui class Database dan disimpan ke tabel users.

---

## 🎀 E. Framework Modular

### 16 — Struktur Folder Modular

**Nama file:** `16-modular-folder-structure.png`

![Modular Folder Structure](screenshots/16-modular-folder-structure.png)

**Penjelasan:**  
Screenshot ini menunjukkan struktur folder aplikasi yang terdiri dari class, module, dan template. Pemisahan folder membantu membuat kode lebih terorganisir.

### 17 — Template Header

**Nama file:** `17-template-header-code.png`

![Header Template](screenshots/17-template-header-code.png)

**Penjelasan:**  
Screenshot ini menunjukkan file header.php yang digunakan sebagai bagian atas halaman. Header dapat dipanggil oleh beberapa halaman sehingga tidak perlu dibuat berulang kali.

### 18 — Template Sidebar

**Nama file:** `18-template-sidebar-code.png`

![Sidebar Template](screenshots/18-template-sidebar-code.png)

**Penjelasan:**  
Screenshot ini menunjukkan file sidebar.php yang berisi menu navigasi. Sidebar memudahkan pengguna berpindah antarhalaman aplikasi.

### 19 — Template Footer

**Nama file:** `19-template-footer-code.png`

![Footer Template](screenshots/19-template-footer-code.png)

**Penjelasan:**  
Screenshot ini menunjukkan file footer.php yang digunakan sebagai bagian bawah halaman. Footer digunakan bersama agar tampilan halaman memiliki struktur penutup yang konsisten.

### 20 — Module Artikel Index

**Nama file:** `20-module-artikel-index-code.png`

![Artikel Index Module](screenshots/20-module-artikel-index-code.png)

**Penjelasan:**  
Screenshot ini menunjukkan module index artikel yang berfungsi sebagai halaman daftar artikel. Module digunakan untuk memisahkan fitur artikel dari file utama aplikasi.

### 21 — Module Tambah Artikel

**Nama file:** `21-module-artikel-tambah-code.png`

![Artikel Tambah Module](screenshots/21-module-artikel-tambah-code.png)

**Penjelasan:**  
Screenshot ini menunjukkan module tambah artikel yang menyediakan form untuk memasukkan judul dan isi artikel. Halaman merupakan contoh module untuk proses penambahan data.

### 22 — Module Ubah Artikel

**Nama file:** `22-module-artikel-ubah-code.png`

![Artikel Ubah Module](screenshots/22-module-artikel-ubah-code.png)

**Penjelasan:**  
Screenshot ini menunjukkan module ubah artikel yang menyediakan form untuk mengubah informasi artikel. Field form menampilkan contoh data yang dapat diedit.

### 23 — Router Utama

**Nama file:** `23-main-router-code.png`

![Main Router Code](screenshots/23-main-router-code.png)

**Penjelasan:**  
Screenshot ini menunjukkan file index.php sebagai front controller. Router membaca URL, memeriksa route yang tersedia, lalu memanggil module yang sesuai.

### 24 — File .htaccess

**Nama file:** `24-htaccess-rewrite-code.png`

![Htaccess Code](screenshots/24-htaccess-rewrite-code.png)

**Penjelasan:**  
Screenshot ini menunjukkan konfigurasi URL rewriting menggunakan .htaccess. Rewrite digunakan pada Apache untuk meneruskan URL ke front controller.

---

## 🌷 F. Pengujian Routing

### 25 — Halaman Data Artikel

**Nama file:** `25-routing-artikel-index.png`

![Artikel Index Page](screenshots/25-routing-artikel-index.png)

**Penjelasan:**  
Screenshot ini menunjukkan halaman data artikel yang berhasil diakses melalui router. Template header, sidebar, dan module artikel berhasil ditampilkan.

### 26 — Halaman Tambah Artikel

**Nama file:** `26-routing-artikel-tambah.png`

![Artikel Tambah Page](screenshots/26-routing-artikel-tambah.png)

**Penjelasan:**  
Screenshot ini menunjukkan halaman tambah artikel yang berhasil diakses melalui route. Halaman menyediakan form input judul dan isi artikel.

### 27 — Halaman Ubah Artikel

**Nama file:** `27-routing-artikel-ubah.png`

![Artikel Ubah Page](screenshots/27-routing-artikel-ubah.png)

**Penjelasan:**  
Screenshot ini menunjukkan halaman ubah artikel yang berhasil dipanggil melalui router. Halaman menampilkan field yang dapat digunakan untuk mengubah data artikel.

### 28 — Halaman Error 404

**Nama file:** `28-routing-error-404.png`

![Routing Error 404](screenshots/28-routing-error-404.png)

**Penjelasan:**  
Screenshot ini menunjukkan hasil ketika pengguna mengakses route yang tidak terdaftar. Router menampilkan pesan 404 sebagai penanganan halaman yang tidak ditemukan.

---

## 💕 G. Git & GitHub

### 29 — Struktur Project Akhir

**Nama file:** `29-final-project-folder.png`

![Final Project Folder](screenshots/29-final-project-folder.png)

**Penjelasan:**  
Screenshot ini menunjukkan struktur project secara keseluruhan setelah pengerjaan praktikum. File class, module, template, konfigurasi, dan pengujian telah disusun dalam folder project.

### 30 — README pada GitHub

**Nama file:** `30-github-readme-preview.png`

![GitHub README](screenshots/30-github-readme-preview.png)

**Penjelasan:**  
Screenshot ini menunjukkan README yang berisi dokumentasi project, deskripsi praktikum, teknologi yang digunakan, struktur folder, cara menjalankan program, dan dokumentasi screenshot.

### 31 — Git Commit

**Nama file:** `31-git-commit-success.png`

![Git Commit Success](screenshots/31-git-commit-success.png)

**Penjelasan:**  
Screenshot ini menunjukkan proses commit project menggunakan Git. Commit digunakan untuk menyimpan perubahan project ke dalam riwayat version control.

### 32 — Repository GitHub

**Nama file:** `32-github-repository.png`

![GitHub Repository](screenshots/32-github-repository.png)

**Penjelasan:**  
Screenshot ini menunjukkan repository project yang telah diunggah ke GitHub. Repository menjadi tempat penyimpanan online kode program dan dokumentasi praktikum.

---

## 🌼 Kendala dan Solusi

| Kendala | Solusi |
|---|---|
| Class tidak ditemukan | Memeriksa path file dan penggunaan require_once. |
| Koneksi database gagal | Memeriksa konfigurasi database dan memastikan MySQL aktif. |
| Form tidak memproses data | Memeriksa method POST, nama field, dan validasi input. |
| Data tidak tersimpan | Memeriksa koneksi database dan hasil query. |
| Route tidak ditemukan | Memeriksa route yang terdaftar pada router. |
| .htaccess tidak berjalan | Pengujian route menggunakan index.php/... pada PHP built-in server. |
| Git gagal push | Melakukan git add, commit terlebih dahulu, lalu push ke repository. |

---

## 💌 Kesimpulan

Melalui Praktikum 10, saya mempelajari konsep Object-Oriented Programming (OOP) pada PHP, mulai dari class dan object, constructor, property, method, hingga penerapan form dinamis dan database MySQL.

Selain itu, praktikum ini memberikan pemahaman mengenai framework modular dengan pemisahan class, module, dan template, serta penggunaan front controller dan routing untuk mengatur halaman aplikasi.

Dengan menerapkan konsep tersebut, struktur aplikasi PHP menjadi lebih terorganisir, kode dapat digunakan kembali, dan pengembangan aplikasi dapat dilakukan dengan lebih terstruktur.

---

<div align="center">

### 🌷 THANK YOU FOR VISITING 🌷

**Made with 💗**

</div>
