# 🌐 Mini Project PBW - Personal Portfolio Website

## 👤 Identitas

| Nama         | NIM        | Kelas              |
| ------------ | ---------- | ------------------ |
| Vitania Lusi | 2409116112 | Sistem Informasi C |

---

# 📌 Deskripsi Aplikasi

Website **Personal Portfolio** ini merupakan pengembangan dari versi sebelumnya (static) menjadi **versi dinamis menggunakan PHP dan MySQL**.

Website ini menampilkan:

* Profil pribadi
* Deskripsi diri
* Skills & minat
* Dokumentasi kegiatan & sertifikat

Semua data ditampilkan secara **dinamis dari database**, sehingga lebih fleksibel dan mudah dikelola.

---

# 🚀 Fitur Utama

✅ Menampilkan data profile dari database
✅ Menampilkan skill dengan animasi progress bar
✅ Menampilkan kegiatan dalam bentuk card dinamis
✅ Desain modern & responsive (Bootstrap 5)
✅ Struktur kode lebih rapi & scalable

---

# 🖼 Tampilan Website

## 🏠 Home

Menampilkan:

* Foto profil
* Nama
* Subtitle
* Instagram

## 👩‍💻 About Me

Menampilkan:

* Deskripsi diri dari database
* Skills dalam bentuk progress bar

## 📜 Certificates & Dokumentasi

Menampilkan:

* Data kegiatan dari database
* Gambar + judul + deskripsi
* Layout card responsif

---

# 🧩 Penjelasan Fitur

## 🔹 1. Navbar

Digunakan untuk navigasi antar section:

* Home
* About Me
* Certificates

Navbar bersifat **sticky** sehingga tetap terlihat saat scroll.

---

## 🔹 2. Hero Section

Menampilkan data dari tabel `profile`:

```php
<img src="<?= htmlspecialchars($profile['foto']) ?>">
```

Data seperti:

* nama
* subtitle
* foto
* instagram

semuanya diambil dari database.

---

## 🔹 3. About Section

Menampilkan deskripsi diri:

```php
<?= nl2br(htmlspecialchars($profile['deskripsi'])) ?>
```

---

## 🔹 4. Skills

Menampilkan data dari tabel `skills`:

```php
<?php foreach ($skills as $skill): ?>
```

Dengan animasi progress bar menggunakan JavaScript.

---

## 🔹 5. Kegiatan / Certificates

Menampilkan data dari tabel `kegiatan`:

```php
<?php foreach ($kegiatan as $item): ?>
```

Struktur card:

* Gambar
* Judul
* Deskripsi

---

# 🛠 Teknologi yang Digunakan

* PHP Native
* MySQL
* HTML5
* CSS3
* Bootstrap 5
* JavaScript
* Google Fonts
* Font Awesome

---

# 🗄️ Struktur Database

## 📌 Tabel: profile

Menyimpan data utama pengguna

## 📌 Tabel: skills

Menyimpan daftar skill & persentase

## 📌 Tabel: kegiatan

Menyimpan dokumentasi kegiatan & sertifikat

---

# 📂 Struktur Folder

```text
portfolio/
│
├── index.php
├── koneksi.php
├── assets/
│   ├── profil.jpeg
│   ├── MCKC.jpeg
│   ├── MCInsevent.jpeg
│   ├── PanitiaISC.jpeg
│   ├── juara2ISC.jpeg
│   ├── KordinatorAcara.jpeg
│   └── anggotaPSD.jpeg
│
├── style.css (opsional)
└── database.sql
```

---

# ⚙️ Cara Menjalankan Project

1. Jalankan XAMPP / Laragon
2. Import database ke phpMyAdmin
3. Pastikan folder project berada di:

   ```
   htdocs/
   ```
4. Jalankan di browser:

   ```
   http://localhost/nama-project
   ```

---

# 🎯 Tujuan Project

Project ini dibuat untuk:

* Memahami konsep **PHP & MySQL**
* Mengubah website dari **static ke dynamic**
* Menerapkan **CRUD sederhana (Read)**
* Membuat tampilan web modern & responsif
* Meningkatkan skill pengembangan web

---

# 🙌 Penutup

Terima kasih telah melihat project ini ✨
Semoga dapat menjadi pembelajaran dan inspirasi dalam pengembangan web selanjutnya.

---
