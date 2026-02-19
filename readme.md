# 🍽️ Chansaa Restaurant

<p align="center"><img src="asset/img/chansaa-white-logo.png" width="150px"></p>


![MySQL](https://img.shields.io/badge/mysql-4479A1.svg?style=for-the-badge&logo=mysql&logoColor=white) ![TailwindCSS](https://img.shields.io/badge/tailwindcss-%2338B2AC.svg?style=for-the-badge&logo=tailwind-css&logoColor=white) ![JavaScript](https://img.shields.io/badge/javascript-%23323330.svg?style=for-the-badge&logo=javascript&logoColor=%23F7DF1E) ![HTML5](https://img.shields.io/badge/html5-%23E34F26.svg?style=for-the-badge&logo=html5&logoColor=white) ![PHP](https://img.shields.io/badge/php-%23777BB4.svg?style=for-the-badge&logo=php&logoColor=white)

**Chansaa Restaurant** adalah aplikasi sistem manajemen restoran berbasis web yang dikembangkan sebagai tugas kuliah.  
Sistem ini mengintegrasikan bagian kasir dan dapur agar dapat saling berkomunikasi secara real-time dalam mengelola pesanan pelanggan.

---

## 📌 Deskripsi Singkat

Sistem memungkinkan kasir untuk mencatat pesanan pelanggan melalui daftar menu yang menampilkan nama menu, kategori, harga, dan ketersediaan stok.  
Setiap pesanan yang dicatat akan otomatis tersimpan di database dan dikirim ke bagian dapur.

Pada sisi dapur, petugas dapat melihat detail pesanan yang masuk serta memperbarui status pesanan menjadi:

- Dalam antrean  
- Sedang dimasak  
- Selesai  

Perubahan status akan langsung terlihat di sistem kasir sehingga informasi kepada pelanggan tetap akurat dan terkini.

---

## 🛠️ Teknologi yang Digunakan

- 🐘 PHP Native  
- 🗄️ MySQL / MariaDB  
- 🧩 Paris ORM  
- 📦 Composer  
- 🎨 Tailwind CSS  
- 🌐 HTML  
- ⚡ JavaScript  

---

## 📂 Struktur Project
```python
chansaa_restaurant/
│
├── admin/                  # Halaman untuk admin
├── api/                    # Endpoint API
├── asset/                  # File asset
├── cashier/                # Halaman untuk kasir
├── config/                 # Konfigurasi database
├── kitchen/                # Halaman untuk Dapur
├── models/                 # Logic/query database
├── vendor/                 # composer depedency
├── chansaa_restaurant.sql  # database
├── composer.json
└── composer.lock
```

## ⚙️ Instalasi
1. Clone atau download project  
2. Import file `chansaa_restaurant.sql` ke database  
3. Atur koneksi database pada `config/config.php`  
4. Jalankan di browser:

