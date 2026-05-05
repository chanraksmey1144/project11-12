# 🚀 Quick Start Guide - Restaurant Ordering System

## ✨ What You Get

A complete, production-ready Laravel restaurant ordering system with:
- ✅ 40+ API endpoints
- ✅ Full authentication system
- ✅ Order management
- ✅ Reservation system  
- ✅ Admin dashboard
- ✅ Real-time table tracking
- ✅ Statistics & reporting
- ✅ Complete documentation

---

## 📊 Database Status

```
✅ Users:       7 (1 admin, 1 staff, 5 customers)
✅ Categories:  6 (Appetizers, Main, Salads, Desserts, Beverages, Soups)
✅ Menu Items:  12 items across all categories
✅ Tables:      20 tables with varying capacities
✅ Settings:    9 configuration keys
✅ Migrations:  13 tables created successfully
```

---

## 🎯 Start Using the System

### Step 1: Start Laravel Server (Already Running)
```bash
php artisan serve
# Server: http://127.0.0.1:8000
# API Base: http://127.0.0.1:8000/api/v1
```

### Step 2: Test Login with Customer Account
```bash
# Email: customer1@restaurant.local
# Password: password
```

### Step 3: Make Your First API Call

**Get All Categories:**
```bash
curl http://127.0.0.1:8000/api/v1/categories
```

**Response:**
```json
{
  "data": [
    {
      "id": 1,
      "name": "Appetizers",
      "available_items_count": 2,
      ...
    },
    ...
  ]
}
```

---

## 🔑 Test Accounts

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@restaurant.local | password |
| Staff | staff@restaurant.local | password |
| Customer | customer1@restaurant.local | password |
| Customer | customer2@restaurant.local | password |
| Customer | customer3@restaurant.local | password |
| Customer | customer4@restaurant.local | password |
| Customer | customer5@restaurant.local | password |

---

## 📝 Quick API Examples

### 1. User Login
```bash
curl -X POST http://127.0.0.1:8000/api/v1/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "customer1@restaurant.local",
    "password": "password"
  }'
```

### 2. Get User Profile
```bash
# Replace TOKEN with token from login response
curl -X GET http://127.0.0.1:8000/api/v1/user \
  -H "Authorization: Bearer TOKEN"
```

### 3. Get Menu Items
```bash
curl -X GET "http://127.0.0.1:8000/api/v1/menu-items?category=main-courses"
```

### 4. Create an Order
```bash
curl -X POST http://127.0.0.1:8000/api/v1/orders \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer TOKEN" \
  -d '{
    "type": "takeaway",
    "customer_name": "John Doe",
    "customer_phone": "555-1234",
    "payment_method": "cash",
    "items": [
      {
        "menu_item_id": 1,
        "quantity": 2
      }
    ]
  }'
```

### 5. Create a Reservation
```bash
curl -X POST http://127.0.0.1:8000/api/v1/reservations \
  -H "Content-Type: application/json" \
  -d '{
    "table_id": 1,
    "customer_name": "Jane Doe",
    "customer_email": "jane@example.com",
    "customer_phone": "555-5678",
    "guests": 4,
    "reservation_date": "2026-05-15",
    "reservation_time": "19:00"
  }'
```

### 6. Admin: List All Orders
```bash
curl -X GET http://127.0.0.1:8000/api/v1/admin/orders \
  -H "Authorization: Bearer ADMIN_TOKEN"
```

### 7. Admin: Get Order Statistics
```bash
curl -X GET "http://127.0.0.1:8000/api/v1/admin/orders/stats?start_date=2026-04-01&end_date=2026-04-30" \
  -H "Authorization: Bearer ADMIN_TOKEN"
```

---

## 📖 Full Documentation

For complete API documentation, see:
- **[API_DOCUMENTATION.md](API_DOCUMENTATION.md)** - All endpoints with examples
- **[SETUP_GUIDE.md](SETUP_GUIDE.md)** - Installation & configuration
- **[DEVELOPMENT_COMPLETE.md](DEVELOPMENT_COMPLETE.md)** - Project summary

---

## 🎨 Frontend Integration Tips

### Common Endpoints for Frontend

**Home/Catalog Page:**
```
GET /categories              - Get all categories
GET /menu-items              - Get all menu items
GET /public-settings         - Get restaurant info
```

**Menu Item Details:**
```
GET /menu-items/{slug}       - Get specific item with related items
```

