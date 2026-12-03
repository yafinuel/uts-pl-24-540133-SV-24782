# Entity Relationship Diagram (ERD): Fitur Rencana Restock Produk

Dokumen ini mendefinisikan struktur tabel, kolom, tipe data, relasi, dan batasan (*constraint*) basis data untuk fitur **Rencana Restock Produk** pada aplikasi Toko Yafi.

## 1. Diagram Relasi

```mermaid
erDiagram
    users ||--o{ restock_plans : "membuat"
    products ||--o| restock_plans : "memiliki"

    users {
        bigint id PK
        string name
        string email UK
        string password
    }

    products {
        bigint id PK
        bigint category_id FK
        string sku UK
        string name
        int price
        int stock
    }

    restock_plans {
        bigint id PK
        bigint user_id FK
        bigint product_id FK,UK
        int target_qty
        string notes "nullable"
        timestamp created_at
        timestamp updated_at
    }
```

## 2. Spesifikasi Tabel `restock_plans`

| Kolom | Tipe Data | Constraint | Keterangan |
|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | `PRIMARY KEY`, `AUTO_INCREMENT` | Pengenal unik rencana restock |
| `user_id` | `BIGINT UNSIGNED` | `NOT NULL`, `FOREIGN KEY` | Mengacu ke `users.id` (`ON DELETE CASCADE`) |
| `product_id` | `BIGINT UNSIGNED` | `NOT NULL`, `UNIQUE`, `FOREIGN KEY` | Mengacu ke `products.id` (`ON DELETE CASCADE`) |
| `target_qty` | `INT UNSIGNED` | `NOT NULL` | Jumlah target unit yang akan dibeli (minimal 1) |
| `notes` | `VARCHAR(255)` | `NULLABLE` | Catatan opsional (misal nama pemasok/prioritas) |
| `created_at` | `TIMESTAMP` | `NULLABLE` | Waktu data dibuat |
| `updated_at` | `TIMESTAMP` | `NULLABLE` | Waktu data terakhir diperbarui |

## 3. Aturan yang Ditegakkan di Database

1. **Foreign Key (`user_id` & `product_id`)**: Menjamin setiap rencana restock selalu merujuk pada akun admin dan produk yang valid. Jika produk atau akun dihapus, data rencana restock terkait ikut terhapus (`ON DELETE CASCADE`).
2. **Unique (`product_id`)**: Mencegah satu produk yang sama didaftarkan lebih dari satu kali ke dalam daftar rencana restock aktif secara bersamaan.
3. **Not Null (`user_id`, `product_id`, `target_qty`)**: Memastikan tidak ada rencana restock tanpa pemilik, tanpa produk, atau tanpa jumlah target pembelian.
4. **Nullable (`notes`)**: Mengizinkan admin menyimpan rencana restock tanpa harus mengisi catatan tambahan.
