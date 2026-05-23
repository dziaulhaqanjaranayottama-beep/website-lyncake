# API Testing Guide - Postman Collection

## 📥 Import Collection ke Postman

1. Download Postman di: https://www.postman.com/downloads/
2. Buka Postman
3. Click "Import" → "Paste raw text"
4. Copy-paste JSON di bawah

## 🔗 JSON Collection

```json
{
  "info": {
    "name": "LynCakes API",
    "description": "Collection untuk testing LynCakes Backend API",
    "version": "1.0"
  },
  "item": [
    {
      "name": "Authentication",
      "item": [
        {
          "name": "Register",
          "request": {
            "method": "POST",
            "header": [{"key": "Content-Type", "value": "application/json"}],
            "body": {
              "mode": "raw",
              "raw": "{\"name\": \"Test User\", \"email\": \"test@example.com\", \"password\": \"test123456\", \"phone\": \"081234567890\"}"
            },
            "url": {"raw": "http://localhost/Lyncake/api/auth/register", "protocol": "http", "host": ["localhost"], "path": ["Lyncake", "api", "auth", "register"]}
          }
        },
        {
          "name": "Login",
          "request": {
            "method": "POST",
            "header": [{"key": "Content-Type", "value": "application/json"}],
            "body": {
              "mode": "raw",
              "raw": "{\"email\": \"admin@lyncakes.com\", \"password\": \"admin123\"}"
            },
            "url": {"raw": "http://localhost/Lyncake/api/auth/login", "protocol": "http", "host": ["localhost"], "path": ["Lyncake", "api", "auth", "login"]}
          }
        },
        {
          "name": "Get Current User",
          "request": {
            "method": "GET",
            "header": [{"key": "Authorization", "value": "Bearer {{token}}"}],
            "url": {"raw": "http://localhost/Lyncake/api/auth/me", "protocol": "http", "host": ["localhost"], "path": ["Lyncake", "api", "auth", "me"]}
          }
        },
        {
          "name": "Logout",
          "request": {
            "method": "POST",
            "header": [{"key": "Authorization", "value": "Bearer {{token}}"}],
            "url": {"raw": "http://localhost/Lyncake/api/auth/logout", "protocol": "http", "host": ["localhost"], "path": ["Lyncake", "api", "auth", "logout"]}
          }
        }
      ]
    },
    {
      "name": "Products",
      "item": [
        {
          "name": "Get All Products",
          "request": {
            "method": "GET",
            "url": {"raw": "http://localhost/Lyncake/api/products/list?tag=all", "protocol": "http", "host": ["localhost"], "path": ["Lyncake", "api", "products", "list"], "query": [{"key": "tag", "value": "all"}]}
          }
        },
        {
          "name": "Get Product Detail",
          "request": {
            "method": "GET",
            "url": {"raw": "http://localhost/Lyncake/api/products/detail?id=1", "protocol": "http", "host": ["localhost"], "path": ["Lyncake", "api", "products", "detail"], "query": [{"key": "id", "value": "1"}]}
          }
        },
        {
          "name": "Add Product (Admin)",
          "request": {
            "method": "POST",
            "header": [{"key": "Content-Type", "value": "application/json"}, {"key": "Authorization", "value": "Bearer {{token}}"}],
            "body": {
              "mode": "raw",
              "raw": "{\"name\": \"New Cake\", \"price\": 60000, \"description\": \"New product\", \"tag\": \"trending\"}"
            },
            "url": {"raw": "http://localhost/Lyncake/api/products/add", "protocol": "http", "host": ["localhost"], "path": ["Lyncake", "api", "products", "add"]}
          }
        }
      ]
    },
    {
      "name": "Orders",
      "item": [
        {
          "name": "Create Order",
          "request": {
            "method": "POST",
            "header": [{"key": "Content-Type", "value": "application/json"}, {"key": "Authorization", "value": "Bearer {{token}}"}],
            "body": {
              "mode": "raw",
              "raw": "{\"items\": [{\"product_id\": 1, \"quantity\": 2, \"price\": 47000}], \"total_amount\": 94000, \"payment_method\": \"transfer\", \"delivery_type\": \"pickup\", \"customer_name\": \"John Doe\", \"customer_phone\": \"081234567890\", \"customer_address\": \"Jl. Merdeka\", \"customer_city\": \"Jakarta\", \"customer_postal_code\": \"12345\"}"
            },
            "url": {"raw": "http://localhost/Lyncake/api/orders/create", "protocol": "http", "host": ["localhost"], "path": ["Lyncake", "api", "orders", "create"]}
          }
        },
        {
          "name": "Get My Orders",
          "request": {
            "method": "GET",
            "header": [{"key": "Authorization", "value": "Bearer {{token}}"}],
            "url": {"raw": "http://localhost/Lyncake/api/orders/my-orders", "protocol": "http", "host": ["localhost"], "path": ["Lyncake", "api", "orders", "my-orders"]}
          }
        },
        {
          "name": "Get All Orders (Admin)",
          "request": {
            "method": "GET",
            "header": [{"key": "Authorization", "value": "Bearer {{token}}"}],
            "url": {"raw": "http://localhost/Lyncake/api/orders/all?status=proses", "protocol": "http", "host": ["localhost"], "path": ["Lyncake", "api", "orders", "all"], "query": [{"key": "status", "value": "proses"}]}
          }
        }
      ]
    },
    {
      "name": "Reviews",
      "item": [
        {
          "name": "Add Review",
          "request": {
            "method": "POST",
            "header": [{"key": "Content-Type", "value": "application/json"}, {"key": "Authorization", "value": "Bearer {{token}}"}],
            "body": {
              "mode": "raw",
              "raw": "{\"name\": \"John\", \"rating\": 5, \"comment\": \"Enak banget!\"}"
            },
            "url": {"raw": "http://localhost/Lyncake/api/reviews/add?product_id=1", "protocol": "http", "host": ["localhost"], "path": ["Lyncake", "api", "reviews", "add"], "query": [{"key": "product_id", "value": "1"}]}
          }
        },
        {
          "name": "Get Product Reviews",
          "request": {
            "method": "GET",
            "url": {"raw": "http://localhost/Lyncake/api/reviews/product?product_id=1", "protocol": "http", "host": ["localhost"], "path": ["Lyncake", "api", "reviews", "product"], "query": [{"key": "product_id", "value": "1"}]}
          }
        },
        {
          "name": "Get Pending Reviews (Admin)",
          "request": {
            "method": "GET",
            "header": [{"key": "Authorization", "value": "Bearer {{token}}"}],
            "url": {"raw": "http://localhost/Lyncake/api/reviews/pending", "protocol": "http", "host": ["localhost"], "path": ["Lyncake", "api", "reviews", "pending"]}
          }
        }
      ]
    }
  ]
}
```

