# Struktur Folder Project SIREDI

```
siredi.uml.ac.id/
├── 📁 app/
│   ├── 📁 Console/
│   │   └── 📁 Commands/
│   │       ├── BackupDatabase.php              # ✅ Auto-backup PostgreSQL
│   │       ├── SecurityGenerateChecksums.php
│   │       ├── SecurityVerifyIntegrity.php
│   │       └── SecurityLockFiles.php
│   │
│   ├── 📁 Enums/
│   │   ├── DocumentStatusEnum.php              # draft|submitted|published|archived|rejected
│   │   ├── RoleEnum.php
│   │   └── OaiVerbEnum.php                     # OAI-PMH verbs
│   │
│   ├── 📁 Helpers/
│   │   └── MenuHelper.php
│   │
│   ├── 📁 Http/
│   │   ├── 📁 Controllers/
│   │   │   ├── 📁 Admin/                       # Admin panel
│   │   │   │   ├── DashboardController.php     # ✅ Stats + charts
│   │   │   │   ├── DocumentController.php
│   │   │   │   ├── ApprovalController.php      # ✅ Approve/reject docs
│   │   │   │   ├── EbookController.php         # ✅ Manage ebooks
│   │   │   │   ├── EbookCategoryController.php # ✅
│   │   │   │   ├── LoanController.php          # ✅ Manage loans
│   │   │   │   ├── UserController.php
│   │   │   │   ├── AccessLogController.php
│   │   │   │   ├── CollectionController.php
│   │   │   │   ├── SubjectController.php
│   │   │   │   └── MenuController.php
│   │   │   │
│   │   │   ├── 📁 Api/
│   │   │   │   ├── OaiPmhController.php        # OAI-PMH endpoint
│   │   │   │   └── 📁 V1/
│   │   │   │       ├── EbookApiController.php     # ✅ REST API ebooks
│   │   │   │       └── DocumentApiController.php  # ✅ REST API docs
│   │   │   │
│   │   │   ├── 📁 Ebook/                       # ✅ E-Library public
│   │   │   │   ├── EbookController.php         # Browse, detail, favorite
│   │   │   │   ├── LoanController.php          # Borrow & return
│   │   │   │   └── ReaderController.php        # PDF.js reader
│   │   │   │
│   │   │   ├── DocumentController.php          # Repository public
│   │   │   ├── HomeController.php
│   │   │   ├── LoginController.php
│   │   │   ├── TwoFactorController.php
│   │   │   ├── UserProfileController.php
│   │   │   └── UserSettingsController.php
│   │   │
│   │   ├── 📁 Middleware/
│   │   │   ├── RoleCheck.php                   # 'role:admin,librarian' alias
│   │   │   ├── PermissionCheck.php
│   │   │   ├── LogActivity.php                 # ✅ Audit trail
│   │   │   ├── LogAccessActivity.php
│   │   │   ├── SecurityHeaders.php             # CSP, X-Frame-Options
│   │   │   ├── EnhancedSecurityHeaders.php
│   │   │   ├── XSSProtection.php
│   │   │   └── MonitorFileIntegrity.php
│   │   │
│   │   ├── 📁 Requests/
│   │   │   └── DocumentStoreRequest.php
│   │   │
│   │   └── Kernel.php
│   │
│   ├── 📁 Models/
│   │   ├── User.php                            # ✅ +nim, nip, faculty, study_program
│   │   ├── Document.php
│   │   ├── Category.php
│   │   ├── Subject.php
│   │   ├── Collection.php
│   │   ├── AccessLog.php
│   │   ├── Menu.php
│   │   ├── Ebook.php                           # ✅ NEW
│   │   ├── EbookCategory.php                   # ✅ NEW
│   │   ├── EbookLoan.php                       # ✅ NEW
│   │   ├── EbookFavorite.php                   # ✅ NEW
│   │   ├── ReadingHistory.php                  # ✅ NEW
│   │   ├── EbookShelf.php                      # ✅ NEW
│   │   ├── EbookShelfItem.php                  # ✅ NEW
│   │   └── ActivityLog.php                     # ✅ NEW
│   │
│   ├── 📁 Policies/
│   │   └── DocumentPolicy.php
│   │
│   ├── 📁 Providers/
│   │   └── AppServiceProvider.php
│   │
│   ├── 📁 Services/
│   │   ├── FileIntegrityService.php
│   │   ├── OaiPmhService.php
│   │   ├── QrCodeService.php                   # ✅ QR code per ebook
│   │   ├── WatermarkService.php                # ✅ PDF watermarking
│   │   └── FileValidatorService.php            # ✅ Anti-malware upload
│   │
│   └── 📁 Traits/
│       ├── HasDublinCore.php
│       └── HasOaiMetadata.php
│
├── 📁 bootstrap/
│   ├── app.php                                 # ✅ Middleware registered
│   ├── providers.php
│   └── cache/
│
├── 📁 config/
│   ├── app.php
│   ├── auth.php
│   ├── database.php                            # ✅ PostgreSQL active
│   ├── permission.php (Spatie)
│   ├── sanctum.php
│   └── ...
│
├── 📁 database/
│   ├── 📁 factories/
│   │   ├── UserFactory.php
│   │   ├── CategoryFactory.php
│   │   └── DocumentFactory.php
│   │
│   ├── 📁 migrations/
│   │   ├── 0001_01_01_000000_create_users_table.php
│   │   ├── 0001_01_01_000001_create_cache_table.php
│   │   ├── 0001_01_01_000002_create_jobs_table.php
│   │   ├── 2024_01_01_000005_add_custom_columns_to_users_table.php
│   │   ├── 2024_01_02_000000_create_categories_table.php
│   │   ├── 2024_01_03_000000_create_documents_table.php
│   │   ├── 2024_01_04_000000_create_access_logs_table.php
│   │   ├── 2026_05_21_142226_create_permission_tables.php
│   │   ├── 2026_05_21_142715_create_personal_access_tokens_table.php
│   │   ├── 2026_05_21_151059_create_menus_table.php
│   │   ├── 2026_05_22_053600_change_access_logs_action_to_string.php
│   │   ├── 2026_05_22_054000_create_collections_table.php
│   │   ├── 2026_05_22_054100_create_subjects_table.php
│   │   ├── 2026_05_22_054200_create_document_subject_table.php
│   │   ├── 2026_05_23_175534_add_collection_id_to_documents_table.php
│   │   ├── 2026_05_23_181139_fix_menu_route_names.php
│   │   ├── 2026_05_24_000001_add_fields_to_users_table.php          # ✅
│   │   ├── 2026_05_24_000002_add_fields_to_documents_table.php      # ✅
│   │   ├── 2026_05_24_000003_create_ebook_categories_table.php      # ✅
│   │   ├── 2026_05_24_000004_create_ebooks_table.php                # ✅
│   │   ├── 2026_05_24_000005_create_ebook_loans_table.php           # ✅
│   │   ├── 2026_05_24_000006_create_ebook_favorites_table.php       # ✅
│   │   ├── 2026_05_24_000007_create_reading_histories_table.php     # ✅
│   │   ├── 2026_05_24_000008_create_ebook_shelves_table.php         # ✅
│   │   └── 2026_05_24_000009_create_activity_logs_table.php         # ✅
│   │
│   └── 📁 seeders/
│       ├── DatabaseSeeder.php
│       ├── RoleAndPermissionSeeder.php         # ✅ admin|librarian|lecturer|mahasiswa|visitor
│       ├── MenuSeeder.php
│       ├── CollectionSeeder.php
│       ├── SubjectSeeder.php
│       └── EbookCategorySeeder.php             # ✅ 10 kategori default
│
├── 📁 docs/                                    # ✅ Documentation
│   ├── ERD.md                                  # Entity Relationship Diagram
│   └── STRUKTUR_PROJECT.md                     # File ini
│
├── 📁 public/
│   ├── index.php
│   ├── storage/                                # → storage/app/public
│   └── .htaccess
│
├── 📁 resources/
│   ├── 📁 css/
│   │   └── app.css
│   ├── 📁 js/
│   │   └── app.js
│   └── 📁 views/
│       ├── 📁 layouts/
│       │   ├── app.blade.php                   # ✅ Public Tailwind layout
│       │   └── admin.blade.php                 # ✅ Admin sidebar Tailwind
│       │
│       ├── 📁 admin/
│       │   ├── dashboard.blade.php             # ✅ Stats + Chart.js
│       │   ├── 📁 ebooks/
│       │   │   ├── index.blade.php             # ✅
│       │   │   ├── create.blade.php            # ✅
│       │   │   └── edit.blade.php              # ✅
│       │   ├── 📁 ebook-categories/
│       │   │   ├── index.blade.php             # ✅
│       │   │   ├── create.blade.php            # ✅
│       │   │   └── edit.blade.php              # ✅
│       │   ├── 📁 approvals/
│       │   │   ├── index.blade.php             # ✅
│       │   │   └── show.blade.php              # ✅
│       │   ├── 📁 loans/
│       │   │   └── index.blade.php             # ✅
│       │   ├── 📁 documents/
│       │   ├── 📁 users/
│       │   ├── 📁 collections/
│       │   ├── 📁 subjects/
│       │   ├── 📁 menus/
│       │   └── 📁 access-logs/
│       │
│       ├── 📁 ebooks/                          # ✅ Public e-library
│       │   ├── index.blade.php                 # Catalog with featured
│       │   ├── show.blade.php                  # Detail + favorite
│       │   ├── reader.blade.php                # PDF.js reader
│       │   ├── loans.blade.php                 # My loans
│       │   └── favorites.blade.php             # My favorites
│       │
│       ├── 📁 documents/
│       │   └── show.blade.php
│       ├── 📁 users/
│       ├── 📁 auth/
│       ├── 📁 errors/
│       ├── home.blade.php
│       ├── about.blade.php
│       └── welcome.blade.php
│
├── 📁 routes/
│   ├── web.php                                 # ✅ E-Library + Admin routes
│   ├── api.php                                 # ✅ REST API V1 + OAI-PMH
│   └── console.php
│
├── 📁 storage/
│   ├── 📁 app/
│   │   ├── 📁 public/
│   │   │   ├── ebook-covers/                   # Upload cover ebook
│   │   │   ├── ebook-qr/                       # QR code cache
│   │   │   ├── avatars/
│   │   │   └── documents/
│   │   ├── 📁 ebooks/                          # Raw PDF/EPUB files (private)
│   │   ├── 📁 watermarked/                     # Cache watermarked PDF
│   │   └── 📁 backups/                         # ✅ DB backup output
│   ├── 📁 framework/
│   └── 📁 logs/
│
├── 📁 tests/
├── 📁 vendor/                                  # Composer dependencies
├── .env                                        # ✅ DB_CONNECTION=pgsql
├── .env.example
├── .gitignore
├── artisan
├── composer.json
├── composer.lock
├── package.json
├── phpunit.xml
└── vite.config.js
```

## Legend
- ✅ = Baru dibuat / di-update untuk fitur ini
- 📁 = Direktori

## Convention
- **Controllers**: `App\Http\Controllers\<Group>\<Name>Controller`
- **Models**: PascalCase singular, FQCN di `App\Models\`
- **Migrations**: `YYYY_MM_DD_HHMMSS_action_table.php`
- **Views**: kebab-case folder, `feature/action.blade.php`
- **Routes**: dot-notation names (`admin.ebooks.index`)
- **Service classes**: `<Name>Service` di `App\Services\`
