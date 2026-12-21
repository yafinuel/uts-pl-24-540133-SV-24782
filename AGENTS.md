# Soal
Di Tugas 9 kalian memeriksa repo dan image dari dalam. Sekarang aplikasi
UTS kalian yang sedang berjalan diuji dari luar, seperti yang dilihat
penyerang lewat browser, memakai OWASP ZAP. Pahami temuannya, perbaiki
yang penting, lalu buktikan perbaikannya dengan scan ulang.

1. Jalankan aplikasi Laravel + Vue kalian dengan docker compose up di
laptop sendiri. Pastikan frontend dan API bisa dibuka di browser.

2. Scan pertama dengan ZAP Baseline Scan lewat Docker:

docker run --rm -v "$(pwd)":/zap/wrk/:rw -t \
ghcr.io/zaproxy/zaproxy:stable zap-baseline.py \
-t http://host.docker.internal:8080 -r zap-sebelum.html -I

Ganti 8080 dengan port frontend kalian. Dari dalam container ZAP,
localhost menunjuk ke container itu sendiri, jadi pakai
host.docker.internal.

3. Kelompokkan alert menurut risikonya (High, Medium, Low,
Informational). Pilih minimal tiga alert dan jelaskan dengan kata-kata
sendiri: apa artinya, bagaimana bisa disalahgunakan di aplikasi
kalian, dan seberapa penting untuk diperbaiki.

4. Perbaiki minimal dua temuan di kode atau konfigurasi, misalnya
menambahkan header keamanan dan menyembunyikan versi server di
konfigurasi Nginx. Commit perbaikannya.

5. Build ulang, scan lagi dengan perintah yang sama, simpan sebagai
zap-sesudah.html. Bandingkan jumlah dan jenis alert sebelum dan
sesudah.

6. Tulis laporan: tabel temuan sebelum dan sesudah, perbaikan beserta
tautan commit-nya, dan temuan yang sengaja dibiarkan beserta
alasannya.

DIKUMPULKAN
• zap-sebelum.html dan zap-sesudah.html
• Tautan repository (perbaikan sudah ter-commit)
• Laporan PDF Tugas10_NIM_Nama.pdf (WAJIB, tanpa laporan tidak dinilai),
berisi analisis, tabel sebelum-sesudah, screenshot terminal saat scan,
dan halaman Summary of Alerts dari kedua laporan.

PENILAIAN
20 scan berjalan pada aplikasi sendiri · 30 analisis temuan · 25
perbaikan nyata · 15 perbandingan sebelum dan sesudah · 10 mutu laporan

TIPS
Hampir tidak ada temuan? Kemungkinan ZAP tidak sampai ke aplikasi
kalian; cek alamat target di zap-sebelum.html. Di Linux tambahkan
--add-host=host.docker.internal:host-gateway pada docker run. Bingung
memilih yang diperbaiki? Mulai dari alert Medium dan header keamanan
yang hilang, biasanya cukup diubah di konfigurasi Nginx.

# sumber
- Path laporan (tidak perlu di cek semua file): "D:\yafi\Documents D\Semester5\konstruksi-evolusi-pl\laprak\tugas10"
- Path gambar laporan (wajib cek): "D:\yafi\Documents D\Semester5\konstruksi-evolusi-pl\laprak\tugas10\resource"
- Path file yang harus kamu lihat juga (wajib cek): D:\yafi\Documents D\Semester5\konstruksi-evolusi-pl\laprak\tugas10\prompt.txt

# Langkah pengerjaan
1. Sebisa mungkin lakukan commit ke git perlangkah

# analisis
Ketika mengerjakan kalau ada analisis yang perlu ditulis ke laporan, tolong masukkan kebawah ini. Kalau ada screenshoot tolong langsung masukkan ke path gambar laporan

Analisis yang ditemukan:
1. **Pengelompokan Alert Scan Sebelum (`zap-sebelum.html` — Total 9 URLs, 11 jenis alert di Summary of Alerts)**:
   - **High (1)**: `nginx Version with Known Vulnerabilities` [20020] (x1)
   - **Medium (2)**: `Content Security Policy (CSP) Header Not Set` [10038] (x3), `Missing Anti-clickjacking Header` [10020] (x3)
   - **Low (6)**: `X-Content-Type-Options Header Missing` [10021] (x5), `Server Leaks Version Information via "Server" HTTP Response Header Field` [10036] (x5), `Permissions Policy Header Not Set` [10063] (x5), `Cross-Origin-Embedder-Policy Header Missing or Invalid` [90004] (x3), `Cross-Origin-Opener-Policy Header Missing or Invalid` [90004] (x3), `Cross-Origin-Resource-Policy Header Missing or Invalid` [90004] (x5)
   - **Informational (2)**: `Storable and Cacheable Content` [10049] (x5), `Modern Web Application` [10109] (x3)
