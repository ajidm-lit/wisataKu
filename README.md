# WisataKu

Web rekomendasi tempat wisata berbasis Laravel 12.

## Setup

```
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm install
npm run build
php artisan serve
```

## Akun contoh

- Admin: admin@wisataku.test / password123
- User: rina@wisataku.test / password123

## Deploy ke Railway

1. Upload proyek ke GitHub.
2. Di Railway: New Project, Deploy from GitHub repo, pilih repo ini.
3. Tambahkan database: New, Database, PostgreSQL.
4. Di service web, isi Variables sesuai file `.env.railway.example`.
5. Tambahkan Volume ke service web dengan mount path `/app/storage/app/public` supaya gambar upload tidak hilang.
6. Di Settings service web, Networking, klik Generate Domain, lalu isi `APP_URL` dengan alamatnya.
