# Latihan PHPMailer - Konfirmasi Pendaftaran Email

Proyek ini adalah latihan membuat aplikasi konfirmasi pendaftaran. Secara default, skrip akan memproses konfirmasi secara lokal tanpa mengirim email ke layanan eksternal.

## Tujuan
- Buat studi kasus mengirim konfirmasi pendaftaran
- Tampilkan proses lokal tanpa perlu mengisi kredensial SMTP
- Simpan preview email di `local_emails.log` untuk pemeriksaan

## Isi proyek
- `index.php` - formulir pendaftaran sederhana
- `send_confirmation.php` - skrip pengiriman email konfirmasi
- `config.example.php` - contoh konfigurasi SMTP Gmail
- `composer.json` - deklarasi dependensi `PHPMailer`
- `soal_latihan.md` - daftar soal dan tantangan latihan

## Langkah instalasi
1. Buka folder proyek
2. Jalankan `composer install` (jika ingin memakai SMTP nyata)
3. Jalankan server lokal dengan `php -S localhost:8000`
4. Buka `http://localhost:8000/index.php`

> Catatan: Jika Anda tidak ingin menggunakan SMTP, cukup jalankan proyek tanpa membuat `config.php` dan skrip akan menggunakan mode lokal.

## Catatan penting
- Gunakan App Password pada akun Google jika 2FA aktif.
- Jangan menyimpan password langsung di repositori publik.
- Gunakan protokol TLS pada port `587` untuk keamanan.
