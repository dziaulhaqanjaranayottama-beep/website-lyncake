# Sistem Backend LynCakes

Dokumentasi lengkap untuk sistem backend REST API LynCakes dengan PHP dan MySQL.

## 🚀 Fitur Utama

✅ **Autentikasi & Otorisasi**
- User registration dan login
- JWT Token-based authentication
- Role-based access control (User & Admin)
- Token expiration (30 hari)

✅ **Manajemen Produk**
- CRUD produk (Create, Read, Update, Delete)
- Filter produk (trending, best, all)
- Pencarian produk
- Upload gambar produk
- Status produk (active/inactive)

✅ **Sistem Pesanan**
- Create order dari cart
- Track pesanan user
- Order status management (Admin)
- Order items & customer details
- Order history

✅ **Sistem Ulasan**
- Add review untuk produk
- Review moderation (Admin)
- Rating & rating calculation
- Review approval workflow

✅ **Keamanan**
- Password hashing dengan bcrypt
- SQL Injection prevention
- CORS headers
- Input sanitization
- Token expiration

## 📋 Persyaratan

- PHP >= 7.4
- MySQL/MariaDB
- Apache dengan mod_rewrite
- cURL (untuk testing)

## 🔧 Setup Awal

### 1. Buat Database

```bash
# Buka phpMyAdmin atau MySQL CLI
mysql -u root -p

# Import schema
SOURCE /path/to/api/database_setup.sql;
```

Atau gunakan phpMyAdmin:
- Buka http://localhost/phpmyadmin
- Create database baru: `lyncakes_db`
- Import file `api/database_setup.sql`

### 2. Konfigurasi Database

Edit `api/config/database.php`:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', ''); // Isi password jika ada
define('DB_NAME', 'lyncakes_db');
define('DB_PORT', 3306);
```

### 3. Setup Apache Rewrite

Buat file `.htaccess` di folder root `/Lyncake/`:

```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteBase /Lyncake/
    RewriteRule ^api/(.*)$ api/index.php?route=$1 [QSA,L]
</IfModule>
```

### 4. Permission Folder Upload

```bash
# Windows
# Pastikan folder 'uploads' dapat ditulis oleh Apache
icacls "c:\xampp\htdocs\Lyncake\uploads" /grant Everyone:F /T

# Linux
chmod -R 755 uploads/
chmod -R 777 uploads/products/
```

### 5. Test API

```bash
# Check API Health
curl http://localhost/Lyncake/api/health

# Response:
# {"success":true,"message":"API is running"}
```

## 📚 Struktur Direktori

```
api/
├── config/
│   ├── database.php       # Database connection
│   └── functions.php      # Helper functions
├── controllers/
│   ├── AuthController.php      # Auth logic
│   ├── ProductController.php   # Product management
│   ├── OrderController.php     # Order management
│   └── ReviewController.php    # Review management
├── middleware/
│   └── auth.php           # Authentication middleware
├── models/
│   ├── User.php           # User model
│   ├── Product.php        # Product model
│   ├── Order.php          # Order model
│   └── Review.php         # Review model
├── index.php              # Main router
└── database_setup.sql     # Database schema

uploads/
├── products/              # Product images
└── temp/                  # Temporary files
```

## 🔐 Autentikasi

### Demo Credentials

```
Email: admin@lyncakes.com
Password: admin123
```

### Token Header

Semua request yang memerlukan auth harus include header:

```
Authorization: Bearer {token}
```

## 📖 API Endpoints

### Authentication

#### Register User
```
POST /api/auth/register
Content-Type: application/json

{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password123",
  "phone": "081234567890"
}

Response:
{
  "success": true,
  "user_id": 1,
  "message": "Registrasi berhasil"
}
```

#### Login
```
POST /api/auth/login
Content-Type: application/json

{
  "email": "john@example.com",
  "password": "password123"
}

Response:
{
  "success": true,
  "token": "abc123...",
  "user": {
    "id": 1,
    "name": "John Doe",
    "email": "john@example.com",
    "role": "user"
  }
}
```

#### Get Current User
```
GET /api/auth/me
Authorization: Bearer {token}

Response:
{
  "success": true,
  "user": {
    "id": 1,
    "name": "John Doe",
    "email": "john@example.com",
    "phone": "081234567890"
  }
}
```

#### Logout
```
POST /api/auth/logout
Authorization: Bearer {token}

