# CMS Fullstack — Take-home Demo Project

## Ringkasan Proyek
Proyek ini adalah Content Management System (CMS) fullstack production-ready yang mendukung content type dinamis, WYSIWYG editor, media upload, RBAC, versioning, publishing workflow, dan API publik. Proyek ini dibuat sebagai demonstrasi untuk tes take-home Fullstack CMS.

## Fitur Utama

### 1. Content Modeling & CRUD
- Mendukung definisi content type dinamis: pages, blog posts, custom types.
- Field minimal: string, rich text/markdown, number, boolean, datetime, relation.
- Admin UI untuk membuat content type dan entry (create/read/update/delete).
- API publik untuk content types dan entries.

### 2. Rich Editor & Media
- Editor WYSIWYG untuk membuat konten rich text dengan tinymce.
- Upload media (images/files) tersimpan di `storage/public` dan bisa diakses via URL publik.
- Resize/thumbnail otomatis untuk gambar (minimal).

### 3. Routing & URL
- Slug management otomatis.
- Custom permalink.
- Preview draft hanya untuk user authenticated.

### 4. Pengguna & RBAC
- Roles: Admin, Editor, Viewer.
- Permissions granular: create/edit/publish/delete.

### 5. Versioning & Audit
- Simpan riwayat versi konten.
- Audit log: siapa, kapan, ringkasan perubahan.
- Rollback ke versi sebelumnya.

### 6. Publishing Workflow & Scheduling
- Draft vs Published.
- Scheduling publish di masa mendatang.

### 7. API Publik
- REST API untuk content types & entries.
- Mendukung pagination, filtering, sorting, field selection.
- Endpoint dokumentasi tersedia di `/docs`.

### 8. Security
- Proteksi CSRF.
- Sanitasi input untuk mencegah XSS.
- Validasi upload file.
- Query parameterized untuk mencegah SQL Injection.
- Secrets dikelola via `.env` dan tidak di-commit ke repo.

### 9. Testing
- Unit tests untuk logika penting.
- Integration tests untuk API.
- Minimal 1 E2E test: login → buat post → publish → cek via API.

### 10. Deployment & Operasional
- Docker-ready: build image & jalankan via `docker-compose up`.
- Script migrasi database: `php artisan migrate --seed`.
- Health check endpoint: `GET /api/health`.

## Demo Accounts
| Role   | Email               | Password     |
|--------|-------------------|-------------|
| Admin  | admin@example.com  | password |
| Editor | editor@example.com | password |
| Viewer | viewer@example.com | password |

## Cara Menjalankan (Development)
1. Clone repository:  
   ```bash
   git clone https://github.com/elsanoviani/cms-project.git
   cd cms-project
   ```
2. Install dependencies:  
   ```bash
   composer install
   npm install && npm run dev
   ```
3. Buat file `.env` dari `.env.example` dan sesuaikan database.
4. Migrasi & seed database:  
   ```bash
    php artisan migrate
    php artisan db:seed
   ```
5. Jalankan server:  
   ```bash
   php artisan serve
   ```
6. Buka admin UI: `http://localhost:8000`.

## API Endpoints

### Admin (require login & role)
- `POST /api/login` → login user, dapat token Bearer.
- `GET /api/admin/content-types` → list content types.
- `POST /api/admin/content-types` → buat content type.
- `PUT /api/admin/content-types/{id}` → update content type.
- `DELETE /api/admin/content-types/{id}` → hapus content type.
- `POST /api/admin/content-types/{id}/fields` → buat field.
- `DELETE /api/admin/content-types/{id}/fields/{fieldId}` → hapus field.
- `GET /api/admin/content-types/{id}/entries` → list entries.
- `POST /api/admin/content-types/{id}/entries` → buat entry.
- `GET /api/admin/content-types/{id}/entries/{entryId}` → detail entry.
- `PUT /api/admin/content-types/{id}/entries/{entryId}` → update entry.
- `DELETE /api/admin/content-types/{id}/entries/{entryId}` → hapus entry.
- `POST /api/admin/content-types/{id}/entries/{entryId}/rollback/{version}` → rollback entry.
- `POST /api/admin/upload` → upload file.

### Public API (tanpa login)
- `GET /api/content/{typeSlug}` → list entries publik.
- `GET /api/content/{typeSlug}/{slug}` → detail entry publik.

## Testing
- Unit & integration tests:  
  ```bash
  php artisan test
  ```
- E2E test flow: login → buat content → publish → cek via API.

## Deployment
- Docker build & run:  
  ```bash
  docker-compose up --build
  ```
- Backup database: `php artisan db:backup`
- Restore database: `php artisan db:restore`

## Observability
- Structured logging JSON.
- Metrics: request count, latencies.
- Health check: `/api/health`.

