# 📦 Laravel Blade CRUD — Product Manager

A simple **Product Management** application built while learning Laravel. It covers complete **CRUD operations** (Create, Read, Update, Delete) using **Blade templates**, **Tailwind CSS** and **jQuery** for AJAX — just core Laravel concepts done properly.

I made this project to practice the fundamentals that are asked in interviews: resource controllers, form validation, Eloquent, Blade layouts, pagination and file uploads.

## ✨ Features

- ✅ Product list with **live search** (jQuery AJAX, no page reload)
- ✅ **Category filter** + **pagination** (10 per page, also via AJAX)
- ✅ Add product with **image upload**
- ✅ View product details page
- ✅ Edit product (old image is deleted automatically)
- ✅ Delete product with **AJAX** (jQuery) — row fades out, toast message shows
- ✅ **Image preview** before upload (jQuery + FileReader)
- ✅ **Form Request validation** with custom error messages
- ✅ Old input stays filled when validation fails
- ✅ Success flash messages
- ✅ Active / Inactive status and out-of-stock label
- ✅ Seeder + Factory for dummy data
- ✅ Feature tests for CRUD

## 📸 Screenshots

### Product List
![Product list](screenshots/01-index.png)

### Add Product
![Add product](screenshots/02-create.png)

### Product Details
![Product details](screenshots/03-show.png)

## 🛠 Tech Stack

- **Backend:** Laravel 11, PHP 8.2+
- **Frontend:** Blade, Tailwind CSS 3, jQuery 3 (CDN), Vite
- **Database:** MySQL (SQLite also works)

## 🚀 Installation

```bash
# 1. Clone the repo
git clone https://github.com/jatinrathod1125/laravel-blade-crud.git
cd laravel-blade-crud

# 2. Install dependencies
composer install
npm install

# 3. Setup environment
cp .env.example .env
php artisan key:generate
```

Set your database details in `.env`, then:

```bash
# 4. Run migrations with dummy data
php artisan migrate --seed

# 5. Link storage for product images
php artisan storage:link

# 6. Build assets and start server
npm run build
php artisan serve
```

Open http://127.0.0.1:8000 — it redirects to the product list.

> Note: This repo contains the application code (controllers, models, views, migrations, routes). If you start from a fresh Laravel skeleton, copy these folders over it and run the steps above.

## 🔗 CRUD Routes

All routes come from one line: `Route::resource('products', ProductController::class);`

| Method | URL | Action | Description |
|--------|-----|--------|-------------|
| GET | `/products` | index | Product list |
| GET | `/products/create` | create | Add product form |
| POST | `/products` | store | Save new product |
| GET | `/products/{id}` | show | Product details |
| GET | `/products/{id}/edit` | edit | Edit form |
| PUT | `/products/{id}` | update | Update product |
| DELETE | `/products/{id}` | destroy | Delete product |

## 📁 Folder Structure

```
app/
├── Http/
│   ├── Controllers/ProductController.php   # all CRUD logic
│   └── Requests/                           # validation rules
│       ├── StoreProductRequest.php
│       └── UpdateProductRequest.php
└── Models/Product.php                      # fillable, casts, search scope

database/
├── migrations/..._create_products_table.php
├── factories/ProductFactory.php
└── seeders/ProductSeeder.php

resources/views/
├── layouts/app.blade.php                   # main layout
└── products/
    ├── index.blade.php                     # list + search
    ├── create.blade.php
    ├── edit.blade.php
    ├── show.blade.php
    └── _form.blade.php                     # shared form partial

routes/web.php
tests/Feature/ProductCrudTest.php
```

## 📚 What I Learned

- **Resource controller** — 7 CRUD routes from a single line
- **Route model binding** — `Product $product` instead of manual `findOrFail`
- **Form Requests** — validation separate from controller, unique SKU check with `ignore()` on update
- **Blade** — layouts with `@extends` / `@yield`, shared form partial for create + edit, `@csrf`, `@method('PUT')` method spoofing, `@error` and `old()` for form handling
- **Eloquent** — `$fillable`, casts, local scope for search, `when()` for filters
- **Pagination** — `paginate()` with `withQueryString()` so search stays on page 2
- **File upload** — storing images in `storage/app/public`, deleting old image on update/delete
- **Seeder & Factory** — dummy data for testing pagination
- **jQuery AJAX** — live search with debounce, category filter and pagination without page reload (controller returns a Blade partial for AJAX requests), AJAX delete with CSRF token from meta tag, image preview with FileReader
- **Testing** — feature tests for create, update, delete and validation

## 🧪 Run Tests

```bash
php artisan test --filter=ProductCrudTest
```

## 👨‍💻 Author

**Jatin Rathod** — [GitHub](https://github.com/jatinrathod1125)
