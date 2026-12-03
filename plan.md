# Rencana Implementasi (`plan.md`): Fitur Rencana Restock Produk

Setiap langkah di bawah ini bersifat independen untuk diverifikasi (selesai atau gagal) dan direalisasikan ke dalam **satu commit Git** secara berurutan.

## Langkah 1 — Dokumen Spesifikasi & Kontrak API
- **Artefak**: `PRD.md`, `erd.md`, `openapi.yaml`, `plan.md`, serta arsip PRD lama di `old_docs/PRD.md`.
- **Kriteria Selesai**: Seluruh dokumen spesifikasi tersedia di repositori, `PRD.md` memuat 4 bagian wajib maksimal 1 halaman, `erd.md` mendefinisikan relasi dan *constraint*, dan `openapi.yaml` mendefinisikan kontrak endpoint beserta status sukses dan error.
- **Target Commit**: `docs(spec): tambahkan PRD, ERD, kontrak OpenAPI, dan plan`

## Langkah 2 — Migrasi Tabel dan Model `RestockPlan`
- **Artefak**: File migrasi `backend/database/migrations/*_create_restock_plans_table.php` dan model `backend/app/Models/RestockPlan.php` (beserta relasi ke `User` dan `Product`).
- **Kriteria Selesai**: Perintah `php artisan migrate` berjalan tanpa error di database uji/lokal dan skema tabel `restock_plans` memiliki *foreign key* (`user_id`, `product_id`), *unique* (`product_id`), serta `notes` yang *nullable*.
- **Target Commit**: `feat(db): tambahkan migrasi dan model RestockPlan beserta constraint database`

## Langkah 3 — Penulisan Tes Fitur Terlebih Dahulu (TDD Red)
- **Artefak**: `backend/tests/Feature/RestockPlanTest.php` yang menguji seluruh *acceptance criteria* (AC-1 sampai AC-5, termasuk penolakan `422` untuk stok `>= 10` dan batas kuota 5 item).
- **Kriteria Selesai**: File tes ter-commit sebelum kode implementasi dibuat, dan eksekusi `php artisan test --filter=RestockPlanTest` menghasilkan status **FAIL (merah)** karena endpoint dan controller belum ada.
- **Target Commit**: `test(restock): tambahkan feature test rencana restock sesuai acceptance criteria`

## Langkah 4 — Implementasi Backend Endpoint & Logika Bisnis (TDD Green)
- **Artefak**: `backend/app/Http/Controllers/RestockPlanController.php` dan pendaftaran route `restock-plans` di `backend/routes/api.php`.
- **Kriteria Selesai**: Eksekusi `php artisan test --filter=RestockPlanTest` (serta seluruh test suite `php artisan test`) berubah menjadi **PASS (hijau)** tanpa mengubah berkas tes pada Langkah 3.
- **Target Commit**: `feat(backend): implementasi endpoint dan aturan bisnis rencana restock`

## Langkah 5 — Integrasi Antarmuka Frontend & Verifikasi Docker Compose
- **Artefak**: Pembaruan `frontend/src/types.ts`, `frontend/src/lib/api.ts`, `frontend/src/router/index.ts`, `frontend/src/components/AppLayout.vue`, `frontend/src/views/ProductsView.vue`, serta penambahan halaman `frontend/src/views/RestockPlansView.vue` dan dialog `frontend/src/components/RestockPlanDialog.vue`.
- **Kriteria Selesai**: Seluruh layanan berjalan melalui `docker compose up -d --build`, build frontend (`npm run build`) berhasil tanpa error, dan fitur tambah/lihat/hapus rencana restock bekerja langsung dari browser.
- **Target Commit**: `feat(frontend): tambahkan antarmuka rencana restock pada aplikasi web`
