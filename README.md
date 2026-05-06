# Sistem Pengaduan Siswa

Aplikasi web untuk mengelola pengaduan dan aspirasi siswa di lingkungan sekolah. Sistem ini memungkinkan siswa untuk melaporkan masalah terkait fasilitas, kebersihan, keamanan, akademik, dan kategori lainnya, serta memungkinkan admin untuk mengelola dan memberikan feedback atas setiap pengaduan.

## 📋 Fitur Utama

### Portal Siswa
- **Login Aman** - Autentikasi dengan NIS dan password (bcrypt hashing)
- **Dashboard Interaktif** - Statistik pengaduan pribadi (Total, Menunggu, Diproses, Selesai, Ditolak)
- **Buat Laporan** - Form pengaduan dengan kategori, lokasi, keterangan, dan upload foto bukti
- **Riwayat Pengaduan** - Lihat semua laporan yang pernah dibuat beserta statusnya
- **Detail Pengaduan** - Lihat detail lengkap termasuk feedback dari admin
- **Aksi Cepat** - Shortcut untuk membuat laporan dan melihat riwayat

### Panel Admin
- **Dashboard Admin** - Statistik lengkap (Total Pengaduan, Menunggu, Diproses, Selesai)
- **Kelola Pengaduan** - Lihat, filter, update status, dan berikan feedback dengan foto
- **Manajemen Siswa** - CRUD data siswa (NIS, nama, kelas, password)
- **Manajemen Kategori** - Kelola kategori pengaduan (Fasilitas, Kebersihan, Keamanan, Akademik, dll)
- **Laporan PDF** - Filter dan export laporan pengaduan dalam format PDF
- **Histori Lengkap** - Riwayat semua pengaduan dengan filter tanggal, bulan, siswa, kategori, dan status

## 🛠️ Teknologi

- **Backend**: PHP 8.0+ dengan MySQLi
- **Database**: MySQL/MariaDB
- **Frontend**: Bootstrap 5.3, Bootstrap Icons
- **PDF Generator**: FPDF Library
- **Security**: 
  - Password hashing dengan bcrypt
  - Prepared statements untuk SQL injection prevention
  - CSRF token protection
  - Login rate limiting (5 percobaan, lockout 15 menit)
  - Session security dengan regeneration

## 📦 Struktur Database

### Tabel `siswa`
Menyimpan data siswa yang terdaftar
- `nis` (INT, Primary Key) - Nomor Induk Siswa
- `nama` (VARCHAR) - Nama lengkap siswa
- `kelas` (VARCHAR) - Kelas siswa
- `password` (VARCHAR) - Password terenkripsi
- `reset_token`, `reset_expires` - Token reset password

### Tabel `admin`
Menyimpan data administrator
- `id_admin` (INT, Primary Key)
- `username` (VARCHAR, Unique)
- `password` (VARCHAR) - Password terenkripsi
- `reset_token`, `reset_expires` - Token reset password

### Tabel `kategori`
Kategori pengaduan
- `id_kategori` (INT, Primary Key)
- `ket_kategori` (VARCHAR) - Nama kategori

**Kategori Default:**
- Fasilitas
- Kebersihan
- Keamanan
- Akademik
- Kedisiplinan
- Tenaga Pendidik
- Lainnya

### Tabel `input_aspirasi`
Data pengaduan yang diinput siswa
- `id_pelaporan` (INT, Primary Key)
- `nis` (INT, Foreign Key → siswa)
- `id_kategori` (INT, Foreign Key → kategori)
- `lokasi` (VARCHAR) - Lokasi kejadian
- `ket` (VARCHAR) - Keterangan pengaduan
- `foto` (VARCHAR) - Path foto bukti
- `tanggal` (DATETIME) - Waktu pelaporan

### Tabel `aspirasi`
Status dan feedback pengaduan
- `id_aspirasi` (INT, Primary Key)
- `id_pelaporan` (INT, Foreign Key → input_aspirasi)
- `id_kategori` (INT, Foreign Key → kategori)
- `status` (ENUM) - Menunggu, Proses, Selesai, Tolak
- `feedback` (TEXT) - Feedback dari admin
- `foto_feedback` (VARCHAR) - Foto feedback dari admin

## 🚀 Instalasi

### 1. Clone atau Download Repository
```bash
cd /path/to/webserver
```

### 2. Import Database
```bash
mysql -u root -p
```

```sql
CREATE DATABASE db_pengaduan_siswa;
USE db_pengaduan_siswa;
SOURCE database/db_pengaduan_siswa.sql;
EXIT;
```

### 3. Konfigurasi Database
Edit file `config/db.php`:
```php
$host = 'localhost';
$user = 'root';
$pass = 'your_password';
$db   = 'db_pengaduan_siswa';
```

### 4. Set Permissions
```bash
chmod 755 -R .
chmod 777 uploads/
```

### 5. Akses Aplikasi
- **Portal Siswa**: `http://localhost/ojan/login.php`
- **Panel Admin**: `http://localhost/ojan/admin/login.php`

## 👤 Akun Default

### Admin
- **Username**: `admin`
- **Password**: `admin123`

