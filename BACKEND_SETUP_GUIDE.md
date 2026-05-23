# Backend Setup Guide for LynCakes

## 📋 Daftar Checklist Setup

- [ ] 1. Setup Database
- [ ] 2. Konfigurasi Database PHP
- [ ] 3. Setup Apache .htaccess
- [ ] 4. Configure Upload Permissions
- [ ] 5. Test API Endpoints
- [ ] 6. Update Frontend Code
- [ ] 7. Test Frontend Integration

---

## 1️⃣ Setup Database

### Opsi A: Menggunakan phpMyAdmin

1. Buka browser, akses http://localhost/phpmyadmin
2. Login dengan username `root` (tanpa password atau sesuai konfigurasi)
3. Klik "New" untuk membuat database baru
4. Nama database: `lyncakes_db`
5. Collation: `utf8mb4_unicode_ci`
6. Klik "Create"
7. Klik pada database baru, buka tab "Import"
8. Choose file: Pilih `api/database_setup.sql`
9. Klik "Import"
10. Tunggu hingga selesai

### Opsi B: Menggunakan Command Line

```bash
# Masuk ke MySQL
mysql -u root -p

# Jika tanpa password
mysql -u root

# Jalankan SQL file
mysql -u root lyncakes_db < "c:\xampp\htdocs\Lyncake\api\database_setup.sql"
```

### Opsi C: Menggunakan PHP Setup Script

```bash
# Navigate ke folder API
cd c:\xampp\htdocs\Lyncake\api

# Jalankan setup script
php setup.php
```

---

## 2️⃣ Konfigurasi Database PHP

Edit file `api/config/database.php`:

```php
<?php
define('DB_HOST', 'localhost');      // MySQL host
define('DB_USER', 'root');           // MySQL username
define('DB_PASS', '');               // MySQL password (kosongkan jika tidak ada)
define('DB_NAME', 'lyncakes_db');    // Database name
define('DB_PORT', 3306);             // MySQL port
?>
```

**Catatan:** Jika MySQL Anda memiliki password, ubah `'DB_PASS'` sesuai dengan password Anda.

---

## 3️⃣ Setup Apache .htaccess

File `.htaccess` sudah tersedia di root folder `/Lyncake/`.

### Pastikan mod_rewrite diaktifkan:

**Windows (XAMPP):**

1. Buka `C:\xampp\apache\conf\httpd.conf`
2. Cari baris: `#LoadModule rewrite_module modules/mod_rewrite.so`
3. Hilangkan `#` di depan (uncomment)
4. Restart Apache

**Atau melalui XAMPP Panel:**

1. Buka XAMPP Control Panel
2. Klik "Config" untuk Apache
3. Ubah "Apache (httpd.conf)"
4. Cari dan uncomment mod_rewrite
5. Save dan Restart

---

## 4️⃣ Configure Upload Permissions

Folder `uploads/` harus dapat ditulis oleh Apache.

**Windows:**

```bash
# Buka Command Prompt as Administrator
icacls "c:\xampp\htdocs\Lyncake\uploads" /grant Everyone:F /T
```

**Atau melalui UI:**

1. Right-click folder `uploads/`
2. Properties → Security → Edit
3. Select "Everyone"
4. Check "Full Control"
5. Apply → OK

---

## 5️⃣ Test API Endpoints

### Test Health Check

```bash
# Menggunakan cURL
curl http://localhost/Lyncake/api/health

# Expected Response:
# {"success":true,"message":"API is running"}
```

### Test Database Connection

```bash
# Login (gunakan default admin)
curl -X POST http://localhost/Lyncake/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "admin@lyncakes.com",
    "password": "admin123"
  }'

# Expected Response:
# {
#   "success": true,
#   "token": "abc123...",
#   "user": {...}
# }
```

### Test Get Products

```bash
curl http://localhost/Lyncake/api/products/list

# Expected Response:
# {
#   "success": true,
#   "count": 7,
#   "data": [...]
# }
```

---

## 6️⃣ Update Frontend Code

### Update HTML Files

Edit `adminuser.html` dan `user.html`, tambahkan script baru di bagian `<head>` atau sebelum closing `</body>`:

```html
<!-- Add this before </body> -->
<script src="js/api-integration.js"></script>
```

### Update main.js

Opsi 1: Include file terpisah (sudah ada di `js/api-integration.js`)

Opsi 2: Merge ke dalam `main.js` yang ada

File `api-integration.js` berisi:
- API request helper
- Updated auth functions
- Updated product loading
- Updated order creation
- Updated reviews system

---

## 7️⃣ Test Frontend Integration

