#!/bin/bash

# Restaurant Ordering System - API Test Script
# This script tests all major API endpoints

BASE_URL="http://127.0.0.1:8000/api/v1"
TOKEN=""

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

echo "======================================"
echo "Restaurant Ordering System - API Tests"
echo "======================================"
echo ""

# Test 1: Login
echo -e "${YELLOW}[Test 1] User Login${NC}"
response=$(curl -s -X POST "$BASE_URL/auth/login" \
  -H "Content-Type: application/json" \
  -d '{
    "email": "customer1@restaurant.local",
    "password": "password"
  }')

TOKEN=$(echo $response | grep -o '"token":"[^"]*"' | cut -d'"' -f4)

if [ -z "$TOKEN" ]; then
  echo -e "${RED}✗ Login failed${NC}"
  echo "Response: $response"
  exit 1
else
  echo -e "${GREEN}✓ Login successful${NC}"
  echo "Token: ${TOKEN:0:20}..."
fi
echo ""

# Test 2: Get User Profile
echo -e "${YELLOW}[Test 2] Get User Profile${NC}"
response=$(curl -s -X GET "$BASE_URL/user" \
  -H "Authorization: Bearer $TOKEN")

if echo $response | grep -q '"email"'; then
  echo -e "${GREEN}✓ User profile retrieved${NC}"
  echo $response | grep -o '"name":"[^"]*"' | head -1
else
  echo -e "${RED}✗ User profile retrieval failed${NC}"
fi
echo ""

# Test 3: Get Categories
echo -e "${YELLOW}[Test 3] Get Categories${NC}"
response=$(curl -s -X GET "$BASE_URL/categories")

if echo $response | grep -q '"name"'; then
  count=$(echo $response | grep -o '"id":' | wc -l)
  echo -e "${GREEN}✓ Retrieved $count categories${NC}"
else
  echo -e "${RED}✗ Failed to retrieve categories${NC}"
fi
echo ""

# Test 4: Get Menu Items
echo -e "${YELLOW}[Test 4] Get Menu Items${NC}"
response=$(curl -s -X GET "$BASE_URL/menu-items?per_page=5")

if echo $response | grep -q '"name"'; then
  echo -e "${GREEN}✓ Retrieved menu items${NC}"
else
  echo -e "${RED}✗ Failed to retrieve menu items${NC}"
fi
echo ""

# Test 5: Get Tables
echo -e "${YELLOW}[Test 5] Get Available Tables${NC}"
response=$(curl -s -X GET "$BASE_URL/tables")

if echo $response | grep -q '"name"'; then
  echo -e "${GREEN}✓ Retrieved available tables${NC}"
else
  echo -e "${RED}✗ Failed to retrieve tables${NC}"
fi
echo ""

# Test 6: Get Admin Token
echo -e "${YELLOW}[Test 6] Admin Login${NC}"
admin_response=$(curl -s -X POST "$BASE_URL/auth/login" \
  -H "Content-Type: application/json" \
  -d '{
    "email": "admin@restaurant.local",
    "password": "password"
  }')

ADMIN_TOKEN=$(echo $admin_response | grep -o '"token":"[^"]*"' | cut -d'"' -f4)

if [ -z "$ADMIN_TOKEN" ]; then
  echo -e "${RED}✗ Admin login failed${NC}"
else
  echo -e "${GREEN}✓ Admin login successful${NC}"
fi
echo ""

# Test 7: Admin - Get Categories
echo -e "${YELLOW}[Test 7] Admin - List Categories${NC}"
response=$(curl -s -X GET "$BASE_URL/admin/categories" \
  -H "Authorization: Bearer $ADMIN_TOKEN")

if echo $response | grep -q '"name"'; then
  echo -e "${GREEN}✓ Admin retrieved categories${NC}"
else
  echo -e "${RED}✗ Admin failed to retrieve categories${NC}"
fi
echo ""

# Test 8: Admin - Get Tables
echo -e "${YELLOW}[Test 8] Admin - List Tables${NC}"
response=$(curl -s -X GET "$BASE_URL/admin/tables" \
  -H "Authorization: Bearer $ADMIN_TOKEN")

if echo $response | grep -q '"name"'; then
  echo -e "${GREEN}✓ Admin retrieved tables${NC}"
else
  echo -e "${RED}✗ Admin failed to retrieve tables${NC}"
fi
echo ""

# Test 9: Create Order
echo -e "${YELLOW}[Test 9] Create Order (Takeaway)${NC}"
response=$(curl -s -X POST "$BASE_URL/orders" \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer $TOKEN" \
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
  }')

if echo $response | grep -q '"order_number"'; then
  echo -e "${GREEN}✓ Order created successfully${NC}"
  echo $response | grep -o '"order_number":"[^"]*"' | head -1
else
  echo -e "${RED}✗ Failed to create order${NC}"
  echo "Response: $response"
fi
echo ""

# Test 10: Get Orders
echo -e "${YELLOW}[Test 10] Get User Orders${NC}"
response=$(curl -s -X GET "$BASE_URL/orders" \
  -H "Authorization: Bearer $TOKEN")

if echo $response | grep -q '"order_number"'; then
  echo -e "${GREEN}✓ Retrieved user orders${NC}"
else
  echo -e "${RED}✗ Failed to retrieve orders${NC}"
fi
echo ""

# Test 11: Create Reservation
echo -e "${YELLOW}[Test 11] Create Reservation${NC}"
response=$(curl -s -X POST "$BASE_URL/reservations" \
  -H "Content-Type: application/json" \
  -d '{
    "table_id": 1,
    "customer_name": "Jane Doe",
    "customer_email": "jane@example.com",
    "customer_phone": "555-5678",
    "guests": 4,
    "reservation_date": "2026-05-15",
    "reservation_time": "19:00"
  }')

if echo $response | grep -q '"id"'; then
  echo -e "${GREEN}✓ Reservation created successfully${NC}"
else
  echo -e "${RED}✗ Failed to create reservation${NC}"
fi
echo ""

# Test 12: Public Settings
echo -e "${YELLOW}[Test 12] Get Public Settings${NC}"
response=$(curl -s -X GET "$BASE_URL/public-settings")

if echo $response | grep -q '"site_name"'; then
  echo -e "${GREEN}✓ Retrieved public settings${NC}"
else
  echo -e "${RED}✗ Failed to retrieve public settings${NC}"
fi
echo ""

echo "======================================"
echo -e "${GREEN}All tests completed!${NC}"
echo "======================================"