### Siswa
- **NIS**: `1234567890`
- **Password**: `siswa123`

> ⚠️ **Penting**: Segera ubah password default setelah instalasi pertama!

## 📁 Struktur Folder

```
ojan/
├── admin/                  # Panel administrator
│   ├── dashboard.php       # Dashboard admin
│   ├── aspirasi.php        # Kelola pengaduan
│   ├── siswa.php           # Kelola data siswa
│   ├── kategori.php        # Kelola kategori
│   ├── laporan.php         # Laporan dengan filter
│   ├── cetak_laporan.php   # Generate PDF
│   ├── histori.php         # Histori pengaduan
│   ├── detail_aspirasi.php # Detail & feedback
│   ├── header.php          # Header admin
│   ├── footer.php          # Footer admin
│   ├── login.php           # Login admin
│   └── lib/                # FPDF library
├── siswa/                  # Portal siswa
│   ├── dashboard.php       # Dashboard siswa
│   ├── submit_aspirasi.php # Form buat laporan
│   ├── histori.php         # Riwayat pengaduan
│   ├── detail_aspirasi.php # Detail pengaduan
│   ├── header.php          # Header siswa
│   ├── footer.php          # Footer siswa
│   └── login.php           # Login siswa
├── config/
│   └── db.php              # Konfigurasi database
├── database/
│   └── db_pengaduan_siswa.sql  # Database schema
├── uploads/                # Folder upload foto
├── login.php               # Landing page login siswa
├── logout.php              # Logout handler
└── README.md               # Dokumentasi ini
```

## 🔒 Keamanan

### Password Hashing
```php
// Saat registrasi/tambah user
$hashed = password_hash($password, PASSWORD_BCRYPT);

// Saat login
password_verify($input_password, $stored_hash);
```

### SQL Injection Prevention
```php
// Menggunakan prepared statements
$stmt = mysqli_prepare($conn, "SELECT * FROM siswa WHERE nis = ?");
mysqli_stmt_bind_param($stmt, 's', $nis);
mysqli_stmt_execute($stmt);
```

### CSRF Protection
```php
// Generate token
$_SESSION['csrf_token'] = bin2hex(random_bytes(32));

// Validasi token
hash_equals($_SESSION['csrf_token'], $_POST['csrf_token']);
```

### Login Rate Limiting
- Maksimal 5 percobaan login gagal
- Lockout otomatis selama 15 menit
- Counter reset setelah login berhasil

### Session Security
- Session regeneration setelah login
- Cache control headers untuk mencegah back button
- Session timeout otomatis

## 📊 Workflow Sistem

```
1. Siswa Login → Portal Siswa
   ↓
2. Buat Laporan (kategori, lokasi, keterangan, foto)
   ↓
3. Status: Menunggu
   ↓
4. Admin Review di Panel Admin
   ↓
5. Admin Update Status:
   - Proses: Sedang ditangani
   - Selesai: Sudah diselesaikan (+ feedback)
   - Tolak: Ditolak (+ alasan)
   ↓
6. Siswa Lihat Feedback di Detail Pengaduan
```

## 🎨 Fitur UI/UX

### Portal Siswa
- **Design System**: Modern green theme (#2e7d32)
- **Layout**: Mobile-first dengan bottom navigation
- **Components**: Card-based layout, stat cards, quick actions
- **Typography**: Inter font family
- **Responsive**: Optimal untuk mobile dan desktop

### Panel Admin
- **Design System**: Red theme (#b71c1c)
- **Layout**: Sidebar navigation dengan topbar
- **Components**: Stat cards, data tables, modals
- **Icons**: Bootstrap Icons
- **Responsive**: Desktop-optimized dengan mobile support

## 📄 Laporan PDF

Fitur export laporan dengan filter:
- Filter per tanggal
- Filter per bulan
- Filter per status (Menunggu, Proses, Selesai, Tolak)
- Filter per kategori
- Rekap statistik otomatis
- Format PDF dengan FPDF library

## 🔧 Troubleshooting

### Upload Foto Gagal
```bash
# Pastikan folder uploads writable
chmod 777 uploads/
```

### Koneksi Database Gagal
```bash
# Cek MySQL service
sudo systemctl status mysql

# Cek kredensial di config/db.php
```

### Session Tidak Tersimpan
```bash
# Cek folder session writable
chmod 777 /var/lib/php/sessions
```

### Blank Page
```php
// Enable error reporting di php.ini
display_errors = On
error_reporting = E_ALL
```

## 📝 Catatan Pengembangan

- Database menggunakan charset `utf8mb4` untuk support emoji dan karakter khusus
- Foto upload maksimal 2MB dengan format JPG, JPEG, PNG, GIF
- Sistem mendukung password migration dari MD5 ke bcrypt secara otomatis
- Session menggunakan cache control untuk mencegah back button setelah logout

## 📞 Support

Untuk pertanyaan atau masalah, silakan buat issue atau hubungi administrator sistem.

---

## 👨‍💻 Developer

**Fauzan Habibi Rahman**

---

**Versi**: 1.0  
**Tanggal**: April 2026  
**PHP Version**: 8.0+  
**Database**: MySQL 8.0+ / MariaDB 10.4+
