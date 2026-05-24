# ERD - Entity Relationship Diagram

**SIREDI** - Sistem Informasi Repositori Digital & E-Library
Universitas Muhammadiyah Lampung

---

## 1. Diagram (Mermaid)

```mermaid
erDiagram
    USERS ||--o{ DOCUMENTS              : "upload"
    USERS ||--o{ EBOOKS                 : "upload"
    USERS ||--o{ EBOOK_LOANS            : "borrows"
    USERS ||--o{ EBOOK_FAVORITES        : "favorites"
    USERS ||--o{ READING_HISTORIES      : "reads"
    USERS ||--o{ EBOOK_SHELVES          : "owns"
    USERS ||--o{ ACTIVITY_LOGS          : "performs"
    USERS ||--o{ ACCESS_LOGS            : "generates"
    USERS }o--o{ ROLES                  : "via model_has_roles"

    CATEGORIES ||--o{ DOCUMENTS         : "classifies"
    SUBJECTS }o--o{ DOCUMENTS           : "via document_subject"
    COLLECTIONS ||--o{ DOCUMENTS        : "contains"

    EBOOK_CATEGORIES ||--o{ EBOOKS      : "classifies"
    EBOOK_CATEGORIES ||--o{ EBOOK_CATEGORIES : "parent"

    EBOOKS ||--o{ EBOOK_LOANS           : "borrowed in"
    EBOOKS ||--o{ EBOOK_FAVORITES       : "favorited"
    EBOOKS ||--o{ READING_HISTORIES     : "tracked"
    EBOOKS }o--o{ EBOOK_SHELVES         : "via ebook_shelf_items"

    DOCUMENTS ||--o{ ACCESS_LOGS        : "accessed"
    USERS ||--o{ DOCUMENTS              : "approves"

    USERS {
        bigint  id PK
        string  name
        string  email UK
        string  password
        string  phone
        string  role          "admin|librarian|lecturer|mahasiswa|visitor"
        string  nim           "NIM mahasiswa"
        string  nip           "NIP dosen/pegawai"
        string  faculty
        string  study_program
        string  avatar
        text    bio
        bool    is_active
        bool    two_factor_enabled
        string  two_factor_secret
        timestamp last_login_at
        string  last_login_ip
        timestamp created_at
        timestamp updated_at
        timestamp deleted_at
    }

    DOCUMENTS {
        bigint  id PK
        uuid    uuid UK
        bigint  user_id FK
        bigint  category_id FK
        string  title
        string  slug UK
        text    abstract
        text    description
        string  authors
        string  keywords
        smallint publication_year
        string  language
        string  type
        string  doc_type      "skripsi|tesis|disertasi|jurnal|laporan"
        string  supervisor    "dosen pembimbing"
        string  study_program
        string  faculty
        string  file_name
        string  file_type
        bigint  file_size
        string  file_hash UK  "SHA-256"
        string  cover_image
        string  status        "draft|submitted|published|archived|rejected"
        bigint  approved_by FK
        timestamp approved_at
        text    rejection_reason
        int     view_count
        int     download_count
        string  rights
        string  isbn_doi
        timestamp published_at
        timestamp created_at
        timestamp updated_at
        timestamp deleted_at
    }

    EBOOK_CATEGORIES {
        bigint  id PK
        bigint  parent_id FK
        string  name
        string  slug UK
        text    description
        string  icon
        string  color
        bool    is_active
        smallint order
        timestamp created_at
        timestamp updated_at
    }

    EBOOKS {
        bigint  id PK
        uuid    uuid UK
        bigint  user_id FK
        bigint  category_id FK
        string  title
        string  slug UK
        string  author
        string  publisher
        string  isbn UK
        smallint publication_year
        string  language
        text    description
        string  cover_image
        string  file_name
        string  file_type     "pdf|epub"
        bigint  file_size
        string  file_hash UK
        smallint total_pages
        string  qr_code
        bool    watermark_enabled
        bool    is_active
        bool    is_featured
        bool    allow_download
        bool    require_loan
        smallint loan_duration_days
        int     view_count
        int     download_count
        int     loan_count
        string  status
        timestamp created_at
        timestamp updated_at
        timestamp deleted_at
    }

    EBOOK_LOANS {
        bigint  id PK
        bigint  user_id FK
        bigint  ebook_id FK
        timestamp borrowed_at
        timestamp due_date
        timestamp returned_at
        string  status        "active|returned|overdue|cancelled"
        string  loan_code UK
        text    notes
        bigint  approved_by FK
        timestamp approved_at
        timestamp created_at
        timestamp updated_at
    }

    EBOOK_FAVORITES {
        bigint  id PK
        bigint  user_id FK
        bigint  ebook_id FK
        timestamp created_at
        timestamp updated_at
    }

    READING_HISTORIES {
        bigint  id PK
        bigint  user_id FK
        bigint  ebook_id FK
        smallint last_page
        smallint progress_percent
        timestamp last_read_at
        int     total_read_seconds
        timestamp created_at
        timestamp updated_at
    }

    EBOOK_SHELVES {
        bigint  id PK
        bigint  user_id FK
        string  name
        text    description
        string  color
        bool    is_public
        timestamp created_at
        timestamp updated_at
    }

    ACTIVITY_LOGS {
        bigint  id PK
        bigint  user_id FK
        string  action       "login|logout|upload|download|view|approve|reject|borrow|return"
        string  subject_type
        bigint  subject_id
        text    description
        string  ip_address
        text    user_agent
        json    properties
        timestamp created_at
    }
```

