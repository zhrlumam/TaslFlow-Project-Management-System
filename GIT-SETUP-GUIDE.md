# 🚀 Git Setup Guide untuk TaskFlow

## Langkah 1: Inisialisasi Git Repository

```bash
cd "e:\Webserver\xampp\htdocs\Project Management System\taskflow"

# Initialize git
git init

# Set branch name to 'umam'
git branch -M umam
```

## Langkah 2: Tambahkan File ke Git

```bash
# Check status (file apa saja yang akan dicommit)
git status

# Tambahkan semua file (kecuali yang ada di .gitignore)
git add .

# Lihat apa yang ditambahkan
git status
```

## Langkah 3: Buat Commit Pertama

```bash
git commit -m "Initial commit: TaskFlow Project Management System"
```

## Langkah 4: Tambahkan Remote Repository

```bash
git remote add origin https://github.com/zhrlumam/TaslFlow-Project-Management-System.git
```

## Langkah 5: Push ke GitHub

```bash
git push -u origin umam
```

---

## 🔐 File yang TIDAK akan ikut ke GitHub (sudah di .gitignore):

✅ `.env` - File konfigurasi database & app key
✅ `/vendor/` - Dependencies PHP (composer install)
✅ `/node_modules/` - Dependencies JavaScript (npm install)
✅ `/storage/*.key` - Encryption keys
✅ `/public/build/` - Compiled assets
✅ `*.log` - Log files
✅ `/archive/` - Old documentation
✅ `check-*.php` - Temporary scripts
✅ `/php85/` - Local PHP installation
✅ `composer.phar` - Composer binary
✅ `*.sql`, `*.dump` - Database dumps

---

## 📝 File yang AKAN ikut ke GitHub:

✅ Source code (`/app/`, `/routes/`, `/resources/`)
✅ Configuration files (`config/`, `composer.json`, `package.json`)
✅ Database migrations & seeders
✅ Documentation (`README.md`, `docs/`)
✅ `.env.example` (template untuk .env)

---

## ⚠️ PENTING: Sebelum Push Pertama Kali

### 1. Pastikan .env tidak tercommit:
```bash
git status | findstr ".env"
```
Jika muncul `.env`, JANGAN push! Hapus dulu:
```bash
git rm --cached .env
git commit -m "Remove .env from git"
```

### 2. Pastikan vendor/ tidak tercommit:
```bash
git status | findstr "vendor"
```
Jika muncul `vendor/`, hapus:
```bash
git rm -r --cached vendor
git commit -m "Remove vendor from git"
```

---

## 🔄 Workflow Sehari-hari

### Setiap kali ada perubahan:

```bash
# 1. Check perubahan apa saja
git status

# 2. Tambahkan file yang berubah
git add .

# 3. Commit dengan pesan yang jelas
git commit -m "Deskripsi perubahan yang dilakukan"

# 4. Push ke GitHub
git push origin umam
```

---

## 🛠️ Command Berguna

### Lihat history commit:
```bash
git log --oneline
```

### Batalkan perubahan yang belum dicommit:
```bash
git restore nama-file.php
```

### Lihat file apa saja yang diignore:
```bash
git status --ignored
```

### Update .gitignore setelah file sudah tercommit:
```bash
# Hapus semua file dari staging area
git rm -r --cached .

# Tambahkan kembali (yang tidak di .gitignore akan masuk)
git add .

# Commit
git commit -m "Update .gitignore"
```

---

## 🌐 Clone Project di Komputer Lain

Setelah project di GitHub, untuk install di komputer lain:

```bash
# 1. Clone repository
git clone https://github.com/zhrlumam/TaslFlow-Project-Management-System.git
cd TaslFlow-Project-Management-System

# 2. Install dependencies
composer install
npm install

# 3. Copy .env
copy .env.example .env

# 4. Generate app key
php artisan key:generate

# 5. Setup database
php artisan migrate --seed

# 6. Build assets
npm run build
```

---

## ✅ Checklist Sebelum Push Pertama Kali

- [ ] File `.env` TIDAK ada di `git status`
- [ ] Folder `vendor/` TIDAK ada di `git status`
- [ ] Folder `node_modules/` TIDAK ada di `git status`
- [ ] File `.env.example` ADA di `git status`
- [ ] File `README.md` ADA di `git status`
- [ ] File `composer.json` ADA di `git status`

Jika semua sudah OK, baru push ke GitHub! 🚀
