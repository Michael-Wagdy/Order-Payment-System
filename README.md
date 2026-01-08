# 📝 Order & Payment Management System (API)

A robust, extensible Laravel 12 RESTful API for managing orders and processing payments using modern design patterns.

## 🚀 Features
* **Authentication:** Secure token-based auth using **Laravel Sanctum**.
* **Order Management:** Create, list, update, and delete orders with nested items.
* **Payment System:** Flexible payment processing using the **Strategy Pattern**.
* **Architecture:** Clean separation of concerns using the **Repository Pattern** and **Action Classes**.
* **Documentation:** Automated API documentation via **Scribe**.

---

## 🏗️ Architectural Patterns

### 1. Strategy Pattern (Payment Processing)
To meet the requirement for extensibility, I implemented the Strategy Pattern. This allows the system to support multiple payment gateways (PayPal, Credit Card, Cash) without modifying the core `PaymentController`.
* **Interface:** `PaymentGatewayInterface` defines the contract.
* **Context:** `PaymentProvider` resolves the correct gateway at runtime via `config/payment.php`.



### 2. Repository Pattern (Data Access)
The `OrderRepository` handles all database logic. This keeps the controllers thin and ensures that business logic (like calculating order totals) is centralized and reusable.

### 3. Action Classes (Logic Encapsulation)
Authentication logic is extracted into `RegisterUser` and `AuthenticateUser` actions, adhering to the Single Responsibility Principle.

---

## 🛠️ Installation

1. **Clone and Install:**
   ```bash
   git clone <repository-url>
   cd your-project-folder
   composer install


2. **Environment Setup:**
```bash
cp .env.example .env
php artisan key:generate

```


3. **Database & API Setup:**
```bash
php artisan install:api
php artisan migrate --seed

```


*Note: Seeding creates a default user: `admin@example.com` / `password`.*

---

## 📖 API Documentation

The API is fully documented. You can generate and view the documentation locally:

1. **Generate Docs:**
```bash
php artisan scribe:generate

```


2. **View:** Open `public/docs/index.html` in your browser.

---

## 🧪 Running Tests

A suite of Feature tests is included to verify business rules (e.g., "Cannot pay for unconfirmed orders").

```bash
php artisan test

```

---

## 🔌 Extending the Payment System

Adding a new payment method (e.g., Stripe) is simple:

1. Create a new class `App\Services\Payments\StripeGateway` that implements `PaymentGatewayInterface`.
2. Add the key to `config/payment.php`:
```php
'methods' => [
    'stripe' => \App\Services\Payments\StripeGateway::class,
],

```


3. The system will automatically validate and process "stripe" as a valid method.

---

## 🛠️ Tech Stack

* **Framework:** Laravel 12
* **Auth:** Laravel Sanctum
* **UI (Dashboard):** Livewire Volt (TALL Stack)
* **Database:** MySQL / SQLite
* **Tools:** Scribe, PHPUnit

