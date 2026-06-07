# ⚡ E-Rent Bike — Platform Sewa Sepeda Listrik

> Platform penyewaan sepeda listrik modern berbasis web yang dibangun menggunakan **Laravel 11**, **Filament v3**, **Livewire**, **MariaDB**, **Docker**, dan **TailwindCSS**.

---

## 🌐 Akses Website

| Halaman | URL |
|---|---|
| Halaman Utama (Customer) | `http://localhost` |
| Login Terpadu (Customer) | `` |
| Daftar Akun Baru | `http://localhost/register` |
| Dashboard Super Admin | `http://localhost/admin` |
| Dashboard Pemilik Rental | `http://localhost/owner` |

---

## 🔐 Akun Default (Setelah Seeder & Fix Emails)
http://localhost/login
### 👑 Super Admin
> Mengelola seluruh data platform: user, pemilik rental, transaksi global, pemblokiran akun, dan pemberian rating.

| Field | Value |
|---|---|
| URL Login | `http://localhost/admin` |
| Email | `superadmin@gmail.com` |
| Password | `password` |

---

### 🏪 Pemilik Rental (Owner)
> Mengelola sepeda miliknya, melihat riwayat penyewaan, memproses pengembalian sepeda, dan memantau pembayaran.

| Field | Value |
|---|---|
| URL Login | `http://localhost/owner` |
| Email | `owner@gmail.com` |
| Password | `password` |

---

### 👤 Customer / User Biasa
> Menyewa sepeda, melihat riwayat transaksi, mengupload bukti pengembalian, dan memberikan ulasan sepeda.

| Field | Value |
|---|---|
| URL Login | `http://localhost/login` |
| Email | `user@erentbike.com` |
| Password | `password` |

> ⚠️ **Catatan:** Jika email belum ter-update, buka `http://localhost/fix-emails` di browser untuk memperbarui email Admin dan Owner ke format gmail.

---

## 🚀 Cara Menjalankan Aplikasi

### 1. Nyalakan Docker
```bash
dcu
```

### 2. Jalankan Migrasi Database
```bash
dca migrate
```

### 3. Jalankan Seeder (isi data awal)
```bash
dca db:seed
```

### 4. Hubungkan Storage (sekali saja, di dalam container)
```bash
docker compose exec php bash
php artisan storage:link
exit
```

### 5. Kompilasi CSS/Asset (Wajib!)
```bash
npm run dev   # mode development (hot reload)
# ATAU
npm run build # mode production
```

### 6. Jalankan Notifikasi Email (Opsional)
```bash
dca queue:work
dca schedule:work
```

---

## ✨ Fitur Lengkap per Role

### 👑 Super Admin
- ✅ Kelola seluruh User & Pemilik Rental (CRUD)
- ✅ Tampilkan **User ID** di tabel pengguna
- ✅ **Blokir / Bekukan akun** user atau owner
- ✅ **Beri Rating** kepada customer (skala 0–5)
- ✅ Tampilkan **alamat** dan **role** setiap user
- ✅ Sembunyikan akun Super Admin dari daftar pengguna
- ✅ Monitoring transaksi dan pembayaran global
- ✅ Log aktivitas sistem (Activity Log)
- ✅ Widget statistik: Total Pengguna, Transaksi, Pendapatan Platform
- 🎨 Tema: **Navy Blue + Soft Blue**

### 🏪 Pemilik Rental (Owner)
- ✅ **CRUD Sepeda** milik sendiri (dengan upload foto)
- ✅ Lihat **Riwayat Penyewaan** sepeda miliknya
- ✅ Tampilkan **nama + email** penyewa di tabel
- ✅ **Tombol Tandai Selesai** + upload **foto bukti pengembalian**
- ✅ Status sepeda otomatis berubah kembali ke *Available*
- ✅ Monitoring **Riwayat Pembayaran** masuk
- ✅ Widget: Total Sepeda, Total Penyewaan, Sedang Aktif
- 🎨 Tema: **Emerald Green**

