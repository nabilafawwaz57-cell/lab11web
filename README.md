 <div align="center">

# 🎀 PRAKTIKUM 11 🎀
### AUTENTIKASI & MANAJEMEN SESI PHP

<img src="https://img.shields.io/badge/PROJECT-PHP%20OOP-ff69b4?style=for-the-badge" />
<img src="https://img.shields.io/badge/PRAKTIKUM-11-ffc0cb?style=for-the-badge" />
<img src="https://img.shields.io/badge/STATUS-COMPLETED-ff85a2?style=for-the-badge" />

**Pemrograman Web • S1 Teknik Informatika**

*Learning, Coding, and Growing Together ♡*

</div>

---

## 🌷 IDENTITAS MAHASISWA

| Keterangan | Detail |
|:--|:--|
| Nama | Nabila Fawwaz Nurliah |
| NIM | 312510255 |
| Program Studi | S1 Teknik Informatika |
| Kelas | I251B |
| Mata Kuliah | Pemrograman Web |
| Praktikum | 11 |

---

## 💗 ABOUT THIS PROJECT

Project ini merupakan pengembangan dari **Praktikum 10 – PHP OOP dan Framework Modular**.

Pada Praktikum 11, project dikembangkan dengan menambahkan sistem autentikasi dan manajemen sesi menggunakan PHP dan MySQL.

Tujuan project ini adalah memahami cara kerja registrasi, login, logout, session, serta pembatasan hak akses pengguna.

## 🎀 FEATURES

- 🌸 Registrasi pengguna baru
- 🌸 Login menggunakan email dan password
- 🌸 Password hashing menggunakan `password_hash()`
- 🌸 Verifikasi password menggunakan `password_verify()`
- 🌸 Manajemen session PHP
- 🌸 Logout dan penghapusan session
- 🌸 Dashboard khusus pengguna yang sudah login
- 🌸 Proteksi halaman berdasarkan status login
- 🌸 Pembatasan hak akses menggunakan role
- 🌸 Navigasi menu berdasarkan status autentikasi

## 🧁 TECHNOLOGIES

| Teknologi | Kegunaan |
|:--|:--|
| PHP | Bahasa pemrograman |
| MySQL | Database |
| HTML | Struktur halaman |
| XAMPP | Web server lokal |
| VS Code | Code editor |
| Git & GitHub | Version control |

## 🌷 PROJECT STRUCTURE

```text
praktikum-11-php-oop/
│
├── class/
│   ├── Database.php
│   ├── Form.php
│   └── Auth.php
│
├── module/
│   ├── artikel/
│   ├── auth/
│   │   ├── register.php
│   │   ├── login.php
│   │   └── logout.php
│   │
│   └── dashboard/
│       └── index.php
│
├── template/
│   ├── header.php
│   ├── sidebar.php
│   └── footer.php
│
├── screenshots/
├── config.php
├── index.php
├── .htaccess
└── README.md
```

## 💕 DATABASE CONFIGURATION

**Database Name:** `latihan_oop`

Tabel utama: `users`

| Field | Keterangan |
|:--|:--|
| id | Primary Key |
| nama | Nama pengguna |
| email | Email pengguna |
| password_hash | Password dalam bentuk hash |
| role | Hak akses pengguna |

Role default saat registrasi adalah `user`.

## 🎀 ROUTING

| URL Route | Keterangan |
|:--|:--|
| `/auth/register` | Halaman registrasi |
| `/auth/login` | Halaman login |
| `/auth/logout` | Proses logout |
| `/dashboard/index` | Halaman dashboard |
| `/artikel/index` | Daftar artikel |
| `/artikel/tambah` | Tambah artikel |
| `/artikel/ubah` | Ubah artikel |

## 🌸 HOW TO RUN

1. Jalankan Apache dan MySQL melalui XAMPP.
2. Pastikan database `latihan_oop` sudah tersedia.
3. Buka folder project menggunakan Visual Studio Code.
4. Buka terminal pada folder project.
5. Jalankan perintah berikut:

```powershell
& "C:\xampp\php\php.exe" -S localhost:8000 index.php
```

6. Buka browser dan akses:

```text
http://localhost:8000/auth/register
```

7. Lakukan registrasi dan login untuk mencoba fitur autentikasi.

## 💗 SECURITY IMPLEMENTATION

Beberapa penerapan keamanan yang digunakan:

- `password_hash()` untuk mengamankan password.
- `password_verify()` untuk memverifikasi password.
- Prepared statement untuk query database.
- `session_start()` untuk memulai session.
- `session_regenerate_id(true)` untuk mengganti session ID setelah login.
- `Auth::requireLogin()` untuk membatasi akses pengguna.
- `Auth::requireRole()` untuk memeriksa hak akses.
- `htmlspecialchars()` untuk mengamankan output.

## 🌷 GITHUB BRANCHES

Project ini dikelola menggunakan Git dan GitHub dengan dua branch:

- `main`
- `praktikum-11`

**Repository:** [praktikum-11-php-oop](https://github.com/nabilafawwaz57-cell/lab11web)

## 🎓 CONCLUSION

Melalui Praktikum 11, saya mempelajari penerapan autentikasi dan manajemen sesi menggunakan PHP. Saya juga memahami penggunaan password hashing, session, proses login dan logout, serta pembatasan hak akses berdasarkan role pengguna.

Praktikum ini merupakan pengembangan dari project Praktikum 10 dengan menerapkan konsep PHP OOP dan framework modular.

---

<div align="center">

### 🎀 THANK YOU FOR VISITING! 🎀

*Made with 💗 by Nabila*

**Keep Learning • Keep Growing • Keep Coding**

🌸 ⋆｡°✩ 🌷 ✩°｡⋆ 🌸

</div>
