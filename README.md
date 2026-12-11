# 🛒 WakiyoMart — Sistem Inventaris & Manajemen Toko

Aplikasi web berbasis **PHP Native** dan **MySQL** untuk pengelolaan inventaris barang dan manajemen toko. Proyek ini dibangun sebagai tugas kuliah dengan fokus pada penerapan operasi **CRUD**, autentikasi berbasis peran (*multi-role*), serta antarmuka pengguna modern yang bersih dan responsif.

---

## ✨ Fitur Utama

### 🔐 Autentikasi & Hak Akses
* **Multi-Role Login:** Pemisahan hak akses antara **Admin** dan **Member** menggunakan PHP Session.
* **Auto-Redirect:** Halaman utama (`index.php`) otomatis mengarahkan pengguna ke halaman Login atau ke Dashboard sesuai sesi aktif.

### 🛡️ Sisi Admin
* **Dashboard Statistik:** Ringkasan data inventaris, stok, dan aktivitas utama dalam tampilan *summary cards*.
* **Manajemen Inventaris (CRUD):** Tambah, lihat, ubah, dan hapus data barang/produk dengan modal konfirmasi dan notifikasi interaktif.
* **Pencarian & Filter:** Pencarian data barang secara cepat pada tabel inventaris.

### 👤 Sisi Member
* **Dashboard & Katalog Member:** Tampilan daftar barang/produk yang rapi dan responsif, terintegrasi dengan desain sistem utama.

---

## 🛠️ Teknologi yang Digunakan

* **Backend:** PHP Native (PHP 8.x)
* **Database:** MySQL (`mart`)
* **Frontend:** HTML5, CSS3 (Custom Modern Design System), JavaScript
* **Dev Server:** PHP Built-in Server via Composer (`composer run dev`)

---

## 🚀 Cara Instalasi Lokal

1. **Clone repository:**
   ```bash
   git clone [https://github.com/febrnssyh/wakiyomart.git](https://github.com/febrnssyh/wakiyomart.git)
   cd wakiyomart
