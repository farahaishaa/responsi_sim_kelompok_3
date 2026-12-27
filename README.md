# PetCare 🐾

Website pemesanan penitipan hewan sekaligus pemantauan kondisi hewan lewat catatan harian.

**Website:** https://petcare-responsi-kelompok-3.up.railway.app

## Fitur
- **Pemilik hewan:** daftar, login, pesan layanan, bayar (simulasi), lihat riwayat dan catatan kondisi
- **Admin:** dashboard, kelola layanan, kelola reservasi, tulis catatan kondisi

## Teknologi
- Laravel (PHP) dan Blade
- CSS buatan sendiri, responsif
- Google Sheets sebagai database, lewat Google Apps Script
- Hosting: Railway

## Menjalankan di Laptop
1. `composer install`
2. Salin `.env.example` menjadi `.env`
3. `php artisan key:generate`
4. Isi `PETCARE_SHEET_URL` dan `PETCARE_SHEET_TOKEN` di `.env`
5. `php artisan serve`

## Kelompok 3
- Farah Aisha
- Lisani La Ramli
- Nazwa Avilia Ardita