### 👤 Customer / User
- ✅ **Registrasi** dengan upload foto KTP/wajah (wajib verifikasi identitas)
- ✅ **Login terpadu** — otomatis diarahkan sesuai role
- ✅ Lihat katalog sepeda dengan foto, harga, dan baterai
- ✅ **Sewa sepeda** dengan pilihan durasi (30/60/90/120 menit)
- ✅ Harga dihitung per **30 menit**
- ✅ Pilih metode pembayaran: **QRIS, E-Wallet, Bank Transfer, Cash**
- ✅ **Countdown real-time** (hitung mundur waktu sewa aktif)
- ✅ **Upload foto bukti pengembalian** langsung dari dashboard
- ✅ Riwayat transaksi lengkap (nama sepeda, tanggal, durasi, biaya, status)
- ✅ **Edit Bio, Foto Profil, Link Sosial Media**
- ✅ Lihat & tulis **ulasan/komentar** sepeda (setelah sewa selesai)
- 🎨 Tema: **Orange**

---

## 🔌 REST API

Base URL: `http://localhost/api`

### 🌐 Public Endpoints (Tanpa Token)

| Method | Endpoint | Deskripsi |
|--------|----------|-----------|
| `POST` | `/api/auth/login` | Login & dapatkan token |
| `GET` | `/api/bikes` | Daftar semua sepeda |
| `GET` | `/api/bikes/{id}` | Detail satu sepeda |

**Contoh Login:**
```bash
curl -X POST http://localhost/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"user@erentbike.com","password":"password"}'
```

**Response Login:**
```json
{
  "success": true,
  "data": {
    "token": "1|aBcDeFgHiJ...",
    "user": { "id": 4, "name": "Dukes", "role": "user" }
  }
}
```

---

### 🔐 Protected Endpoints (Butuh Token)

> Tambahkan header: `Authorization: Bearer {token}`

| Method | Endpoint | Deskripsi |
|--------|----------|-----------|
| `POST` | `/api/auth/logout` | Logout & hapus token |
| `GET` | `/api/me` | Profil user yang login |
| `GET` | `/api/rentals` | Riwayat penyewaan |
| `GET` | `/api/rentals/active` | Penyewaan aktif |
| `GET` | `/api/users` | Semua user *(Super Admin only)* |

**Contoh pakai token:**
```bash
curl http://localhost/api/me \
  -H "Authorization: Bearer 1|aBcDeFgHiJ..."
```

---



| Teknologi | Versi | Fungsi |
|---|---|---|
| Laravel | 11/12 | Framework Backend |
| Filament | v3.3 | Admin Panel |
| Livewire | v3 | Frontend Interaktif |
| TailwindCSS | v3 | Styling UI |
| Alpine.js | v3 | Interaktivitas ringan |
| MariaDB | 10.11 | Database |
| Docker + Nginx | - | Containerisasi |
| Laravel Sanctum | - | REST API Auth |
| Spatie Permission | - | Role-Based Access Control |

---

## 📂 Struktur Role & Akses

```
E-Rent Bike
├── /               → Landing Page (hanya customer & guest)
├── /login          → Login terpadu (redirect otomatis per role)
├── /register       → Daftar akun baru + upload KTP/wajah
├── /user/dashboard → Dashboard Customer
├── /bike/{id}      → Detail sepeda + form sewa + ulasan
├── /admin          → Panel Super Admin (Navy Blue)
└── /owner          → Panel Pemilik Rental (Emerald Green)
```

---

## ⚡ Alias Docker (Shortcut)

| Alias | Perintah Asli | Fungsi |
|---|---|---|
| `dcu` | `docker compose up -d` | Nyalakan semua container |
| `dcd` | `docker compose down` | Matikan semua container |
| `dca` | `docker compose exec php php artisan` | Jalankan Artisan di dalam container |

### Perintah Wajib Setelah Perubahan Kode

```bash
# Bersihkan cache aplikasi + view agar perubahan langsung terlihat
dca cache:clear && dca view:clear

# Jalankan migrasi database terbaru
dca migrate

# Keduanya sekaligus (paling sering dipakai)
dca migrate && dca cache:clear && dca view:clear
```

---

## 🔧 Troubleshooting Umum

| Masalah | Solusi |
|---|---|
| Gambar tidak muncul | Jalankan `storage:link` di dalam container PHP |
| Tampilan polos / tidak ada CSS | Jalankan `npm run dev` atau `npm run build` |
| 403 Forbidden di `/owner` | Buka `http://localhost/fix-permissions` |
| Email belum ter-update | Buka `http://localhost/fix-emails` |
| CSS tidak berubah | Hapus cache: `dca view:clear && dca cache:clear` |

---

*© 2026 E-Rent Bike — Dibuat dengan ❤️ menggunakan Laravel & Filament*