2. **Analisis Minimal 3 Alert Utama**:
   - **`nginx Version with Known Vulnerabilities` [20020] (High) & `Server Leaks Version Information` [10036] (Low)**: Header `Server` default dari Nginx membocorkan versi spesifik (`nginx/1.28.x`). Penyerang dapat mencocokkan versi tersebut dengan database CVE untuk mencari celah yang diketahui pada web server. Penting diperbaiki karena mudah dieksploitasi untuk reconnaissance dan cukup diatasi dengan `server_tokens off;`.
   - **`Content Security Policy (CSP) Header Not Set` [10038] (Medium)**: Tidak adanya header `Content-Security-Policy` membuat browser mengizinkan eksekusi script/resource dari mana saja jika terjadi celah XSS di aplikasi Vue/Laravel. Penting diperbaiki sebagai pertahanan berlapis (defense-in-depth) terhadap injeksi script dan pencurian token/sesi pengguna.
   - **`Missing Anti-clickjacking Header` [10020] (Medium)**: Halaman aplikasi dapat disematkan di dalam `<iframe>` pada situs berbahaya milik penyerang. Di aplikasi Toko Yafi, penyerang dapat menipu pengguna (termasuk admin) agar mengklik tombol tersembunyi (clickjacking), misalnya untuk mengubah data produk atau transaksi. Penting diperbaiki dengan `X-Frame-Options "SAMEORIGIN"` dan `frame-ancestors 'self'` pada CSP.
3. **Perbaikan yang Dilakukan (`frontend/nginx.conf`)**:
   - Menambahkan `server_tokens off;` untuk menyembunyikan versi Nginx pada header `Server`.
   - Menambahkan header keamanan `X-Frame-Options "SAMEORIGIN"`, `X-Content-Type-Options "nosniff"`, `Referrer-Policy "strict-origin-when-cross-origin"`, `Permissions-Policy`, `Cross-Origin-Opener-Policy "same-origin"`, `Cross-Origin-Resource-Policy "same-origin"`, dan `Content-Security-Policy` (mengizinkan Google Fonts yang dipakai di `main.css` sekaligus membatasi sumber script/connect ke `'self'`).
4. **Temuan yang Sengaja Dibiarkan**:
   - `Cross-Origin-Embedder-Policy Header Missing or Invalid` [90004] (Low): Sengaja tidak dipaksakan `require-corp` karena `main.css` memuat font eksternal dari Google Fonts (`fonts.googleapis.com` / `fonts.gstatic.com`), yang bisa terblokir jika COEP ketat diaktifkan.
   - `Storable and Cacheable Content` [10049] & `Modern Web Application` [10109] (Informational): Merupakan informasi wajar untuk SPA Vue dan aset publik statis (CSS, JS, favicon).

Langkah yang harus dilakukan secara manual oleh manusia (kosongkan bila tidak ada yang perlu dilakukan jangan ngarang sendiri):
1. Build ulang dan jalankan container: `docker compose up -d --build`, lalu pastikan `http://localhost:8080` dan API tetap berjalan normal di browser.
2. Commit dan push perubahan `frontend/nginx.conf` ke repository GitHub (`git add frontend/nginx.conf`, `git commit`, `git push`).
3. Jalankan scan ulang ZAP untuk menghasilkan `zap-sesudah.html`:
   `docker run --rm --network uts-pl-24-540133-sv-24782_default -v "${PWD}:/zap/wrk/:rw" -t ghcr.io/zaproxy/zaproxy:stable zap-baseline.py -t http://frontend:8080 -r zap-sesudah.html -I`
4. Ambil screenshot terminal saat scan sesudah dan halaman Summary of Alerts dari `zap-sesudah.html`, lalu simpan ke `D:\yafi\Documents D\Semester5\konstruksi-evolusi-pl\laprak\tugas10\resource`.