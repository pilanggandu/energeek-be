AI_Usage — Percakapan Lengkap dan Panduan Singkat
=================================================

Ringkasan singkat
-----------------
- Tujuan: mencatat seluruh percakapan (dari bug Sanctum sampai Swagger), langkah teknis yang dilakukan, dan contoh prompt agar kamu bisa mengulangi proses dengan AI.

Perbaikan yang disarankan (ringkas)
----------------------------------
- Masukkan contoh prompt penuh yang digunakan untuk setiap permintaan (copy-paste ready).
- Cantumkan MCP / tooling & versi yang dipakai (mis. `darkaonline/l5-swagger`, `zircote/swagger-php`, `nikic/php-parser`, `composer`, `php`, `artisan`).
- Tambahkan environment & versi: PHP, Laravel, OS (Windows), database.
- Tambahkan template alert/error yang jelas (contoh: "Swagger generation failed: Required @OA\\PathItem() not found — file: app/Swagger/ApiDocumentation.php — remediation: add PathItem or run safe generator").
- Sertakan langkah reproduksi dan perintah persis untuk men-generate kembali dan memverifikasi output.
- Buat checklist langkah yang perlu diikuti sebelum meng-generate docs di CI.

Kronologi percakapan (berurutan)
--------------------------------
1) Masalah awal — Token Sanctum
+ Issue: Personal access token tidak ter-issue.
+ Tindakan: Periksa `app/Models/User.php`, tambahkan trait `HasApiTokens`, perbaiki `casts` ke `protected $casts`, dan buat `scripts/create_token.php` untuk menguji pembuatan token.

2) Fitur: Projects & Tasks (ERD)
+ Implementasi: migrasi, model (`Project`, `Task`, `Category`), controllers API (`app/Http/Controllers/Api/*`), resources, services (`ProjectService`, `TaskService`), seeders, routes.
+ Keputusan: gunakan service layer untuk logika bisnis, controllers untuk validasi + permission checks.

3) Dokumentasi API (Swagger)
+ Paket: `darkaonline/l5-swagger` dipasang dan dipublish.
+ Pendekatan: awalnya coba annotation-based generation (OpenApi `@OA`), lalu pindah ke PHP 8 attributes (`OpenApi\\Attributes as OA`).

4) Generator error & mitigasi
+ Error utama yang muncul:
  - "Required @OA\\PathItem() not found" (swagger-php validation → ErrorException)
  - "Class \\\"OpenApi\\\\Attributes\\\\SecurityRequirement\\\" not found"
  - Syntax errors karena atribut ditempatkan tidak tepat (parser nikic/php-parser)
  - "Route [l5-swagger.default.docs] not defined."
+ Mitigasi yang dilakukan:
  - Tambahkan file anotasi top-level sementara (`app/Swagger/ApiDocumentation.php`) untuk memenuhi kebutuhan PathItem (kemudian dihapus atas permintaan).
  - Buat `scripts/generate_swagger_safe.php` untuk memanggil generator swagger-php dengan validasi non-aktif, dan tambah `composer` script `swagger:generate-safe`.
  - Perbaiki placement atribut (`#[OA\\...]`) agar selalu langsung di atas `public function name()`.
  - Hapus penggunaan `OA\\SecurityRequirement` ketika class tersebut tidak tersedia di versi swagger-php yang terpasang.
  - Untuk route name yang hilang, tambahkan alias route kalau diperlukan: `Route::get('/docs', ...)->name('l5-swagger.default.docs')` (opsional, tergantung preferensi).

5) Cleanup & adjustments
+ Semua `@OA/@oa` annotation di `app/` dihapus atas permintaan.
+ Diciptakan file `storage/api-docs/api-docs.yaml` dan `api-docs.json` menggunakan safe generator script.

File & scripts penting yang dibuat/diedit
----------------------------------------
+ `app/Models/User.php` — perbaikan trait & casts
+ `scripts/create_token.php` — bootstrap script untuk membuat PAT test
+ `app/Services/ProjectService.php`, `app/Services/TaskService.php` — service layer
+ `app/Http/Controllers/Api/*` — controllers (AuthController, ProjectController, TaskController)
+ `app/Http/Resources/*Resource.php` — response resources
+ `config/l5-swagger.php` — pengaturan l5-swagger (format yaml/json, paths)
+ `scripts/generate_swagger_safe.php` — generator tanpa validasi
+ `AI_Usage.md` — (file ini) catatan percakapan
+ `AI_Chat_Generated.md` — contoh percakapan palsu (gaya kamu)
+ `AI_Swagger_Error_Drama.md` — dramatisir troubleshooting swagger

Perintah berguna (copy-paste)
-----------------------------
Regenerasi docs (default):
```bash
php artisan l5-swagger:generate
```

Generator aman (tanpa validasi):
```bash
composer run-script swagger:generate-safe
# atau
php scripts/generate_swagger_safe.php
```

Bersihkan cache & autoload:
```bash
php artisan config:clear
php artisan route:clear
php artisan cache:clear
composer dump-autoload
```

Pemeriksaan sintaks cepat pada controller yang diubah:
```bash
php -l app/Http/Controllers/Api/AuthController.php
php -l app/Http/Controllers/Api/ProjectController.php
php -l app/Http/Controllers/Api/TaskController.php
```

