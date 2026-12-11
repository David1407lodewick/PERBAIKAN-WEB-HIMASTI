# Cara Menjalankan Proyek — Website HIMASTI IT Del

## 1. Prasyarat Sistem
- **PHP** `>= 8.2` (ekstensi aktif: `pdo_pgsql`, `pgsql`, `pdo_sqlite`, `mbstring`, `openssl`, `fileinfo`, `gd`, `zip`)
- **Composer** `>= 2.x`
- **Node.js** `>= 20.x` & **npm**
- **PostgreSQL** `>= 14` (buat database kosong, mis. `db_himasti`)

---

## 2. Instalasi dari Nol
Jalankan perintah berikut dari root folder proyek:

```powershell
# 1. Install dependensi PHP & JavaScript
composer install
npm install

# 2. Salin template environment lalu isi nilai lokal Anda di .env
Copy-Item .env.example .env

# 3. Generate APP_KEY Laravel
php artisan key:generate

# 4. Jalankan migrasi & seeder ke PostgreSQL
php artisan migrate
php artisan db:seed
php artisan db:seed --class=KabinetLengkapSeeder --force

# 5. Buat symlink storage (jika dibutuhkan) & build frontend
php artisan storage:link
npm run build
```

---

## 3. Daftar Variabel Environment yang Dibutuhkan
*(Hanya nama variabel — isi nilainya sendiri di file `.env` lokal Anda, **jangan pernah commit `.env` ke Git**.)*

### 3.1 Aplikasi & URL
- `APP_NAME`
- `APP_ENV`
- `APP_KEY`
- `APP_DEBUG`
- `APP_URL`
- `ASSET_URL` *(penting: biarkan kosong saat pengembangan lokal di `http://127.0.0.1:8000` agar asset Vite tidak dipaksa ke HTTPS)*
- `FORCE_HTTPS`
- `APP_LOCALE`
- `APP_FALLBACK_LOCALE`
- `APP_FAKER_LOCALE`
- `APP_MAINTENANCE_DRIVER`
- `PHP_CLI_SERVER_WORKERS`
- `BCRYPT_ROUNDS`
- `VITE_APP_NAME`

### 3.2 Database (PostgreSQL)
- `DB_CONNECTION`
- `DB_HOST`
- `DB_PORT`
- `DB_DATABASE`
- `DB_USERNAME`
- `DB_PASSWORD`

### 3.3 Sesi, Cache, Queue, Storage & Logging
- `SESSION_DRIVER`
- `SESSION_LIFETIME`
- `SESSION_ENCRYPT`
- `SESSION_PATH`
- `SESSION_DOMAIN`
- `BROADCAST_CONNECTION`
- `FILESYSTEM_DISK`
- `QUEUE_CONNECTION`
- `CACHE_STORE`
- `LOG_CHANNEL`
- `LOG_STACK`
- `LOG_LEVEL`

### 3.4 Mail & Integrasi Opsional (SSO / API / S3)
- `MAIL_MAILER`
- `MAIL_FROM_ADDRESS`
- `MAIL_FROM_NAME`
- `API_USERS_URL` *(opsional — template)*
- `HIMASTI_ADMIN_USER_ID` *(opsional — template)*
- `SSO_CLIENT_ID`, `SSO_CLIENT_SECRET`, `SSO_AUTHORIZATION_URL`, `SSO_TOKEN_URL` *(opsional — BELUM DIKETAHUI jadwal integrasi SSO kampus)*

---

## 4. Perintah Penting Sehari-hari

### Menjalankan Server Pengembangan
```powershell
# Server backend Laravel (akses di http://127.0.0.1:8000)
php artisan serve --host=127.0.0.1 --port=8000

# Atau mode hot-reload Vite (terminal terpisah)
npm run dev
```

### Build Frontend Produksi
```powershell
npm run build
```
*(Setelah build, lakukan hard-refresh `Ctrl + Shift + R` di browser.)*

### Menjalankan Pengujian Otomatis
```powershell
# Jalankan suite uji regresi utama HIMASTI (memakai SQLite :memory:, aman bagi PostgreSQL)
php artisan test --filter=HimastiSrsTest

# Atau seluruh test
php artisan test
```

### Migrasi, Seeding & Bersihkan Cache
```powershell
php artisan migrate
php artisan db:seed --class=KabinetLengkapSeeder --force
php artisan cache:clear
php artisan config:clear
```

### Sinkronisasi ke Direktori Mirror (Windows PowerShell)
```powershell
$src = "C:\Users\Yogitrim\Videos\himasti-reengineered"
$dst = "C:\Users\Yogitrim\Documents\ERWIN\HIMASTI_Project\himasti-reengineered"
robocopy "$src\app" "$dst\app" /MIR
robocopy "$src\database" "$dst\database" /MIR
robocopy "$src\routes" "$dst\routes" /MIR
robocopy "$src\public\build" "$dst\public\build" /MIR
robocopy "$src\resources" "$dst\resources" /MIR
robocopy "$src\docs" "$dst\docs" /MIR
Copy-Item "$src\CLAUDE.md" "$dst\CLAUDE.md" -Force
```
