# Setup Guide — SIREDI

## 1. Requirements
- PHP **8.2+** dengan extensions: `pdo_pgsql`, `pgsql`, `mbstring`, `gd`, `fileinfo`, `openssl`
- PostgreSQL **14+** (tested on 18)
- Composer 2.x
- Node.js 18+ (opsional, untuk Vite build)
- `pg_dump` di PATH (untuk fitur backup)

## 2. Install

```bash
# Clone & install dependencies
composer install
cp .env.example .env
php artisan key:generate

# Edit .env – set PostgreSQL credentials
# DB_CONNECTION=pgsql
# DB_HOST=127.0.0.1
# DB_PORT=5432
# DB_DATABASE=digital_repository
# DB_USERNAME=postgres
# DB_PASSWORD=your_password

# Buat database
createdb -U postgres digital_repository
# atau via psql: CREATE DATABASE digital_repository;

# Jalankan migrasi
php artisan migrate

# Seed data awal
php artisan db:seed

# Symlink storage
php artisan storage:link
```

## 3. Akun Default (setelah seed)
| Role | Email | Password |
|---|---|---|
| Admin | `admin@repository.local` | `password123` |
| Dosen | `budi.santoso@uml.ac.id` | `password123` |
| Visitor | `visitor@repository.local` | `password123` |

## 4. Roles & Akses

| Role | Akses |
|---|---|
| **admin** | Semua: dashboard, manajemen user, ebook, kategori, approval, backup |
| **librarian** (Petugas Perpustakaan) | Approval dokumen, kelola e-book/loan, kategori, log akses |
| **lecturer** (Dosen) | Upload dokumen, kelola dokumen sendiri, pinjam e-book |
| **mahasiswa** | Upload dokumen, pinjam & baca e-book |
| **visitor** | View dokumen published, baca e-book public |

## 5. Jalankan Development Server
```bash
php artisan serve
# Buka http://localhost:8000
```

## 6. Scheduled Tasks (cron)
Tambahkan ke crontab Linux atau Task Scheduler Windows:
```
* * * * * cd /path/to/project && php artisan schedule:run >> /dev/null 2>&1
```

Schedule (edit di `routes/console.php`):
```php
Schedule::command('db:backup --keep=14')->dailyAt('02:00');
```

## 7. REST API Endpoints

### Public (Rate limit: 120/menit)
```
GET  /api/v1/ebooks                      # List ebooks
GET  /api/v1/ebooks/categories           # List kategori
GET  /api/v1/ebooks/{slug}               # Detail ebook
GET  /api/v1/documents                   # List dokumen published
GET  /api/v1/documents/stats             # Statistik repository
GET  /api/v1/documents/{slug}            # Detail dokumen
GET  /api/oai?verb=Identify              # OAI-PMH
```

Query params untuk `/ebooks` dan `/documents`:
- `search=<keyword>`
- `category=<slug>` (ebook) / `type=<doc_type>` (dokumen)
- `year=<tahun>`
- `per_page=15` (max 50)

## 8. Production Checklist

- [ ] `APP_ENV=production`, `APP_DEBUG=false`
- [ ] `composer install --optimize-autoloader --no-dev`
- [ ] `php artisan config:cache`
- [ ] `php artisan route:cache`
- [ ] `php artisan view:cache`
- [ ] HTTPS aktif, set `SESSION_SECURE_COOKIE=true`
- [ ] Set `CACHE_STORE=redis` untuk performa
- [ ] Set `QUEUE_CONNECTION=redis` + worker (`php artisan queue:work`)
- [ ] Install `setasign/fpdi tecnickcom/tcpdf` untuk watermark PDF real
- [ ] Install ClamAV untuk antivirus scan upload (`apt install clamav clamav-daemon`)
- [ ] Schedule `db:backup` harian
- [ ] Setup OAI-PMH harvester di SINTA/Garuda/Google Scholar
