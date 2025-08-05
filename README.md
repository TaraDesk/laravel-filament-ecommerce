# E-Commerce Platform (Laravel + Filament)

## Overview

This is a modern eCommerce platform built with Laravel, Livewire, and Filament, featuring a full admin dashboard for managing products, categories, transactions, and customers. The customer-facing frontend is built with Livewire, offering dynamic, reactive shopping experiences without leaving Blade. It includes file upload handling, model observers for data mirroring and cleanup, and robust testing using fake storage and an in-memory database. Designed for extensibility and ease of use, it's ideal for both internal admin systems and customer-facing stores.

## Features

* **User Authentication**
  * Secure login system for both customers and administrators.
  * Authenticated users can manage carts, wishlists, and profile information.

* **Product Management**
  * Admins can create, edit, and delete products with images and prices.
  * Product data is automatically mirrored to `ProductRecord` for tracking history.
  * Product images are uploaded via Laravel storage and automatically deleted when the product is removed.

* **Cart System**
  * Customers can add products to a cart with selected sizes and quantities.
  * Items can be updated or removed before checkout.

* **Wishlist**
  * Customers can save products to their wishlist for future purchase.
  * Wishlisted items are displayed in a separate view and can be removed anytime.

* **Rating & Reviews**
  * Customers can leave ratings and feedback on purchased products.
  * Ratings are displayed on product detail pages for all users to see.

* **Transaction Management**
  * Orders are recorded as transactions, with optional file uploads (e.g., payment proof).
  * Transaction data is mirrored to `TransactionRecord` for permanent storage.
  * Files remain in storage even after the original transaction is deleted.

* **Customer Management**
  * Admins can view and manage customer data.
  * Customer records are mirrored on creation for audit and tracking purposes.

* **Livewire Frontend**
  * Dynamic, reactive shopping experience built with Laravel Livewire.
  * Real-time cart updates, wishlist toggles, and interactive components without full page reloads.

* **Notifications**
  * Customers receive real-time notifications for important events, such as when a transaction is completed or rejected.

* **File Handling**
  * File uploads are managed via Laravel's filesystem.
  * Files are preserved or deleted based on specific model events via observers.

* **Testing Suite**
  * Includes automated tests for product mirroring, transaction behavior, and file cleanup.
  * Uses SQLite in-memory database and faked storage to ensure safe and isolated testing.

* Responsive Web Interface
  * Fully responsive design built with **Tailwind CSS**, providing a seamless experience across desktops, tablets, and mobile devices.
  * Both the **admin dashboard** (Filament-powered) and the **customer-facing storefront** (built with Livewire) are optimized for performance and usability on all screen sizes.

* **FontAwesome Icons**
  * Clean and consistent icon set used across both frontend and admin UI for better usability.

##  Tech Stack

- Frontend:
    - Tailwind CSS for utility-first styling.
    - Font Awesome for icons.

- Backend:
    - Laravel (PHP) for routing, models, controllers, and business logic.
    - Filament Admin for building a feature-rich, elegant admin dashboard with minimal setup.
    - Livewire for building interactive frontend components using Blade templates without writing JavaScript.

- Database:
    - SQLite for lightweight, file-based storage — especially useful in testing and development.

## Installation

### Clone the Repository

```bash
git clone https://github.com/TaraDesk/laravel-filament-ecommerce.git
cd laravel-filament-ecommerce
```

### Install Dependencies

```bash
composer install
npm install && npm run dev
```

### Setup Environment

1. Copy the `.env` file:

   ```bash
   cp .env.example .env
   ```
2. Update the `.env` file with your local database details.

### Generate Application Key

```bash
php artisan key:generate
```

### Setup Database

1. Create a new database.
2. Run migrations and seed the database:

   ```bash
   php artisan migrate --seed
   ```

### Create Admin User (Filament Login)

```bash
php artisan make:filament-user
```
Then log in at `/admin`.

### Link Storage into Public Folder 

```bash
php artisan storage:link
```

### Run the Application

```bash
php artisan serve
```

Open in your browser:
[http://localhost:8000](http://localhost:8000)


## Usage

* **Browse Products**
  * Users can explore products by category, view detailed information, and check ratings and availability.

* **Customer Account**
  * Customers can register and log in to manage their cart, wishlist, and transactions.

* **Shopping Cart**
  * Add products with selected sizes and quantities.
  * Proceed to checkout directly from the cart.* Upload payment proof after placing the order.

* **Wishlist**
  * Save favorite products for future purchases.
  * Easily add or remove items from the wishlist.

* **Ratings & Reviews**
  * Customers can rate and review products after purchase.
  * Ratings help inform other shoppers and improve product transparency.

* **Transaction History**
  * Customers can view their past purchases with order details and status updates (e.g., pending, completed, rejected).
  * Rate and review products after a transaction is completed.

* **Notifications**
  * Customers are notified of important events, such as order rejection or completion.

* **Admin Dashboard**
  * Admins can manage products, customers, and transactions via a responsive Filament-powered interface.

##  Running Tests

```bash
php artisan test
```

This will:
* Use an in-memory SQLite database
* Fake file storage
* Run model observer tests, file deletion, record mirroring, etc.

## Project Structure Overview

| Path                   | Description                                                  |
| ---------------------- | ------------------------------------------------------------ |
| `app/Models/`          | Contains Eloquent models (Product, Category, Customer, etc.) |
| `app/Observers/`       | Model observers for data mirroring and file handling         |
| `app/Filament/`        | Filament resources, pages, forms, and widgets                |
| `app/Livewire/`        | Livewire components for the customer-facing frontend         |
| `database/factories/`  | Model factory definitions for seeding and testing            |
| `database/migrations/` | Database schema definition files                             |
| `database/seeders/`    | Seeder classes for populating initial data                   |
| `tests/Feature/`       | Feature tests using PHPUnit                                  |

## License

This project is open-source and available under the [MIT License](LICENSE).