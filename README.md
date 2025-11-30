# 🍽️ NusantaraFunds

<div align="center">

![NusantaraFunds Logo](https://img.shields.io/badge/NusantaraFunds-Sistem%20Manajemen%20Restoran-success?style=for-the-badge&logo=laravel)

**Sistem Manajemen Rumah Makan Tradisional Modern**

Sistem manajemen restoran komprehensif yang dirancang khusus untuk rumah makan tradisional Indonesia seperti RM Ampera, dengan fitur lengkap untuk manajemen inventaris, pelacakan keuangan, dan kontrol operasional.

[![Laravel](https://img.shields.io/badge/Laravel-9.x-red?style=flat-square&logo=laravel)](https://laravel.com/)
[![PHP](https://img.shields.io/badge/PHP-8.3+-blue?style=flat-square&logo=php)](https://php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-8.0+-orange?style=flat-square&logo=mysql)](https://mysql.com/)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-purple?style=flat-square&logo=bootstrap)](https://getbootstrap.com/)
[![License](https://img.shields.io/badge/License-MIT-green?style=flat-square)](LICENSE)

</div>

---

## 📋 Daftar Isi

- [🎯 Tentang](#-tentang)
- [✨ Fitur](#-fitur)
- [🏗️ Arsitektur](#️-arsitektur)
- [🛠️ Teknologi](#️-teknologi)
- [📦 Instalasi](#-instalasi)
- [⚙️ Konfigurasi](#️-konfigurasi)
- [👥 Peran Pengguna](#-peran-pengguna)
- [📊 Overview Modul](#-overview-modul)
- [🔧 Pengembangan](#-pengembangan)
- [📱 Screenshots](#-screenshots)
- [🤝 Kontribusi](#-kontribusi)
- [📄 Lisensi](#-lisensi)

---

## 🎯 Tentang

**NusantaraFunds** adalah sistem manajemen restoran modern berbasis web yang dibangun dengan Laravel, dirancang untuk menyederhanakan operasional rumah makan tradisional Indonesia. Sistem ini memberikan kontrol penuh atas inventaris, keuangan, sumber daya manusia, dan manajemen pelanggan dengan antarmuka yang intuitif.

### 🎯 Tujuan Utama
- **Transformasi Digital**: Modernisasi operasional restoran tradisional
- **Kontrol Inventaris**: Manajemen stok real-time dengan audit trail
- **Transparansi Keuangan**: Pelacakan pendapatan dan pengeluaran lengkap
- **Efisiensi Operasional**: Streamline proses harian
- **Keputusan Berbasis Data**: Analitik dan pelaporan komprehensif

---

## ✨ Fitur

### 🏢 **Manajemen Inti**
- **Sistem Multi-Peran**: Akses Admin, Manajer, Kasir, Pemilik
- **Autentikasi Pengguna**: Login aman dengan integrasi Google OAuth
- **Dashboard Analitik**: Insight bisnis real-time
- **Desain Responsif**: Bekerja sempurna di desktop, tablet, dan mobile

### 📦 **Manajemen Inventaris**
- **Pelacakan Stok Real-Time**: Update inventaris langsung
- **Sistem Stok Hibrid**: Pengurangan real-time + audit trail
- **Rekonsiliasi Stok**: Stock opname harian dengan analisis varians
- **Pelacakan Penggunaan Material**: Pengurangan stok otomatis saat pemakaian
- **Manajemen Supplier**: Hubungan vendor lengkap
- **Purchase Order**: Proses procurement yang streamlined

### 💰 **Manajemen Keuangan**
- **Pelacakan Pendapatan**: Monitoring pendapatan harian
- **Manajemen Pengeluaran**: Pelacakan biaya komprehensif
- **Laporan Laba Rugi**: Analisis performa keuangan
- **Manajemen Modal**: Pelacakan investasi modal
- **Bagi Hasil**: Kalkulasi distribusi otomatis
- **Manajemen Hutang**: Pelacakan kredit pelanggan

### 👥 **Sumber Daya Manusia**
- **Manajemen Karyawan**: Database staff lengkap
- **Sistem Kehadiran**: Pelacakan kehadiran harian
- **Manajemen Shift**: Sistem penjadwalan fleksibel
- **Kalkulasi Gaji**: Proses payroll otomatis
- **Pelacakan Performa**: Metrik produktivitas karyawan

### 🍽️ **Operasional**
- **Manajemen Menu**: Katalog produk lengkap
- **Proses Pesanan**: Penanganan transaksi efisien
- **Manajemen Pelanggan**: Database pelanggan dan riwayat
- **Manajemen Meja**: Optimasi tata letak tempat duduk
- **Operasional Dapur**: Workflow persiapan pesanan

---

## 🏗️ Arsitektur

### 🎯 **Desain Sistem**
```
┌─────────────────┐    ┌─────────────────┐    ┌─────────────────┐
│   Frontend      │    │   Backend       │    │   Database      │
│                 │    │                 │    │                 │
│ • Blade Views   │◄──►│ • Laravel API   │◄──►│ • MySQL         │
│ • Bootstrap 5  │    │ • Controllers   │    │ • Relationships │
│ • JavaScript    │    │ • Middleware    │    │ • Indexes       │
│ • AJAX          │    │ • Validation    │    │ • Constraints   │
└─────────────────┘    └─────────────────┘    └─────────────────┘
```

### 🔄 **Alur Data**
```
Input User → Validasi → Business Logic → Database → Audit Trail → Laporan
```

### 🛡️ **Fitur Keamanan**
- **Autentikasi**: Sistem login aman
- **Autorisasi**: Kontrol akses berbasis peran
- **Validasi Data**: Sanitasi input komprehensif
- **Audit Trail**: Logging aktivitas lengkap
- **CSRF Protection**: Pencegahan cross-site request forgery

---

## 🛠️ Teknologi

### 🎨 **Frontend**
- **Framework**: Laravel Blade Templates
- **Styling**: Bootstrap 5.3 + CSS Kustom
- **JavaScript**: Vanilla JS + AJAX
- **Icons**: Font Awesome 6
- **Charts**: Chart.js (untuk analitik)

### ⚙️ **Backend**
- **Framework**: Laravel 9.x
- **Bahasa**: PHP 8.3+
- **Database**: MySQL 8.0+
- **ORM**: Eloquent ORM
- **Queue**: Redis (untuk background jobs)

### 🔧 **Alat Pengembangan**
- **Package Manager**: Composer
- **Version Control**: Git
- **API Testing**: Postman
- **Code Quality**: PHPStan + ESLint

---

## 📦 Instalasi

### 📋 **Prasyarat**
- PHP 8.3+ 
- MySQL 8.0+ atau MariaDB 10.3+
- Composer 2.0+
- Node.js 16+ (untuk kompilasi asset)
- Git

### 🚀 **Quick Start**

```bash
# 1. Clone repository
git clone https://github.com/Dimas-Adji/NusantaraFunds.git
cd NusantaraFunds

# 2. Install dependencies
composer install
npm install

# 3. Setup environment
cp .env.example .env
php artisan key:generate

# 4. Konfigurasi database
# Edit file .env dengan kredensial database Anda
DB_DATABASE=nusantarafunds
DB_USERNAME=root
DB_PASSWORD=password

# 5. Jalankan migrations dan seeders
php artisan migrate
php artisan db:seed

# 6. Link storage dan compile assets
php artisan storage:link
npm run build

# 7. Start development server
php artisan serve
```

### 🌐 **URL Akses**
- **Aplikasi**: `http://localhost:8000`
- **Admin Panel**: `http://localhost:8000/admin`
- **Dokumentasi API**: `http://localhost:8000/api/docs`

---

## ⚙️ Konfigurasi

### 🔧 **Environment Variables**
```env
# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nusantarafunds
DB_USERNAME=root
DB_PASSWORD=

# Application
APP_NAME=NusantaraFunds
APP_ENV=local
APP_KEY=base64:...
APP_DEBUG=true
APP_URL=http://localhost

# Mail (untuk notifikasi)
MAIL_MAILER=smtp
MAIL_HOST=mailpit
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="${APP_NAME}"

# Google OAuth (opsional)
GOOGLE_CLIENT_ID=your_google_client_id
GOOGLE_CLIENT_SECRET=your_google_client_secret
GOOGLE_REDIRECT_URI="${APP_URL}/auth/google/callback"
```

### 📊 **Kredensial Default**
```bash
# Admin User
Email: admin@nusantarafunds.com
Password: password

# Manager User  
Email: manager@nusantarafunds.com
Password: password

# Cashier User
Email: cashier@nusantarafunds.com
Password: password
```

---

## 👥 Peran Pengguna

### 🌟 **Super Admin**
- Akses sistem lengkap
- Manajemen pengguna
- Konfigurasi sistem
- Akses semua modul

### 👔 **Manajer**
- Manajemen inventaris
- Laporan keuangan
- Manajemen karyawan
- Pengawasan operasional

### 💳 **Kasir**
- Proses pesanan
- Penanganan pembayaran
- Manajemen pelanggan
- Laporan penjualan harian

### 👤 **Pemilik**
- Overview keuangan
- Analisis laba
- Laporan bisnis
- Keputusan strategis

---

## 📊 Overview Modul

### 📦 **Sistem Inventaris**
```
📦 Manajemen Bahan Baku
├── Pelacakan Stok Real-Time
├── Monitoring Penggunaan  
├── Sistem Rekonsiliasi
├── Manajemen Supplier
└── Proses Purchase Order

🔄 Alur Stok
Input → Penggunaan → Audit → Rekonsiliasi → Laporan
```

### 💰 **Sistem Keuangan**
```
💰 Manajemen Keuangan
├── Pelacakan Pendapatan (Pendapatan Harian)
├── Manajemen Pengeluaran (Kontrol Biaya)
├── Analisis Laba Rugi
├── Pelacakan Investasi Modal
└── Sistem Bagi Hasil

📊 Pelaporan
Harian → Mingguan → Bulanan → Tahunan
```

### 👥 **Sistem HR**
```
👥 Sumber Daya Manusia
├── Database Karyawan
├── Pelacakan Kehadiran
├── Penjadwalan Shift
├── Proses Payroll
└── Analitik Performa

📅 Workflow
Rekrutmen → Onboarding → Operasional Harian → Payroll → Analitik
```

---

## 🔧 Pengembangan

### 🏗️ **Struktur Proyek**
```
nusantarafunds/
├── app/
│   ├── Http/Controllers/          # Business logic
│   ├── Models/                     # Data models
│   ├── Http/Middleware/            # Request filtering
│   └── Providers/                  # Service providers
├── database/
│   ├── migrations/                 # Database schema
│   ├── seeders/                    # Sample data
│   └── factories/                  # Model factories
├── resources/
│   ├── views/                      # Blade templates
│   ├── css/                        # Stylesheets
│   └── js/                         # JavaScript files
├── routes/                         # API/Web routes
└── storage/                        # File storage
```

### 🧪 **Testing**
```bash
# Jalankan semua tes
php artisan test

# Jalankan tes spesifik
php artisan test --filter InventoryTest

# Generate laporan coverage
php artisan test --coverage
```

### 📝 **Standar Kode**
- **PHP**: Standar coding PSR-12
- **JavaScript**: Konfigurasi ESLint
- **CSS**: Metodologi BEM
- **Git**: Conventional commits

### 🔄 **Deployment**
```bash
# Deployment production
git pull origin main
composer install --no-dev --optimize-autoloader
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan migrate --force
php artisan storage:link
npm run build
```

---

## 📱 Screenshots

### 🏠 **Dashboard**
*(Segera Hadir)*

### 📦 **Manajemen Inventaris**
*(Segera Hadir)*

### 💰 **Laporan Keuangan**
*(Segera Hadir)*

---

## 🤝 Kontribusi

Kami menyambut kontribusi! Silakan ikuti langkah-langkah berikut:

### 🔄 **Workflow Pengembangan**
1. **Fork** repository
2. **Buat** branch fitur: `git checkout -b feature/amazing-feature`
3. **Commit** perubahan Anda: `git commit -m 'feat: add amazing feature'`
4. **Push** ke branch: `git push origin feature/amazing-feature`
5. **Buka** Pull Request

### 📝 **Pedoman**
- Ikuti standar coding PSR-12
- Tulis tes untuk fitur baru
- Update dokumentasi
- Gunakan pesan commit konvensional
- Pastikan semua tes lulus

### 🐛 **Laporan Bug**
- Gunakan issue tracker
- Berikan langkah reproduksi detail
- Sertakan detail environment
- Tambahkan screenshot relevan

---

## 📄 Lisensi

Proyek ini dilisensikan di bawah **MIT License** - lihat file [LICENSE](LICENSE) untuk detail.

---

## � Ucapan Terima Kasih

### 🎯 **Terima Kasih Khusus**
- **Tim Laravel** - Framework PHP yang excellent
- **Tim Bootstrap** - Komponen UI yang beautiful
- **Font Awesome** - Library icon yang amazing
- **Komunitas Restoran Indonesia** - Untuk inspirasi dan feedback

### 🤝 **Kontributor**
- **Dimas Adji Pratama** - Lead Developer
- **Pemilik Restoran** - Beta testers dan feedback providers

### 📚 **Sumber Daya**
- [Dokumentasi Laravel](https://laravel.com/docs)
- [Dokumentasi Bootstrap](https://getbootstrap.com/docs)
- [Dokumentasi MySQL](https://dev.mysql.com/doc/)

---

## 📞 Kontak

### 📧 **Hubungi Kami**
- **Email**: dimas.adji@example.com
- **GitHub**: [@Dimas-Adji](https://github.com/Dimas-Adji)
- **LinkedIn**: [Dimas Adji Pratama](https://linkedin.com/in/dimas-adji)

### 💬 **Dukungan**
- 📋 [Dokumentasi](https://github.com/Dimas-Adji/NusantaraFunds/wiki)
- 🐛 [Issue Tracker](https://github.com/Dimas-Adji/NusantaraFunds/issues)
- 💬 [Diskusi](https://github.com/Dimas-Adji/NusantaraFunds/discussions)

---

<div align="center">

**⭐ Bintangi proyek ini jika Anda merasa ini membantu!**

Dibuat dengan ❤️ untuk Restoran Indonesia

[![Kembali ke atas](https://img.shields.io/badge/Kembali%20ke%20Atas-↑-blue?style=flat-square)](#nusantarafunds)

</div>
