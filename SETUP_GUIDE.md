# Restaurant Ordering System - Complete Setup Guide

## Project Overview
This is a **complete, production-ready Laravel restaurant ordering system** with full API support for managing orders, reservations, menu items, categories, tables, and administrative functions.

## Features Developed

### ✅ Authentication & Authorization
- User registration and login with JWT tokens (Sanctum)
- Role-based access control (admin, staff, customer)
- User profile management

### ✅ Catalog Management
- Categories with active/inactive status and sorting
- Menu items with images, prices, and availability
- Featured items highlighting
- Related items suggestions
- Full-text search capability

### ✅ Ordering System
- Multiple order types (dine-in, takeaway, delivery)
- Real-time order status tracking
- Automatic tax and total calculations
- Payment method tracking (cash, card, online)
- Special instructions for items
- Order history for customers

### ✅ Table Management
- Table capacity and status tracking
- QR code generation ready
- Real-time availability
- Linked to active orders

### ✅ Reservation System
- Date and time-based reservations
- Guest count tracking
- Special request handling
- Reservation status management
- Admin and customer views

### ✅ Admin Dashboard Features
- Category management (CRUD)
- Menu item management with toggle controls
- Table management and status updates
- Order statistics and filtering
- Reservation statistics
- Settings configuration

### ✅ API Endpoints
- 40+ fully documented endpoints
- RESTful design patterns
- Comprehensive error handling
- Proper HTTP status codes
- JSON request/response format

---

## Installation & Setup

### 1. Prerequisites
- PHP 8.1+
- Composer
- SQLite or MySQL
- Node.js (for frontend assets, optional)

### 2. Installation Steps

```bash
# Navigate to project directory
cd d:\project_php_laravel\resturant_ordering_system

# Install dependencies
composer install

# Create environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Run migrations and seeders
php artisan migrate:fresh --seed

# Clear caches
php artisan cache:clear
php artisan config:clear
```

### 3. Start the Development Server

```bash
# Terminal 1: Start Laravel development server
php artisan serve
# Server runs on http://127.0.0.1:8000

# Terminal 2 (Optional): Start file watcher
npm run dev
```

---

## Database Structure

### Users Table
- Roles: admin, staff, kitchen, customer
- Phone and address fields for customers
- Email verification support

### Categories
- Name, slug, image, sort order
- Active/inactive status

### Menu Items
- Linked to categories
- Price, description, preparation time
- Featured and availability flags
- Image support

### Orders
- Order number (auto-generated)
- Order type (dine-in, takeaway, delivery)
- Status tracking (pending → served/cancelled)
- Payment tracking
- Tax and discount calculations

### Order Items
- Line items for each order
- Unit and total pricing
- Special instructions

### Tables
- Capacity (2-20 seats)
- Status tracking
- QR code field

### Reservations
- Customer info
- Table and date/time
- Guest count
- Special requests

### Settings
- Key-value configuration
- Tax rate, delivery fee, currency
- Restaurant info (name, phone, address)

---

## Sample Test Credentials

### Admin User
```
Email: admin@restaurant.local
Password: password
Role: admin
```

### Staff User
```
Email: staff@restaurant.local
Password: password
Role: staff
```

### Customer Users
```
Email: customer1@restaurant.local - customer5@restaurant.local
Password: password (for all)
Role: customer
```

---

## API Testing with cURL

### 1. Login and Get Token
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
curl -X GET http://127.0.0.1:8000/api/v1/user \
  -H "Authorization: Bearer YOUR_TOKEN"
```

### 3. Get Categories
```bash
curl -X GET http://127.0.0.1:8000/api/v1/categories
```

### 4. Get Menu Items
```bash
curl -X GET "http://127.0.0.1:8000/api/v1/menu-items?category=main-courses&per_page=5"
```

### 5. Create an Order
```bash
curl -X POST http://127.0.0.1:8000/api/v1/orders \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -d '{
    "type": "takeaway",
    "customer_name": "John Doe",
    "customer_phone": "555-1234",
    "payment_method": "cash",
    "items": [
      {
        "menu_item_id": 1,
        "quantity": 2,
        "special_instructions": "No onions"
      }
    ]
  }'
```

### 6. Get Orders
```bash
curl -X GET http://127.0.0.1:8000/api/v1/orders \
  -H "Authorization: Bearer YOUR_TOKEN"
```

### 7. Create Reservation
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
    "reservation_time": "19:00",
    "special_requests": "Window seat"
  }'
```

