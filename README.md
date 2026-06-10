# Implementasi PHPMailer dengan SMTP Google

Proyek ini merupakan implementasi pengiriman email berbasis web menggunakan form HTML/PHP dan library **PHPMailer** via server SMTP Google (Gmail). 

## Hasil Output

Berikut adalah tangkapan layar dari pesan yang berhasil diterima di kotak masuk (inbox) tujuan:

![Output Email](output/OutputEmail.png)

## Persyaratan Sistem

Sebelum menjalankan proyek ini, pastikan sistem Anda memiliki:
- PHP Web Server (XAMPP / Laragon / dsb)
- Composer
- Akun Google dengan fitur 2-Step Verification dan App Password yang sudah aktif.

## Cara Instalasi dan Penggunaan

### 1. Clone Repository
Unduh repository ini ke komputer lokal Anda dan masuk ke direktori proyek:
```bash
git clone <LINK_GITHUB_KAMU>
cd <NAMA_FOLDER_REPO>
```

### 2. Konfigurasi Kredensial SMTP
Demi keamanan privasi, *App Password* tidak disertakan di dalam kode. Buka file `phpmailer.php` dan sesuaikan kredensial berikut:
```php
$mailer->Username = 'email.kamu@gmail.com';
$mailer->Password = 'MASUKKAN_APP_PASSWORD_DI_SINI'; 
```
*Catatan: Pastikan untuk mengubah kembali password menjadi placeholder sebelum melakukan commit/push ke repository publik.*

### 3. Menjalankan Aplikasi
1. Pindahkan folder proyek ke direktori server lokal (misalnya `htdocs` untuk XAMPP).
2. Jalankan module Apache.
3. Akses form melalui browser di URL: `http://localhost/<NAMA_FOLDER_REPO>/index.php`
4. Isi form dan tekan tombol kirim untuk melakukan pengujian.