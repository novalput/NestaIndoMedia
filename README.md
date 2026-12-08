# Customer Management System

Fullstack Customer Management System built with **PHP 8.3**, **Laravel 11**, **MySQL**, and a decoupled **Blade + Tailwind CSS + Alpine.js** Web Admin Dashboard that consumes the RESTful API.

## Tech Stack

- **Backend:** PHP 8.3, Laravel 11
- **Database:** MySQL / MariaDB (`customer_management`)
- **Frontend:** Laravel Blade + Tailwind CSS + Alpine.js (`fetch` API)
- **Testing:** PHPUnit Feature Tests & Postman Collection

## Setup & Installation

1. Install dependencies:
   ```bash
   composer install
   ```

2. Configure environment in `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=customer_management
   DB_USERNAME=root
   DB_PASSWORD=
   DB_COLLATION=utf8mb4_unicode_ci
   ```

3. Run migrations and seed 25 dummy customers:
   ```bash
   php artisan migrate --seed
   ```

4. Start the development server:
   ```bash
   php artisan serve
   ```

5. Open the Web Admin Dashboard in your browser:
   - `http://localhost:8000` or `http://localhost:8000/customers`

## API Endpoints

All API routes return JSON (`Content-Type: application/json`):

| Method | Endpoint | Description |
| :--- | :--- | :--- |
| `GET` | `/api/customers` | List customers (`page`, `per_page`, `search`) |
| `POST` | `/api/customers` | Create a new customer |
| `GET` | `/api/customers/{id}` | Get customer detail |
| `PUT` / `PATCH` | `/api/customers/{id}` | Update customer |
| `DELETE` | `/api/customers/{id}` | Delete customer |

## Testing with Postman

1. Open **Postman** and click **Import**.
2. Select `postman_collection.json` from the project root.
3. Ensure `php artisan serve` is running on `http://localhost:8000` (or update the `base_url` collection variable if using Apache/XAMPP virtual host).
4. Run the requests in order — **Create Customer** automatically stores the created `customer_id` into the collection variable for **Get Customer Detail**, **Update Customer**, and **Delete Customer**.

## Automated Tests

Run the PHPUnit feature test suite:
```bash
php artisan test
```