**User Pages (Login Required):**
```
POST /auth/login             - User login
GET /user                    - Get user profile
GET /orders                  - User's orders
GET /reservations            - User's reservations
```

**Checkout:**
```
POST /orders                 - Create order
GET /tables                  - Get available tables
```

**Admin Dashboard:**
```
GET /admin/categories        - Manage categories
GET /admin/menu-items        - Manage menu items
GET /admin/tables            - Manage tables
GET /admin/orders            - All orders
GET /admin/orders/stats      - Order statistics
GET /admin/reservations      - All reservations
```

---

## 🔄 Reset Database (if needed)

```bash
php artisan migrate:fresh --seed
```

This will:
- Drop all tables
- Run all migrations
- Seed sample data
- Reset to initial state

---

## 🛠️ Common Tasks

### Check Database Connection
```bash
php artisan db:show
```

### View Available Routes
```bash
php artisan route:list
```

### Clear All Caches
```bash
php artisan cache:clear
php artisan config:clear
```

### Generate New App Key (if needed)
```bash
php artisan key:generate
```

---

## 📊 Sample Data Available

### Menu Categories
- Appetizers (2 items)
- Main Courses (3 items)
- Salads (2 items)
- Desserts (2 items)
- Beverages (2 items)
- Soups (1 item)

### Available Tables
- 20 tables total
- Capacities: 2, 4, and 6 seats
- All initially available

### Sample Menu Items
- Garlic Bread ($4.99)
- Mozzarella Sticks ($5.99)
- Grilled Salmon ($18.99)
- Ribeye Steak ($24.99)
- Chocolate Lava Cake ($7.99)
- Caesar Salad ($8.99)
- And more...

---

## ✅ What's Implemented

- [x] User registration and login
- [x] Role-based access control
- [x] Menu management
- [x] Category management
- [x] Order creation and tracking
- [x] Reservation system
- [x] Table management
- [x] Admin statistics
- [x] Payment tracking
- [x] Order status workflow
- [x] Tax calculation
- [x] Delivery fee support
- [x] Search and filtering
- [x] Pagination
- [x] Error handling
- [x] Input validation

---

## 🚀 Next Steps

1. **Test the API** - Use the examples above with your preferred tool (Postman, Insomnia, etc.)
2. **Read the docs** - Check API_DOCUMENTATION.md for all endpoints
3. **Build your frontend** - React, Vue, Flutter, etc.
4. **Customize** - Add your branding and specific features
5. **Deploy** - Follow Laravel deployment guides

---

## 💡 Pro Tips

### Use Postman for Testing
1. Import API endpoints as a collection
2. Create environment variables for base URL and token
3. Test all endpoints easily

### Monitor Logs
```bash
tail -f storage/logs/laravel.log
```

### Use Tinker for Quick Testing
```bash
php artisan tinker
> App\Models\Order::count()
> App\Models\User::first()
```

### Create Admin User Quickly
```bash
php artisan tinker
> App\Models\User::create(['name' => 'Admin', 'email' => 'admin2@test.com', 'password' => bcrypt('password'), 'role' => 'admin'])
```

---

## 🎓 Learning Resources

- [Laravel Documentation](https://laravel.com/docs)
- [Laravel Sanctum](https://laravel.com/docs/sanctum)
- [Eloquent ORM](https://laravel.com/docs/eloquent)
- [RESTful API Design](https://restfulapi.net/)

---

## 🆘 Troubleshooting

### Server won't start
```bash
# Check if port 8000 is in use
# Use different port: php artisan serve --port=8001
```

### Database errors
```bash
# Reset database
php artisan migrate:fresh --seed
```

### Authentication failing
```bash
# Ensure token is in Authorization header
# Format: Authorization: Bearer YOUR_TOKEN
```

### CORS errors
```bash
# Check config/cors.php for allowed origins
```

---

## 📞 Quick Reference

| Task | Command |
|------|---------|
| Start server | `php artisan serve` |
| Reset DB | `php artisan migrate:fresh --seed` |
| Run Tinker | `php artisan tinker` |
| Clear cache | `php artisan cache:clear` |
| View routes | `php artisan route:list` |
| Generate key | `php artisan key:generate` |

---

## 🎉 You're All Set!

Your restaurant ordering system is ready to use. Start making API calls and building your frontend!

**Questions?** Check the documentation files or tinker with the code.

**Happy coding! 🚀**
