# Soal Latihan: Konfirmasi Pendaftaran Email

## Studi Kasus
Buat proyek baru yang mengirimkan email konfirmasi pendaftaran melalui Gmail SMTP. Gunakan library `PHPMailer` untuk mengirim email notifikasi.

## Soal Utama
1. Buat halaman pendaftaran (`index.php`) dengan field:
   - Nama lengkap
   - Email
2. Buat skrip `send_confirmation.php` yang:
   - membaca data dari formulir
   - memvalidasi email
   - mengirim email konfirmasi dengan PHPMailer
3. Konfigurasi SMTP Google di `config.php` dengan:
   - host: `smtp.gmail.com`
   - port: `587`
   - secure: `tls`
   - username/password Gmail atau App Password
4. Tampilkan pesan sukses ketika email berhasil dikirim, dan pesan error jika gagal.

## Tantangan Tambahan
- Tambahkan validasi nama agar tidak kosong dan panjang minimal 3 karakter.
- Gunakan `$_SESSION` untuk menyimpan pesan notifikasi success/error.
- Buat body email HTML yang rapi dengan pesan konfirmasi dan nama pendaftar.
- Tambahkan log file untuk mencatat kegagalan pengiriman email.
- Buat fitur kirim salinan email ke admin (`CC` atau `BCC`).

## Pertanyaan Teori
1. Apa fungsi `isSMTP()` dalam PHPMailer?
2. Mengapa perlu menggunakan `filter_var($email, FILTER_VALIDATE_EMAIL)`?
3. Jelaskan perbedaan antara `SMTPAuth`, `SMTPSecure`, dan `Port`.
4. Bagaimana cara mengamankan password SMTP agar tidak tersimpan langsung di kode sumber?

## Langkah Pengerjaan
1. Salin `config.example.php` menjadi `config.php`.
2. Isi data SMTP dengan akun Gmail kamu.
3. Jalankan `composer install` di folder proyek.
4. Jalankan `php -S localhost:8000` lalu buka `http://localhost:8000/index.php`.