Response:
{
  "success": true,
  "message": "Logout berhasil"
}
```

### Products

#### Get All Products
```
GET /api/products/list?tag=all&search=tape

Query Parameters:
- tag: all|trending|best
- search: product name

Response:
{
  "success": true,
  "count": 7,
  "data": [
    {
      "id": 1,
      "name": "Cake Tape Original",
      "price": 47000,
      "rating": 4.5,
      "tag": "all",
      "img": "/uploads/products/...",
      "description": "..."
    }
  ]
}
```

#### Get Product Detail
```
GET /api/products/detail?id=1

Response:
{
  "success": true,
  "data": {
    "id": 1,
    "name": "Cake Tape Original",
    "price": 47000,
    "rating": 4.5,
    "description": "...",
    "img": "/uploads/products/..."
  }
}
```

#### Add Product (Admin)
```
POST /api/products/add
Authorization: Bearer {admin_token}
Content-Type: multipart/form-data

{
  "name": "New Cake",
  "price": 60000,
  "description": "Description",
  "tag": "trending",
  "image": <file>
}

Response:
{
  "success": true,
  "product_id": 8
}
```

#### Update Product (Admin)
```
PUT /api/products/update?id=1
Authorization: Bearer {admin_token}
Content-Type: application/json

{
  "name": "Updated Name",
  "price": 50000,
  "description": "Updated desc"
}

Response:
{
  "success": true,
  "message": "Produk diperbarui"
}
```

#### Delete Product (Admin)
```
DELETE /api/products/delete?id=1
Authorization: Bearer {admin_token}

Response:
{
  "success": true,
  "message": "Produk dihapus"
}
```

### Orders

#### Create Order
```
POST /api/orders/create
Authorization: Bearer {token}
Content-Type: application/json

{
  "items": [
    {
      "product_id": 1,
      "quantity": 2,
      "price": 47000
    },
    {
      "product_id": 3,
      "quantity": 1,
      "price": 50000
    }
  ],
  "total_amount": 144000,
  "payment_method": "transfer",
  "delivery_type": "gojek",
  "customer_name": "John Doe",
  "customer_phone": "081234567890",
  "customer_address": "Jl. Merdeka No. 1",
  "customer_city": "Jakarta",
  "customer_postal_code": "12345"
}

Response:
{
  "success": true,
  "order_id": 1,
  "order_number": "LYN-20240101120000123",
  "message": "Pesanan berhasil dibuat"
}
```

#### Get My Orders
```
GET /api/orders/my-orders?status=all
Authorization: Bearer {token}

Query Parameters:
- status: all|proses|dikemas|dikirim|selesai|batal

Response:
{
  "success": true,
  "count": 5,
  "data": [
    {
      "id": 1,
      "user_id": 1,
      "order_number": "LYN-...",
      "total_amount": 144000,
      "status": "proses",
      "payment_method": "transfer",
      "delivery_type": "gojek",
      "item_count": 2,
      "created_at": "2024-01-01 12:00:00"
    }
  ]
}
```

#### Get Order Detail
```
GET /api/orders/detail?id=1
Authorization: Bearer {token}

Response:
{
  "success": true,
  "data": {
    "id": 1,
    "order_number": "LYN-...",
    "total_amount": 144000,
    "status": "proses",
    "items": [
      {
        "product_id": 1,
        "quantity": 2,
        "price": 47000,
        "product_name": "Cake Tape Original"
      }
    ],
    "name": "John Doe",
    "phone": "081234567890",
    "address": "Jl. Merdeka No. 1"
  }
}
```

#### Get All Orders (Admin)
```
GET /api/orders/all?status=proses&limit=50&offset=0
Authorization: Bearer {admin_token}

Response:
{
  "success": true,
  "count": 10,
  "data": [...]
}
```

#### Update Order Status (Admin)
```
PUT /api/orders/update-status?id=1&status=dikemas
Authorization: Bearer {admin_token}

Response:
{
  "success": true,
  "message": "Status pesanan diperbarui"
}
```

### Reviews

#### Add Review
```
POST /api/reviews/add?product_id=1
Authorization: Bearer {token}
Content-Type: application/json

{
  "name": "John Doe",
  "rating": 5,
  "comment": "Enak banget! Rekomendasi!"
}

