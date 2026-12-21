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



Analisis yang ditemukan