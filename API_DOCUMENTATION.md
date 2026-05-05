# Restaurant Ordering System - API Documentation

## Base URL
```
http://127.0.0.1:8000/api/v1
```

## Authentication
The API uses **Laravel Sanctum** for token-based authentication. Include the token in the `Authorization` header:
```
Authorization: Bearer {token}
```

---

## Public Endpoints

### Authentication

#### Register
- **POST** `/auth/register`
- **Body:**
```json
{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password",
  "password_confirmation": "password",
  "phone": "555-1234",
  "address": "123 Main Street"
}
```

#### Login
- **POST** `/auth/login`
- **Body:**
```json
{
  "email": "john@example.com",
  "password": "password"
}
```

### Catalog

#### Get Categories
- **GET** `/categories`
- **Response:** List of active categories with item counts

#### Get Menu Items
- **GET** `/menu-items`
- **Query Parameters:**
  - `category`: Filter by category slug
  - `search`: Search by name/description
  - `featured`: true/false
  - `sort`: latest, price_asc, price_desc, name
  - `per_page`: Items per page (default: 12)

#### Get Menu Item Details
- **GET** `/menu-items/{slug}`
- **Response:** Detailed item info with related items

#### Get Available Tables
- **GET** `/tables`
- **Query Parameters:**
  - `available_only`: true/false (default: true)

#### Public Settings
- **GET** `/public-settings`
- **Response:** Non-sensitive restaurant settings

---

## Authenticated Endpoints (Require Token)

### User Profile
- **GET** `/user`
- **Response:** Current user information

### Orders

#### List User Orders
- **GET** `/orders`
- **Query Parameters:**
  - `status`: Filter by status
  - `per_page`: Items per page

#### Create Order
- **POST** `/orders`
- **Body:**
```json
{
  "type": "dine_in|takeaway|delivery",
  "table_id": 1,
  "customer_name": "John Doe",
  "customer_phone": "555-1234",
  "customer_email": "john@example.com",
  "payment_method": "cash|card|online",
  "delivery_address": "123 Main St",
  "notes": "No onions please",
  "items": [
    {
      "menu_item_id": 1,
      "quantity": 2,
      "special_instructions": "Extra sauce"
    }
  ]
}
```

#### Get Order Details
- **GET** `/orders/{id}`
- **Response:** Order with items and table info

### Reservations

#### List User Reservations
- **GET** `/reservations`
- **Query Parameters:**
  - `status`: Filter by status
  - `per_page`: Items per page

#### Create Reservation
- **POST** `/reservations`
- **Body:**
```json
{
  "table_id": 1,
  "customer_name": "John Doe",
  "customer_email": "john@example.com",
  "customer_phone": "555-1234",
  "guests": 4,
  "reservation_date": "2026-05-01",
  "reservation_time": "19:00",
  "special_requests": "Window seat if possible"
}
```

#### Get Reservation Details
- **GET** `/reservations/{id}`

### Logout
- **POST** `/auth/logout`
- **Response:** Success message

---

## Admin Endpoints (Requires Admin Role)

### Categories

#### List Categories
- **GET** `/admin/categories`

#### Create Category
- **POST** `/admin/categories`
- **Body:**
```json
{
  "name": "Appetizers",
  "slug": "appetizers",
  "is_active": true,
  "sort_order": 1
}
```

#### Update Category
- **PUT** `/admin/categories/{id}`

#### Delete Category
- **DELETE** `/admin/categories/{id}`

### Menu Items

#### List Menu Items
- **GET** `/admin/menu-items`

#### Create Menu Item
- **POST** `/admin/menu-items`
- **Body:**
```json
{
  "category_id": 1,
  "name": "Grilled Salmon",
  "slug": "grilled-salmon",
  "description": "Fresh salmon fillet",
  "price": 24.99,
  "is_featured": true,
  "is_available": true,
  "preparation_time": 20
}
```

#### Toggle Availability
- **POST** `/admin/menu-items/{id}/toggle-availability`

#### Toggle Featured
- **POST** `/admin/menu-items/{id}/toggle-featured`

### Tables

#### List Tables
- **GET** `/admin/tables`

#### Create Table
- **POST** `/admin/tables`
- **Body:**
```json
{
  "name": "Table 1",
  "capacity": 4,
  "status": "available"
}
```

#### Update Table Status
- **POST** `/admin/tables/{id}/status`
- **Body:**
```json
{
  "status": "available|occupied|reserved|maintenance"
}
```

### Orders Management

#### List Orders
- **GET** `/admin/orders`

#### Get Order Statistics
- **GET** `/admin/orders/stats`
- **Query Parameters:**
  - `start_date`: Start date (YYYY-MM-DD)
  - `end_date`: End date (YYYY-MM-DD)

#### Update Order
- **PUT** `/admin/orders/{id}`
- **Body:**
```json
{
  "status": "pending|confirmed|preparing|ready|served|delivered|cancelled",
  "payment_status": "unpaid|partial|paid"
}
```

### Reservations Management

#### List Reservations
- **GET** `/admin/reservations`

#### Get Reservation Statistics
- **GET** `/admin/reservations/stats`

---

## Error Responses

### Validation Error (422)
```json
{
  "message": "Validation failed",
  "errors": {
    "email": ["The email field is required."]
  }
}
```

### Unauthorized (401)
```json
{
  "message": "Unauthenticated."
}
```

### Forbidden (403)
```json
{
  "message": "Unauthorized"
}
```

### Not Found (404)
```json
{
  "message": "Not found"
}
```

---

## Order Statuses
- `pending` - Order received, awaiting confirmation
- `confirmed` - Order confirmed by restaurant
- `preparing` - Order being prepared in kitchen
- `ready` - Order ready for pickup/delivery
- `served` - Order served to customer
- `delivered` - Order delivered
- `cancelled` - Order cancelled

## Reservation Statuses
- `pending` - Waiting for confirmation
- `confirmed` - Reservation confirmed
- `completed` - Reservation completed
- `cancelled` - Reservation cancelled

## User Roles
- `customer` - Regular customer
- `staff` - Restaurant staff member
- `admin` - Administrator
- `kitchen` - Kitchen staff

---

## Sample Users (After Seeding)

| Email | Password | Role |
|-------|----------|------|
| admin@restaurant.local | password | admin |
| staff@restaurant.local | password | staff |
| customer1@restaurant.local | password | customer |