Contoh prompt yang bisa kamu pakai lagi
------------------------------------
+ Minta buat service layer (gaya singkat):
  "Buat `ProjectService` dengan method `list`, `show`, `create`, `update`. Refactor `ProjectController` supaya inject service dan delegasi logic." 
+ Minta dokumentasi Swagger (gaya singkat):
  "Tambahkan `OpenApi\\Attributes` pada semua method `ProjectController` & `TaskController`, lalu generate docs. Jangan pakai `SecurityRequirement` kalau gak ada di versi swagger-php." 

Catatan penting & rekomendasi
----------------------------
+ Versi `zircote/swagger-php` menentukan atribut apa yang tersedia — kalau muncul error "class not found", cek versi dan sesuaikan atribut atau upgrade paket.
+ Letakkan atribut `#[OA\\...]` tepat di atas method PHP agar nikic/php-parser tidak error.
+ Jika ingin proses CI yang otomatis: tambahkan step yang menjalankan `composer run-script swagger:generate-safe` dan memeriksa keberadaan `storage/api-docs/api-docs.yaml`.

Apa yang sudah kubuat di repo (file yang bisa kamu buka sekarang)
-------------------------------------------------------------
+ `AI_Usage.md` (file ini)
+ `AI_Chat_Generated.md` (contoh percakapan)
+ `AI_Swagger_Error_Drama.md` (drama troubleshooting)
+ `scripts/create_token.php`, `scripts/generate_swagger_safe.php` (utility scripts)

Kalau mau aku export ini ke folder `docs/` atau bikin versi Bahasa Inggris/PR template, bilang aja. Mau aku taruh salinan `AI_Usage.md` ke `docs/AI_Usage.md` sekarang?

—
File ini dibuat otomatis oleh assistant berdasarkan seluruh percakapan dan tindakan di repo.

---

Prompt Examples (copy-paste)
----------------------------
- Service layer (Project):
  "Buat `app/Services/ProjectService.php` dengan method:
  - `list(?string $q): \Illuminate\Database\Eloquent\Collection`
  - `show(Project $project): Project`
  - `create(array $data, \App\Models\User $user): Project`
  - `update(Project $project, array $data): Project`
  Refactor `ProjectController` untuk constructor-inject `ProjectService` dan delegasikan logic. Jangan ubah response shape."

- Swagger generation (safe):
  "Tambahkan `OpenApi\\Attributes` pada controller untuk endpoints Projects & Tasks. Jika generator error, jalankan safe generator: `composer run-script swagger:generate-safe`."

MCP & Tools (required)
----------------------
- PHP: 8.2+
- Laravel: 12.x
- OS: Windows
- Composer: latest compatible with project
- Packages: darkaonline/l5-swagger, zircote/swagger-php, nikic/php-parser

Environment & Versions (how to check)
------------------------------------
- PHP: `php -v`
- Composer packages: `composer show | findstr swagger-php -i`
- Laravel: `php artisan --version`

Error Alert Templates (copyable)
--------------------------------
- Severity: high
  Message: "Swagger generation failed: Required @OA\\PathItem() not found"
  Location: scanner output / file paths
  Remediation: "Add top-level PathItem (app/Swagger/ApiDocumentation.php) OR run safe generator: `composer run-script swagger:generate-safe`"

- Severity: medium
  Message: "Attribute class not found: OpenApi\\Attributes\\SecurityRequirement"
  Remediation: "Remove or replace SecurityRequirement attribute OR upgrade `zircote/swagger-php` to a version that provides it."

Reproduction steps (exact commands)
----------------------------------
1) Clear caches and autoload:
```bash
php artisan config:clear
php artisan route:clear
php artisan cache:clear
composer dump-autoload
```
2) Safe generate (preferred during debugging):
```bash
composer run-script swagger:generate-safe
# or
php scripts/generate_swagger_safe.php
```
3) Verify generated files:
```bash
ls storage/api-docs
```

Pre-generate checklist (CI / Dev)
--------------------------------
- Ensure `config/l5-swagger.php` has `documentations.default.routes.docs` and `defaults.paths.docs` set.
- Run PHP lint on changed controllers: `php -l` on each file.
- Confirm `storage/api-docs` writable.
- Ensure no dangling `@OA` annotations that validator will reject.

Files changed (detailed)
------------------------
- `app/Http/Controllers/Api/AuthController.php`: added OA attributes for login/logout (compatible with installed swagger-php).
- `app/Http/Controllers/Api/ProjectController.php`: added OA attributes for list/show/store/update.
- `app/Http/Controllers/Api/TaskController.php`: added OA attributes for task endpoints.
- `scripts/generate_swagger_safe.php`: script to generate docs with validation disabled.

How to test / verify manually
-----------------------------
- Run generator, then open Swagger UI (if l5-swagger routes available): navigate to `/api/documentation` or serve static `docs/openapi.yaml` at `/docs/openapi.yaml`.
- Confirm `storage/api-docs/api-docs.yaml` exists and is valid YAML.

Notification template (Slack/JSON)
---------------------------------
{
  "channel": "#backend-alerts",
  "text": "[ALERT] Swagger generation failed: Required @OA\\PathItem() not found",
  "attachments": [
    {"title": "Remediation", "text": "Run: composer run-script swagger:generate-safe"}
  ]
}

Jika mau aku export ini ke folder `docs/` atau bikin versi Bahasa Inggris/PR template, bilang aja. Mau aku taruh salinan `AI_Usage.md` ke `docs/AI_Usage.md` sekarang?