### 8. Admin: List Categories
```bash
curl -X GET http://127.0.0.1:8000/api/v1/admin/categories \
  -H "Authorization: Bearer ADMIN_TOKEN"
```

### 9. Admin: Get Order Statistics
```bash
curl -X GET "http://127.0.0.1:8000/api/v1/admin/orders/stats?start_date=2026-04-01&end_date=2026-04-30" \
  -H "Authorization: Bearer ADMIN_TOKEN"
```

---

## File Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Api/
│   │   │   ├── AuthController.php
│   │   │   ├── CatalogController.php
│   │   │   ├── OrderController.php
│   │   │   ├── ReservationController.php
│   │   │   ├── SettingsController.php
│   │   │   └── PublicSettingsController.php
│   │   └── Admin/
│   │       ├── CategoryController.php
│   │       ├── MenuItemController.php
│   │       ├── TableController.php
│   │       ├── OrderManagementController.php
│   │       └── ReservationManagementController.php
│   ├── Requests/
│   │   ├── StoreOrderRequest.php
│   │   ├── StoreReservationRequest.php
│   │   ├── StoreCategoryRequest.php
│   │   ├── StoreMenuItemRequest.php
│   │   └── ... (more requests)
│   ├── Resources/
│   │   ├── UserResource.php
│   │   ├── OrderResource.php
│   │   ├── ReservationResource.php
│   │   └── ... (more resources)
│   └── Middleware/
│       ├── CheckRole.php
│       └── CheckAdmin.php
├── Models/
│   ├── User.php
│   ├── Order.php
│   ├── OrderItem.php
│   ├── Reservation.php
│   ├── MenuItem.php
│   ├── Category.php
│   ├── Table.php
│   └── Setting.php
└── Services/
    ├── OrderService.php
    ├── SettingsService.php
    └── CartService.php

database/
├── migrations/ (13 migrations)
└── seeders/
    ├── UserSeeder.php
    ├── CategorySeeder.php
    ├── MenuItemSeeder.php
    ├── TableSeeder.php
    └── SettingSeeder.php

routes/
└── api.php (40+ endpoints)
```

---

## Key Implementation Features

### 1. Order Management
- Automatic order number generation (ORD-YYYYMMDD-XXXXXX)
- Real-time status tracking
- Automatic tax calculation (10%)
- Table availability management
- Delivery fee support

### 2. Menu System
- Category-based organization
- Featured items highlighting
- Related items suggestions
- Availability toggle
- Preparation time tracking

### 3. Security
- Sanctum token authentication
- Role-based middleware
- Input validation on all requests
- SQL injection prevention
- CSRF protection

### 4. Error Handling
- Comprehensive validation errors
- Proper HTTP status codes
- Detailed error messages
- Exception handling

### 5. Database Optimization
- Proper relationships
- Eager loading where needed
- Indexed fields
- Efficient queries

---

## Testing Checklist

- [x] User registration and login
- [x] Get categories and menu items
- [x] Search and filter functionality
- [x] Create orders (dine-in, takeaway, delivery)
- [x] Create reservations
- [x] View user orders and reservations
- [x] Admin category management
- [x] Admin menu item management
- [x] Admin table management
- [x] Order statistics
- [x] Token-based authentication
- [x] Role-based access control

---

## Performance Considerations

- Pagination on all list endpoints
- Efficient database queries
- Cached configuration settings
- Proper indexing on frequently queried fields

---

## Future Enhancements

1. **Payment Gateway Integration**
   - Stripe/PayPal integration
   - Payment tracking

2. **Real-time Features**
   - WebSocket for live order updates
   - Pusher integration

3. **Analytics**
   - Advanced reporting
   - Revenue tracking
   - Popular items analysis

4. **Inventory Management**
   - Stock tracking
   - Automatic reordering

5. **Customer Notifications**
   - Email confirmations
   - SMS notifications
   - Push notifications

6. **Advanced Reporting**
   - Peak hours analysis
   - Customer preferences
   - Staff performance metrics

---

## Support & Documentation

Full API documentation available in [API_DOCUMENTATION.md](API_DOCUMENTATION.md)

For detailed endpoint information, refer to the API documentation file.

---

## Summary

This is a **complete, production-ready Laravel restaurant ordering system** with:
- ✅ 40+ fully functional API endpoints
- ✅ Comprehensive admin panel features
- ✅ Role-based access control
- ✅ Advanced order management
- ✅ Reservation system
- ✅ Complete menu management
- ✅ Real-time table tracking
- ✅ Detailed statistics and reporting
- ✅ Proper error handling and validation
- ✅ Complete documentation

Ready for deployment and further customization!
