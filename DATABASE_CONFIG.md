# Database Credentials Configuration

## ⚠️ IMPORTANT: Configure Database Connection

### Edit File: `api/config/database.php`

Sesuaikan dengan konfigurasi MySQL Anda:

```php
<?php
define('DB_HOST', 'localhost');    // MySQL server address
define('DB_USER', 'root');         // MySQL username  
define('DB_PASS', '');             // MySQL password - EDIT HERE
define('DB_NAME', 'lyncakes_db');  // Database name
define('DB_PORT', 3306);           // MySQL port (default: 3306)
?>
```

## 🔧 Common Configuration

### Default XAMPP (Windows)
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');  // No password
define('DB_NAME', 'lyncakes_db');
define('DB_PORT', 3306);
```

### With Password
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', 'your_password');  // Your MySQL password
define('DB_NAME', 'lyncakes_db');
define('DB_PORT', 3306);
```

### Remote MySQL Server
```php
define('DB_HOST', '192.168.1.100');  // Server IP/hostname
define('DB_USER', 'lyncakes_user');  // Specific user
define('DB_PASS', 'secure_password');
define('DB_NAME', 'lyncakes_db');
define('DB_PORT', 3306);
```

## ✅ After Configuring

1. Save the file
2. Run database setup: `php api/setup.php`
3. Test connection: `curl http://localhost/Lyncake/api/health`
4. Expected response: `{"success":true,"message":"API is running"}`

## 📋 Setup Steps

1. **Create Database**
   ```bash
   mysql -u root
   CREATE DATABASE lyncakes_db;
   USE lyncakes_db;
   ```

2. **Configure Connection**
   - Edit `api/config/database.php`
   - Set DB_PASS if you have MySQL password

3. **Import Schema**
   ```bash
   php api/setup.php
   ```
   Or manually import `api/database_setup.sql`

4. **Test Connection**
   - Open browser: http://localhost/Lyncake/api/health
   - Should see: `{"success":true,"message":"API is running"}`

## 🚨 If Connection Fails

### Error: "Connection failed: Access denied"
- Check username & password in `database.php`
- Verify MySQL user exists & has privileges
- Make sure MySQL service is running

### Error: "Unknown database 'lyncakes_db'"
- Run: `php api/setup.php`
- Or manually create database in phpMyAdmin

### Error: Can't connect to MySQL server
- Verify MySQL is running (check XAMPP panel)
- Check host is correct (localhost or IP)
- Check port is 3306

## 🔐 Security Note

- ⚠️ Do NOT commit `database.php` with real credentials
- Use environment variables for production
- Change default admin password immediately

---

**Next:** Run `php api/setup.php` to setup database
