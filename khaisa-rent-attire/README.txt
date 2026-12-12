KHAISA RENT ATTIRE — PHP NATIVE + MYSQL

CARA MENJALANKAN
1. Extract folder khaisa-rent-attire ke C:\xampp\htdocs\
2. Jalankan Apache dan MySQL dari XAMPP.
3. Buka http://localhost/phpmyadmin
4. Import file database.sql.
5. Pastikan config.php memakai username root dan password MySQL sesuai XAMPP.
6. Buka http://localhost/khaisa-rent-attire/

LOGIN ADMIN DEMO
Username: admin
Password: password

CATATAN PENTING
- Ganti nomor WhatsApp contoh 6281234567890 di functions.php dengan nomor admin yang sebenarnya.
- Ganti foto URL contoh dengan foto koleksi milik Khaisa.
- Sistem transaksi pada versi awal ini mendukung satu jenis outfit per transaksi; bisa dikembangkan menjadi multi-item/cart.
- Ketersediaan berdasarkan stok dasar. Untuk operasional nyata, perlu ditingkatkan dengan pengecekan bentrok tanggal sewa.
- Upload foto lokal, pembayaran gateway, export Excel/PDF, dan manajemen user lanjutan belum disertakan.
- Sebelum dipakai online, ganti password admin, aktifkan HTTPS, tambahkan CSRF protection, validasi upload, dan hardening keamanan.
