# Fashion Inventory API

## Project Description

Fashion Inventory API is a Laravel Backend API designed for managing a women's fashion store inventory.

The system allows administrators to manage categories, suppliers, customers, products, and customer orders. It also provides inventory tracking, automatic discount calculation, stock management, dashboard statistics, and business reports.

---

## Technologies Used

- Laravel
- PHP
- MySQL
- Laravel Passport
- Postman
- Git & GitHub

---

## Main Features

### Authentication

- Register
- Login
- Logout
- User Profile
- Token Authentication

### Categories

- Create Category
- Update Category
- Delete Category
- View Categories
- View Category Products

### Suppliers

- Create Supplier
- Update Supplier
- Delete Supplier
- View Suppliers
- View Supplier Products

### Customers

- Create Customer
- Update Customer
- Delete Customer
- View Customers
- Customer Order History

### Products

- Product CRUD
- Search Products
- Filter Products
- Automatic Final Price Calculation
- Discount Management
- Low Stock Detection
- Out of Stock Detection

### Orders

- Create Orders
- Calculate Item Subtotal
- Calculate Total Amount
- Reduce Product Quantity
- Prevent Ordering More Than Available Stock

### Dashboard

- Total Products
- Total Categories
- Total Suppliers
- Total Customers
- Total Orders
- Total Revenue
- Low Stock Products
- Out of Stock Products

### Reports

- Low Stock Report
- Out of Stock Report
- Discounted Products Report
- Revenue Report
- Best Selling Products Report

---

# Database Tables

- users
- categories
- suppliers
- customers
- products
- orders
- order_items

---

# API Endpoints

## Authentication

| Method | Endpoint |
|---------|----------|
| POST | /api/register |
| POST | /api/login |
| GET | /api/profile |
| POST | /api/logout |

---

## Categories

| Method | Endpoint |
|---------|----------|
| GET | /api/categories |
| GET | /api/categories/{id} |
| POST | /api/categories |
| PUT | /api/categories/{id} |
| DELETE | /api/categories/{id} |
| GET | /api/categories/{id}/products |

---

## Suppliers

| Method | Endpoint |
|---------|----------|
| GET | /api/suppliers |
| GET | /api/suppliers/{id} |
| POST | /api/suppliers |
| PUT | /api/suppliers/{id} |
| DELETE | /api/suppliers/{id} |
| GET | /api/suppliers/{id}/products |

---

## Customers

| Method | Endpoint |
|---------|----------|
| GET | /api/customers |
| GET | /api/customers/{id} |
| POST | /api/customers |
| PUT | /api/customers/{id} |
| DELETE | /api/customers/{id} |
| GET | /api/customers/{id}/orders |

---

## Products

| Method | Endpoint |
|---------|----------|
| GET | /api/products |
| GET | /api/products/{id} |
| POST | /api/products |
| PUT | /api/products/{id} |
| DELETE | /api/products/{id} |
| GET | /api/products/low-stock |
| GET | /api/products/out-of-stock |
| GET | /api/products/discounted |

---

## Orders

| Method | Endpoint |
|---------|----------|
| GET | /api/orders |
| GET | /api/orders/{id} |
| POST | /api/orders |
| DELETE | /api/orders/{id} |

---

## Dashboard

| Method | Endpoint |
|---------|----------|
| GET | /api/dashboard |

---

## Reports

| Method | Endpoint |
|---------|----------|
| GET | /api/reports/low-stock |
| GET | /api/reports/out-of-stock |
| GET | /api/reports/discounted-products |
| GET | /api/reports/orders |
| GET | /api/reports/revenue |
| GET | /api/reports/best-selling-products |

---

# Installation

Clone the repository

```bash
git https://github.com/ardaayman688-cmyk/fashion-inventory-api.git
```

Install dependencies

```bash
composer install
```

Copy environment file

```bash
cp .env.example .env
```

Generate application key

```bash
php artisan key:generate
```

Configure the database inside the `.env` file.

Run migrations

```bash
php artisan migrate
```

Install Passport

```bash
php artisan passport:install
```

Run the project

```bash
php artisan serve
```

---

# Example Product Request

```json
{
    "name": {
        "ar": "فستان صيفي",
        "en": "Summer Dress"
    },
    "description": {
        "ar": "فستان نسائي قطن",
        "en": "Women's cotton dress"
    },
    "sku": "DRESS-001",
    "price": 120,
    "discount": 20,
    "cost_price": 70,
    "quantity": 30,
    "low_stock_quantity": 5,
    "status": "active",
    "category_id": 1,
    "supplier_id": 1
}
```

---

# Example Order Request

```json
{
    "customer_id": 1,
    "payment_status": "paid",
    "order_status": "completed",
    "order_date": "2026-07-22",
    "notes": "Customer purchased women's fashion products",
    "items": [
        {
            "product_id": 1,
            "quantity": 2
        }
    ]
}
```

---

# Business Logic

- Automatically calculate the final product price.
- Reduce product quantity after a successful order.
- Prevent orders when stock is insufficient.
- Detect low-stock products.
- Detect out-of-stock products.
- Calculate order subtotal and total amount automatically.

---

# HTTP Status Codes

- 200 OK
- 201 Created
- 204 No Content
- 400 Bad Request
- 401 Unauthorized
- 403 Forbidden
- 404 Not Found
- 422 Validation Error
- 500 Internal Server Error

---

# Author

**AymanAlaadenArda**