# Backend Website BEM FST UNISA

Backend **Headless CMS** untuk website Badan Eksekutif Mahasiswa Fakultas Sains dan Teknologi Universitas Isa Antasari (BEM FST UNISA). Dibangun dengan **Laravel 12.x**, **Livewire**, dan **Volt** untuk manajemen konten yang efisien dan SEO-oriented.

## 📋 Daftar Isi
- [Fitur Utama](#fitur-utama)
- [Teknologi](#teknologi)
- [Instalasi](#instalasi)
- [Konfigurasi](#konfigurasi)
- [Penggunaan](#penggunaan)
- [API Endpoints](#api-endpoints)
- [Struktur Database](#struktur-database)
- [Kontribusi](#kontribusi)

## ✨ Fitur Utama

### Content Management
- ✅ **Manajemen Berita & Kegiatan** - Create, Read, Update, Delete posts dengan editor HTML
- ✅ **Metadata SEO** - Meta title, description, dan canonical URL
- ✅ **Media Manager** - Upload dan reuse media (gambar, dokumen)
- ✅ **Status Publikasi** - Draft, Published, Archived

### Organisasi
- ✅ **Manajemen Periode** - Track kepengurusan BEM per tahun akademik
- ✅ **Manajemen Kabinet** - Daftar kabinet, visi, misi, dan anggota
- ✅ **Manajemen Divisi** - Struktur organisasi dengan anggota per divisi
- ✅ **Identitas Organisasi** - Detail BEM FST UNISA (alamat, kontak, social media)

### Technical Features
- 🔐 **Authentication Admin** - Single admin account untuk proteksi
- 📱 **Responsive Dashboard** - Admin dashboard dengan Bootstrap 4
- 🔄 **RESTful API** - Public API untuk frontend consumption
- 📊 **SEO Ready** - Sitemap, meta tags, dan Open Graph
- 📦 **Database Seeding** - Pre-populated data untuk development

## 🛠 Teknologi

| Stack | Versi |
|-------|-------|
| **Laravel** | 12.x |
| **PHP** | 8.2+ |
| **Database** | MySQL 8.0+ |
| **Frontend** | Livewire + Volt + Bootstrap 4 |
| **Authentication** | Laravel Breeze |
| **Validation** | Laravel Validation |

## 📦 Instalasi

### Prerequisites
- PHP 8.2 atau lebih tinggi
- Composer
- MySQL 8.0+
- Node.js & npm (untuk asset compilation)

### Step-by-Step

1. **Clone Repository**
   ```bash
   git clone https://github.com/fannass/website-backend-bem-fst.git
   cd website-backend-bem-fst
   ```

2. **Install Dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Setup Environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Konfigurasi Database**
   Edit file `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=bem_fst_unisa
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. **Migrate & Seed Database**
   ```bash
   php artisan migrate:fresh --seed
   ```

6. **Build Assets**
   ```bash
   npm run build
   ```

7. **Jalankan Server**
   ```bash
   php artisan serve
   ```

   Akses: `http://localhost:8000`

## 🔧 Konfigurasi

### Environment Variables
```env
APP_NAME="BEM FST UNISA"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://bem-fst.unisa.ac.id
DATABASE_URL=mysql://user:password@localhost/bem_fst_unisa
```

### Active Period
Sesuaikan periode kepengurusan di database atau melalui admin panel:
```
Periode Saat Ini: 2025/2026
```

## 💻 Penggunaan

### Login Admin
```
Email: admin@mail.com
Password: password
```

### Dashboard Routes
| Menu | Route | Fungsi |
|------|-------|--------|
| Berita & Kegiatan | `/bem/posts` | Manajemen konten |
| Kabinet | `/bem/cabinets` | Daftar kabinet aktif |
| Periode | `/bem/periods` | Manajemen tahun kepengurusan |
| Anggota | `/bem/members` | Daftar anggota per divisi |
| Identitas | `/bem/organization` | Data organisasi BEM |

## 📡 API Endpoints

### Public API
```
GET  /api/organization          - Detail organisasi BEM FST UNISA
GET  /api/posts                 - Daftar semua posts (paged)
GET  /api/posts/{slug}          - Detail post by slug
GET  /api/cabinets              - Daftar kabinet (filter by period)
GET  /api/cabinets/{id}         - Detail kabinet + anggota
GET  /api/sitemap.xml           - Sitemap untuk SEO
```

### Admin API
Semua routes di bawah memerlukan authentication:
```
POST   /api/posts               - Create post
PUT    /api/posts/{id}          - Update post
DELETE /api/posts/{id}          - Delete post
```

## 🗄️ Struktur Database

### Core Tables
- **users** - Admin authentication
- **organizations** - Detail BEM FST UNISA
- **periods** - Periode kepengurusan (tahun akademik)
- **cabinets** - Daftar kabinet per periode
- **divisions** - Divisi dalam kabinet
- **members** - Anggota BEM (divisi + jabatan)
- **posts** - Berita & kegiatan
- **media** - File storage management

## 🚀 Development Workflow

### Membuat Feature Baru
```bash
php artisan make:model FeatureName -mcr
php artisan make:livewire Bem/Feature/FeatureList
```

### Running Tests
```bash
php artisan test
```

### Interactive Shell
```bash
php artisan tinker
```

## 📝 Catatan Penting

- ⚠️ **Jangan hapus data lama** - Sistem arsip konten lintas periode
- 🔒 **Proteksi slug** - URL posts tidak boleh berubah untuk SEO
- 📅 **Manajemen Periode** - Setiap kabinet terikat dengan periode
- 🔐 **Single Admin** - Hanya ada 1 akun admin untuk keamanan

## 🤝 Kontribusi

Kontribusi sangat diterima! Untuk kontribusi:

1. **Fork** repository ini
2. Buat branch fitur (`git checkout -b feature/AmazingFeature`)
3. **Commit** changes (`git commit -m 'Add AmazingFeature'`)
4. **Push** ke branch (`git push origin feature/AmazingFeature`)
5. Buat **Pull Request**

## 📢 Komunikasi

- **Issues**: [GitHub Issues](https://github.com/fannass/website-backend-bem-fst/issues)
- **Email**: bem@fst.unisa.ac.id

## 📄 Lisensi

Dibangun dengan ❤️ untuk BEM FST UNISA

---

**Status**: ✅ Production Ready | **Last Update**: February 2026
