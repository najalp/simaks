# Deploy SIMAKS di VPS dengan aaPanel

SIMAKS menggunakan Laravel 12, PHP 8.2 atau lebih baru, MySQL/MariaDB, dan Vite. Jangan gunakan `php artisan serve` atau konfigurasi `compose.yaml` untuk web production; aaPanel/Nginx dan PHP-FPM yang melayani aplikasi.

## 1. Siapkan aaPanel

Di aaPanel, pasang:

- Nginx
- MySQL/MariaDB
- PHP 8.2 atau 8.3 dengan ekstensi `bcmath`, `ctype`, `curl`, `fileinfo`, `mbstring`, `openssl`, `pdo_mysql`, `tokenizer`, `xml`, dan `zip`
- Composer
- Node.js 20 atau lebih baru untuk membangun aset Vite

Pastikan versi PHP CLI yang dipakai Composer sama dengan versi PHP-FPM website (`php -v`).

## 2. Unggah kode

Buat website di aaPanel, misalnya `simaks.domain-anda.id`, dan gunakan direktori proyek:

```text
/www/wwwroot/simaks.domain-anda.id
```

Clone kode ke direktori tersebut melalui SSH:

```bash
cd /www/wwwroot
git clone https://github.com/najalp/simaks.git simaks.domain-anda.id
cd simaks.domain-anda.id
```

Jika mengunggah arsip, jangan sertakan `.git`, `.env`, `vendor`, atau `node_modules`.

Atur **Document Root** website ke:

```text
/www/wwwroot/simaks.domain-anda.id/public
```

Document root harus `public`, bukan direktori proyek. Aktifkan PHP-FPM untuk website.

## 3. Buat dan isi database

Di aaPanel, buat database MySQL/MariaDB dan pengguna database khusus SIMAKS. Berikan pengguna tersebut hak akses ke database SIMAKS saja. Impor `database/simf9154_simaks.sql` melalui phpMyAdmin aaPanel atau terminal:

```bash
mysql -u simaks_user -p simaks < database/simf9154_simaks.sql
```

Dump tersebut sudah berisi tabel dan data awal. Karena itu, untuk instalasi ini **jangan jalankan `php artisan migrate` setelah impor**; migrasi bisa mencoba membuat tabel yang sudah ada.

## 4. Konfigurasi aplikasi

Jalankan dari direktori proyek:

```bash
cd /www/wwwroot/simaks.domain-anda.id
cp .env.example .env
```

Edit `.env`: isi `APP_URL`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` sesuai aaPanel. Biarkan `APP_ENV=production` dan `APP_DEBUG=false`. Jangan unggah atau commit `.env`.

Pasang dependency dan siapkan aplikasi:

```bash
composer install --no-dev --optimize-autoloader
php artisan key:generate
npm ci
npm run build
php artisan storage:link
php artisan optimize:clear
php artisan config:cache
```

Jika PHP CLI aaPanel bukan default, jalankan Composer dan Artisan dengan biner PHP versi website, misalnya `/www/server/php/82/bin/php`.

## 5. Atur permission dan Nginx

Pastikan pengguna PHP-FPM aaPanel (biasanya `www`) dapat menulis ke `storage` dan `bootstrap/cache`. Contoh jika pengguna tersebut memang `www`:

```bash
chown -R www:www storage bootstrap/cache
chmod -R ug+rwX storage bootstrap/cache
```

Pada pengaturan rewrite Nginx aaPanel, gunakan aturan Laravel berikut jika belum ada:

```nginx
location / {
    try_files $uri $uri/ /index.php?$query_string;
}
```

Pertahankan konfigurasi PHP-FPM yang dibuat aaPanel. Aktifkan sertifikat SSL/Let's Encrypt untuk domain dan paksa HTTPS.

## 6. Periksa deployment

- Buka domain melalui HTTPS.
- Jika muncul error 500, periksa `storage/logs/laravel.log` dan log PHP/Nginx di aaPanel; jangan mengaktifkan `APP_DEBUG` pada website publik.
- Jika gambar/file unggahan tidak muncul, periksa hasil `php artisan storage:link` dan permission direktori `storage`.
- Jika nanti aplikasi memakai job queue, atur worker persisten di Supervisor aaPanel dengan perintah `php artisan queue:work --sleep=3 --tries=3 --timeout=90`.
- Sebelum pembaruan kode atau impor ulang database, buat backup database dan file unggahan.