---

## 2. Tabel Database (Lengkap)

### Repository Module
| Tabel | Deskripsi |
|---|---|
| `users` | Pengguna sistem dengan 5 role |
| `documents` | Karya ilmiah (skripsi/tesis/disertasi/jurnal) |
| `categories` | Kategori dokumen |
| `subjects` | Subject Heading (Dublin Core) |
| `document_subject` | Pivot many-to-many |
| `collections` | Koleksi/sub-pustaka |
| `access_logs` | Log akses dokumen |

### E-Library Module
| Tabel | Deskripsi |
|---|---|
| `ebook_categories` | Kategori e-book (nested supported) |
| `ebooks` | Koleksi e-book PDF/EPUB |
| `ebook_loans` | Peminjaman e-book |
| `ebook_favorites` | Daftar favorit user |
| `reading_histories` | Riwayat baca + progress |
| `ebook_shelves` | Rak buku digital user |
| `ebook_shelf_items` | Pivot rak ↔ ebook |

### Security & Auth
| Tabel | Deskripsi |
|---|---|
| `personal_access_tokens` | Sanctum API tokens |
| `permissions` / `roles` | Spatie permission |
| `model_has_permissions` / `model_has_roles` / `role_has_permissions` | Pivot Spatie |
| `activity_logs` | Audit trail global |
| `sessions` | DB session driver |

### System
| Tabel | Deskripsi |
|---|---|
| `cache` / `cache_locks` | Database cache (saat aktif) |
| `jobs` / `failed_jobs` / `job_batches` | Queue jobs |
| `password_reset_tokens` | Reset password |
| `migrations` | History migrasi |
| `menus` | Dynamic navigation menus |

**Total: 22+ tabel**

---

## 3. Hubungan Penting

### Repository Workflow
1. **Mahasiswa/Dosen** upload **Document** → status `submitted`
2. **Librarian/Admin** review via `admin.approvals.*`
3. Approve → status `published` + `approved_by` + `published_at` di-set
4. Reject → status `rejected` + `rejection_reason`
5. **OAI-PMH** harvest endpoint `/api/oai` (public)

### E-Library Workflow
1. **Admin** upload **Ebook** dengan cover, watermark, durasi pinjam
2. **User** klik "Pinjam" → buat `EbookLoan` (status active, due_date = now+N)
3. User akses Reader (PDF.js) — `ReaderController` cek loan
4. Progress tersimpan otomatis di `reading_histories`
5. Loan otomatis jadi `overdue` jika lewat `due_date`
6. User klik "Kembalikan" → status `returned`

---

## 4. Relationship Cardinality

```
User       1 ─── N  Document
User       1 ─── N  Ebook
User       1 ─── N  EbookLoan
User       N ─── M  Role (via Spatie)

Ebook      1 ─── N  EbookLoan
Ebook      1 ─── N  ReadingHistory
Ebook      N ─── M  EbookShelf

Document   N ─── 1  Category
Document   N ─── M  Subject
Document   N ─── 1  Collection
```
