# Panduan Penggunaan File Proyek Auth Demo

## Struktur File Yang Disertakan

```
auth-demo/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/
│   │   │   │   ├── AuthenticatedSessionController.php  ← Login/Logout
│   │   │   │   ├── RegisteredUserController.php        ← Register
│   │   │   │   ├── PasswordResetLinkController.php     ← Lupa Password
│   │   │   │   ├── NewPasswordController.php           ← Reset Password
│   │   │   │   ├── EmailVerificationPromptController.php
│   │   │   │   ├── EmailVerificationNotificationController.php
│   │   │   │   ├── VerifyEmailController.php
│   │   │   │   └── ConfirmablePasswordController.php
│   │   │   ├── AuthController.php      ← Auth manual (dari modul)
│   │   │   ├── DashboardController.php
│   │   │   ├── ProfileController.php
│   │   │   └── AdminController.php
│   │   ├── Middleware/
│   │   │   └── AdminMiddleware.php     ← Cek role admin
│   │   └── Requests/Auth/
│   │       └── LoginRequest.php        ← Validasi + rate limiting
│   └── Models/
│       └── User.php                    ← Model Authenticatable
├── bootstrap/
│   └── app.php                         ← Registrasi middleware
├── database/migrations/
│   ├── 2024_01_01_000001_create_users_table.php
│   ├── 2024_01_01_000002_create_password_reset_tokens_table.php
│   └── 2024_01_01_000003_create_sessions_table.php
├── resources/views/
│   ├── auth/
│   │   ├── login.blade.php
│   │   ├── register.blade.php          ← Ada field no_hp
│   │   ├── forgot-password.blade.php
│   │   ├── reset-password.blade.php
│   │   ├── verify-email.blade.php
│   │   └── confirm-password.blade.php
│   ├── layouts/
│   │   ├── app.blade.php               ← Layout utama
│   │   └── guest.blade.php             ← Layout tamu
│   ├── components/
│   │   ├── app-layout.blade.php
│   │   ├── input-label.blade.php
│   │   ├── text-input.blade.php
│   │   ├── input-error.blade.php
│   │   ├── primary-button.blade.php
│   │   └── danger-button.blade.php
│   ├── profile/
│   │   └── edit.blade.php              ← Edit profil + no_hp
│   ├── admin/
│   │   └── index.blade.php             ← Panel admin
│   ├── dashboard.blade.php
│   └── welcome.blade.php
├── routes/
│   ├── web.php
│   └── auth.php
├── .env.example
├── .gitignore
├── Procfile                            ← Untuk Railway deploy
└── nixpacks.toml                       ← Konfigurasi build Railway
```

---

## LANGKAH PENGGUNAAN

### 1. Buat Proyek Laravel Baru

```bash
composer create-project laravel/laravel auth-demo
cd auth-demo
```

### 2. Copy Semua File

Copy semua file dari folder ini ke folder proyek Laravel yang baru dibuat.
**Timpa (overwrite) file yang sudah ada.**

### 3. Install Dependencies

```bash
# Install Breeze (agar autoload class tersedia)
composer require laravel/breeze --dev

# Install frontend
npm install
npm run build
```

### 4. Konfigurasi .env

```bash
# Copy .env.example menjadi .env
cp .env.example .env

# Generate app key
php artisan key:generate
```

Edit file `.env`, sesuaikan:
```
DB_DATABASE=auth_demo
DB_USERNAME=root
DB_PASSWORD=          ← kosong jika XAMPP default
```

### 5. Buat Database

```sql
CREATE DATABASE auth_demo;
```

### 6. Jalankan Migrasi

```bash
php artisan migrate
```

### 7. Jalankan Server

```bash
# Terminal 1
php artisan serve

# Terminal 2
npm run dev
```

Buka: **http://localhost:8000**

---

## CARA SET ADMIN

Setelah register, update role via MySQL:

```sql
UPDATE users SET role='admin' WHERE email='emailkamu@gmail.com';
```

Lalu akses: **http://localhost:8000/admin**

---

## DEPLOY KE RAILWAY

1. Push ke GitHub:
```bash
git init
git add .
git commit -m "feat: Laravel Breeze Auth"
git remote add origin https://github.com/USERNAME/auth-demo.git
git branch -M main
git push -u origin main
```

2. Buka **railway.app** → New Project → Deploy from GitHub
3. Tambah MySQL service
4. Set Environment Variables:
```
APP_NAME=Auth Demo
APP_ENV=production
APP_DEBUG=false
APP_KEY=          ← copy dari .env lokal
DB_CONNECTION=mysql
DB_HOST=${{MySQL.MYSQLHOST}}
DB_PORT=${{MySQL.MYSQLPORT}}
DB_DATABASE=${{MySQL.MYSQLDATABASE}}
DB_USERNAME=${{MySQL.MYSQLUSER}}
DB_PASSWORD=${{MySQL.MYSQLPASSWORD}}
SESSION_DRIVER=database
SESSION_SECURE_COOKIE=true
APP_URL=https://nama-app.up.railway.app
```

---

## CATATAN PENTING

- File `.env` TIDAK di-push ke GitHub (sudah ada di .gitignore)
- Untuk reset password testing: cek `storage/logs/laravel.log`
- Netlify tidak support PHP — gunakan Railway untuk Laravel