### Test User Registration & Login

1. Buka http://localhost/Lyncake/adminuser.html
2. Klik "User" role
3. Klik "Sign Up" tab
4. Isi form registrasi dengan data:
   - Name: `Test User`
   - Email: `testuser@example.com`
   - Password: `test123456`
   - Phone: `081234567890`
5. Klik "Register"
6. Klik "Login" tab
7. Masukkan email & password yang baru saja dibuat
8. Verifikasi login berhasil dan redirect ke home

### Test Product Listing

1. Setelah login, pastikan produk muncul dari database
2. Cek filter (All, Trending, Best)
3. Test search functionality

### Test Cart & Checkout

1. Tambah produk ke cart
2. Buka cart
3. Isi data penerima di checkout
4. Pilih metode pembayaran & pengiriman
5. Klik "Buat Pesanan"
6. Verifikasi pesanan berhasil dibuat & tampil di order list

### Test Admin Functions

1. Login dengan admin account:
   - Email: `admin@lyncakes.com`
   - Password: `admin123`
2. Verifikasi redirect ke admin panel
3. Test product management (add, edit, delete)
4. Test order management
5. Test review moderation

---

## 🔐 Default Admin Credentials

```
Email: admin@lyncakes.com
Password: admin123
```

**⚠️ IMPORTANT:** Ubah password admin setelah setup pertama kali!

Untuk change password admin:
1. Update di database secara manual
2. Atau buat endpoint untuk change password

---

## 📁 Folder Structure

```
Lyncake/
├── adminuser.html
├── lyncakes-admin.html
├── user.html
├── .htaccess
├── api/
│   ├── index.php
│   ├── setup.php
│   ├── README.md
│   ├── database_setup.sql
│   ├── config/
│   │   ├── database.php
│   │   └── functions.php
│   ├── controllers/
│   │   ├── AuthController.php
│   │   ├── ProductController.php
│   │   ├── OrderController.php
│   │   └── ReviewController.php
│   ├── models/
│   │   ├── User.php
│   │   ├── Product.php
│   │   ├── Order.php
│   │   └── Review.php
│   └── middleware/
│       └── auth.php
├── js/
│   ├── main.js
│   ├── api-integration.js
│   └── shared-db.js
├── css/
│   └── styles.css
├── img/
└── uploads/
    ├── products/
    └── temp/
```

---

## 🧪 Testing Tools

### Postman Collection

Impor koleksi Postman untuk testing:

```json
// Bisa diakses di: http://localhost/Lyncake/api/postman_collection.json
```

### Browser DevTools

Gunakan Network tab untuk debug API calls:

1. Open Browser DevTools (F12)
2. Buka tab "Network"
3. Perform an action (login, add cart, checkout)
4. Lihat request/response details

---

## 🐛 Troubleshooting

### "API is not running" atau 404 errors

**Solusi:**

1. Check Apache mod_rewrite enabled
2. Verify `.htaccess` file exists di root
3. Check if folder structure is correct
4. Restart Apache service

```bash
# XAMPP: Open XAMPP Control Panel → Stop Apache → Start Apache
```

### "Database connection failed"

**Solusi:**

1. Verify MySQL service running
2. Check credentials di `database.php`
3. Verify database `lyncakes_db` exists
4. Check MySQL user permissions

```bash
# Test connection
mysql -u root -p -h localhost
USE lyncakes_db;
SHOW TABLES;
```

### "File upload failed"

**Solusi:**

1. Check folder permissions: `uploads/products/` harus 777
2. Check file size (max 5MB)
3. Check allowed file types (jpg, jpeg, png, gif)
4. Check disk space

### "Token expired" atau 401 errors

**Solusi:**

1. Frontend akan auto-redirect to login
2. User perlu login kembali
3. Token valid 30 hari, bisa disesuaikan di `User.php`

---

## 📚 API Documentation

Baca lengkapnya di: `/api/README.md`

---

## 🚀 Production Deployment

Sebelum deploy ke production:

1. ✅ Change all default credentials
2. ✅ Enable HTTPS
3. ✅ Set proper file permissions
4. ✅ Configure CORS properly
5. ✅ Implement rate limiting
6. ✅ Setup database backups
7. ✅ Enable error logging
8. ✅ Disable debug mode

---

## 📞 Support

Jika ada masalah:

1. Check error logs di browser DevTools
2. Check PHP error logs di XAMPP
3. Review README.md di folder api/
4. Verify folder permissions
5. Test API endpoints dengan cURL/Postman

---

**Setup Date:** 2024
**Status:** Ready for Development