## 🔐 Setup Variables

1. In Postman, click gear icon → "Manage Environments"
2. Create new environment: "LynCakes Dev"
3. Add variable: `token` (copy from login response)
4. Set current environment to "LynCakes Dev"

## 🧪 Testing Flow

1. **Register New User**
   - Send POST to `auth/register`
   - Use unique email each time

2. **Login**
   - Send POST to `auth/login`
   - Copy `token` from response
   - Paste into `{{token}}` variable

3. **Get Products**
   - Send GET to `products/list`
   - Test filters: `?tag=trending`, `?tag=best`

4. **Create Order**
   - Send POST to `orders/create`
   - Include token header
   - Use product IDs from products list

5. **Check Order**
   - Send GET to `orders/my-orders`
   - Should see your created order

## 📊 Response Examples

### Successful Login
```json
{
  "success": true,
  "token": "abc123xyz...",
  "user": {
    "id": 1,
    "name": "John Doe",
    "email": "john@example.com",
    "role": "user"
  }
}
```

### Product List
```json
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
      "description": "..."
    }
  ]
}
```

## 🐛 Troubleshooting

### "Authorization failed" (401)
- Make sure you copied token correctly
- Token might be expired (login again)
- Check `Authorization` header format: `Bearer {token}`

### "Bad request" (400)
- Check JSON syntax is correct
- Verify all required fields are present
- Check data types match API spec

### "Forbidden" (403)
- Only admin can access certain endpoints
- Use admin token for admin endpoints
- Check user role

## 📚 API Documentation

Full endpoint documentation: `/api/README.md`

---

**Happy Testing!** 🚀