Response:
{
  "success": true,
  "review_id": 1
}
```

#### Get Product Reviews
```
GET /api/reviews/product?product_id=1

Response:
{
  "success": true,
  "count": 3,
  "data": [
    {
      "id": 1,
      "name": "John Doe",
      "rating": 5,
      "comment": "Enak banget!",
      "created_at": "2024-01-01 12:00:00"
    }
  ]
}
```

#### Get Pending Reviews (Admin)
```
GET /api/reviews/pending?limit=20&offset=0
Authorization: Bearer {admin_token}

Response:
{
  "success": true,
  "count": 2,
  "data": [
    {
      "id": 1,
      "product_id": 1,
      "product_name": "Cake Tape Original",
      "name": "John Doe",
      "rating": 5,
      "comment": "...",
      "status": "pending"
    }
  ]
}
```

#### Approve Review (Admin)
```
PUT /api/reviews/approve?id=1
Authorization: Bearer {admin_token}

Response:
{
  "success": true,
  "message": "Ulasan disetujui"
}
```

#### Delete Review (Admin)
```
DELETE /api/reviews/delete?id=1
Authorization: Bearer {admin_token}

Response:
{
  "success": true,
  "message": "Ulasan dihapus"
}
```

## 🔄 Integrasi Frontend

### Contoh Update main.js

```javascript
// API Base URL
const API_URL = 'http://localhost/Lyncake/api';
let authToken = localStorage.getItem('auth_token');

// Function untuk API Request
async function apiRequest(endpoint, method = 'GET', data = null) {
    const options = {
        method: method,
        headers: {
            'Content-Type': 'application/json'
        }
    };

    if (authToken) {
        options.headers['Authorization'] = `Bearer ${authToken}`;
    }

    if (data) {
        options.body = JSON.stringify(data);
    }

    try {
        const response = await fetch(`${API_URL}/${endpoint}`, options);
        const result = await response.json();
        return result;
    } catch (error) {
        console.error('API Error:', error);
        return { success: false, message: error.message };
    }
}

// Login
async function loginUser(email, password) {
    const result = await apiRequest('auth/login', 'POST', { email, password });
    if (result.success) {
        localStorage.setItem('auth_token', result.token);
        localStorage.setItem('user_data', JSON.stringify(result.user));
        authToken = result.token;
        goTo('home');
    } else {
        showToast('Login gagal: ' + result.message);
    }
}

// Get Products
async function loadProducts(tag = 'all') {
    const result = await apiRequest(`products/list?tag=${tag}`);
    if (result.success) {
        renderMenuList(result.data);
    }
}

// Create Order
async function submitOrder(orderData) {
    const result = await apiRequest('orders/create', 'POST', orderData);
    if (result.success) {
        showToast('Pesanan berhasil dibuat!');
        localStorage.removeItem('cart');
        goTo('home');
    }
}
```

## 🧪 Testing dengan Postman

1. Import collection dari file `postman_collection.json` (akan dibuat)
2. Set environment variable: `base_url = http://localhost/Lyncake/api`
3. Set variable: `token` setelah login
4. Test setiap endpoint

## 📋 HTTP Status Codes

| Code | Meaning |
|------|---------|
| 200 | Success (GET, PUT) |
| 201 | Created (POST) |
| 400 | Bad Request |
| 401 | Unauthorized |
| 403 | Forbidden |
| 404 | Not Found |
| 500 | Server Error |

## 🛡️ Security Notes

1. Selalu gunakan HTTPS di production
2. Change default admin password
3. Implement rate limiting
4. Validate input di frontend dan backend
5. Use prepared statements (sudah diterapkan)
6. Keep PHP & MySQL updated

## 🐛 Troubleshooting

### API endpoint returns 404
- Check `.htaccess` rewrite rules
- Ensure mod_rewrite is enabled
- Check folder structure

### Database connection failed
- Verify credentials di `database.php`
- Check MySQL service running
- Verify database exists

### Upload image fails
- Check folder permissions (777)
- Verify uploads folder exists
- Check file size limits

### Token expired
- Frontend harus handle 401 response
- Redirect to login page
- Clear stored token

## 📞 Support

Untuk pertanyaan atau issues, silahkan buat issue di repository atau hubungi tim development.

---

**Last Updated:** 2024
**Version:** 1.0
