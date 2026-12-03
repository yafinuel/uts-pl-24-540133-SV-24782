# PRD: Fitur Rencana Restock Produk (`restock_plans`)

## 1. Masalah
Pemilik Toko Yafi mengelola stok barang secara manual di halaman produk, namun belum memiliki daftar khusus untuk mencatat produk yang stoknya menipis beserta jumlah target pembelian ulang (*restock*). Akibatnya, pemilik toko berisiko lupa membeli barang yang hampir habis atau justru mencatat ulang produk yang stoknya masih aman dan sudah pernah direncanakan.

## 2. Penggunanya Siapa
- **Pemilik / Admin Toko (User Login)**: Satu-satunya aktor yang masuk ke sistem untuk menandai produk yang perlu di-*restock*, menentukan jumlah target pembelian, melihat daftar rencana *restock* aktif, dan menghapusnya setelah barang dibeli.

## 3. Out of Scope
- Pembuatan Purchase Order (PO) resmi, faktur, atau pengiriman email otomatis ke pemasok.
- Penambahan otomatis angka `target_qty` ke kolom `stock` produk saat item *restock* dihapus/selesai.
- Manajemen data pemasok (*supplier*), riwayat harga beli, atau laporan keuangan belanja.
- Notifikasi otomatis (*push notification*/alarm) saat stok produk turun di bawah batas tertentu.

## 4. Acceptance Criteria
1. **AC-1 (Sukses Tambah Rencana Restock)**: Admin terotentikasi dapat menambahkan produk dengan `stock < 10` dan `target_qty >= 1` ke daftar rencana restock, lalu menerima status `201 Created` beserta data rencana restock.
2. **AC-2 (Gagal - Aturan Bisnis Batas Stok Aman)**: Permintaan menambahkan produk yang stoknya masih mencukupi (`stock >= 10`) ditolak dengan status `422 Unprocessable Content`. *(Aturan bisnis: hanya barang menipis yang boleh masuk daftar belanja).*
3. **AC-3 (Gagal - Aturan Bisnis Kuota Maksimal 5 Item)**: Sistem membatasi maksimal **5 rencana restock aktif**. Permintaan penambahan produk ke-6 ditolak dengan status `422 Unprocessable Content`. *(Aturan bisnis: menjaga fokus belanja prioritas).*
4. **AC-4 (Gagal - Duplikasi & Input Tidak Valid)**: Penambahan produk yang sudah ada di daftar rencana restock atau pengiriman `target_qty <= 0` ditolak dengan status `422 Unprocessable Content`.
5. **AC-5 (Gagal - Produk Tidak Ditemukan & Hapus)**: Penambahan dengan `product_id` yang tidak terdaftar ditolak dengan `404 Not Found`. Penghapusan item rencana restock yang valid mengembalikan `200 OK`, sedangkan ID rencana yang tidak ada mengembalikan `404 Not Found`.
