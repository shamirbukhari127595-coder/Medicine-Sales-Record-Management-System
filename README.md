# Medicine Sales Record Management System

A Laravel 12 + MySQL academic project for recording and managing pharmacy medicine sales. The interface uses a clean, light Bootstrap layout.

## Requirements
- PHP 8.2 or newer (PHP 8.3 recommended)
- Composer 2
- MySQL / MariaDB (Laragon is suitable)
- PHP extensions required by Laravel (PDO, pdo_mysql, mbstring, openssl, tokenizer, xml, ctype, json, fileinfo)

## Run with Laragon (Windows)
1. Extract this ZIP into `C:\laragon\www\MedicineSalesRecordManagementSystem`.
2. Start **Apache/Nginx** and **MySQL** from Laragon.
3. Open Laragon Terminal / Cmder in the project folder.
4. Install PHP dependencies:
   ```bash
   composer install
   ```
5. Create a MySQL database named `medicine_sales_db` in HeidiSQL or phpMyAdmin. Do not add tables manually; migrations create them.
6. Copy `.env.example` to `.env` (or run `copy .env.example .env` in Windows CMD), then confirm:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=medicine_sales_db
   DB_USERNAME=root
   DB_PASSWORD=
   ```
   If your MySQL root account has a password, enter it in `DB_PASSWORD`.
7. Run:
   ```bash
   php artisan key:generate
   php artisan migrate --seed
   php artisan serve
   ```
8. Open `http://127.0.0.1:8000`.

> `vendor/` is intentionally not included in the ZIP. Composer creates it from `composer.json` during step 4. Internet access is needed for the first dependency installation.

## Features
- Dashboard with medicine count, number of sales, and total sales value.
- Medicine catalogue: create, list, edit, delete (deletion is blocked if a medicine is referenced by sales).
- Sales records: create, view, edit, delete.
- Unique invoice number validation.
- Required medicine, quantity (positive integer), unit price (positive numeric), and sale date validation.
- Total is calculated on the server as `quantity × unit_price`; browser preview is provided for convenience.
- Search by invoice number; filter by medicine and date range.
- INR currency display and responsive light interface.

## Database design
### medicines
`id`, `name`, `brand`, `category`, `description`, `created_at`, `updated_at`

### sales
`id`, `invoice_number` (unique), `medicine_id` (foreign key), `quantity`, `unit_price`, `sale_date`, `customer_reference` (nullable), `total_amount`, timestamps.

Relationship: one medicine can appear in many sales; each sale belongs to one medicine.

## Main navigation
- Dashboard `/dashboard`
- Sales Records `/sales`
- Add Sale `/sales/create`
- Medicine Catalogue `/medicines`

## Important notes
- This is an educational record-keeping project, not a pharmacy billing, inventory, prescription, or medical-advice system.
- Authentication and user roles are not included because they were not specified in the project brief.
- Before publishing to a public server, configure authentication, authorization, HTTPS, backups, and production environment settings.

## Milestone mapping
- Milestone 1: problem/scope, modules, schema, fields, navigation documented above.
- Milestone 2: Laravel structure, database migrations, Eloquent models, Blade views, validation, and CRUD implemented.
- Milestone 3: push the completed project to a GitHub repository after testing locally.
