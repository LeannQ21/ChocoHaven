# ChocoHaven

## IT0049 Web System Technologies — Final Project

ChocoHaven is a Laravel-based Point-of-Sale system for a chocolate shop. It provides staff authentication, product and inventory management, customer records, staff account management, sales recording, and transaction history.

Each sale records one chocolate product, its quantity, an optional customer, the staff member who processed it, the total price, and the transaction date.

## Group Members

- Leann Marie Querubin
- Kobe Gabrielle Cadorna
- John Laurence Ventura
- Mark David Paynor
- Neil Francis Floro

## Features

### Authentication

- Username and password login
- Hashed passwords
- Protected management pages
- Login attempt limiting
- Logout with session invalidation

### Chocolate Product Management

- Add, view, and edit chocolate products
- Maintain prices and stock quantities
- Upload and display product images
- Archive products

### Customer Management

- Add, view, edit, and delete customer records
- Store full names, email addresses, and optional phone numbers
- Associate customers with sales transactions

### Staff Management

- Add, view, edit, and soft-delete staff accounts
- Validate unique usernames
- Update passwords and profile photos
- Preserve existing passwords and avatars when replacement fields are blank
- Prepare avatars as 256 × 256 PNG images
- Prevent deletion of the currently signed-in account

### Sales and Inventory

- Select a chocolate product and quantity
- Select a customer or record a walk-in purchase
- Calculate totals using the stored product price
- Automatically record the logged-in staff member
- Deduct stock when a sale is recorded
- Validate available stock before completing a transaction
- Save the sale and stock deduction within one database transaction

### Sales History

- Display the product, customer, staff member, quantity, total, and date
- Show recent transactions first
- Paginate transaction records
- Display dates in Philippine time
- Retain access to related soft-deleted records through model relationships

## Technology Stack

| Component | Technology |
| --- | --- |
| Framework | Laravel 12 |
| Backend | PHP 8.2+ |
| Frontend | Blade, HTML, CSS, and JavaScript |
| Database | MySQL / MariaDB |
| Data access | Eloquent ORM |
| Avatar processing | PHP GD |
| Dependency management | Composer |
| Version control | Git and GitHub |

## Requirements

- PHP 8.2 or newer with Laravel's required extensions
- PHP PDO MySQL extension
- PHP GD extension
- Composer 2.x
- MySQL or MariaDB
- Git
- XAMPP or an equivalent local development environment

## Local Installation

These instructions assume a fresh clone using Windows PowerShell.

### 1. Clone the repository

```powershell
git clone https://github.com/LeannQ21/ChocoHaven.git
cd ChocoHaven
```

### 2. Install PHP dependencies

```powershell
composer install
```

### 3. Configure the environment

Create the environment file and generate the application key:

```powershell
Copy-Item .env.example .env
php artisan key:generate
```

### 4. Create the database

Start MySQL using the XAMPP Control Panel.

If using phpMyAdmin, start Apache as well and open:

```text
http://localhost/phpmyadmin
```

Create a database named `chocohaven` with the `utf8mb4_unicode_ci` collation.

### 5. Update the database settings

Configure these values in `.env`:

```dotenv
APP_NAME=ChocoHaven
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=chocohaven
DB_USERNAME=root
DB_PASSWORD=
```

Use the database credentials configured on your computer.

Clear the configuration cache:

```powershell
php artisan config:clear
```

### 6. Create the tables and sample data

```powershell
php artisan migrate
php artisan db:seed
```

The seeder adds sample chocolates and customers. Existing matching records are preserved when the seeder is rerun.

### 7. Create the initial staff account

```powershell
php artisan staff:create
```

Enter a unique username, full name, and password when prompted.

Passwords must contain between 12 and 72 characters. Password input is hidden while typing, and passwords are hashed before storage.

### 8. Enable uploaded-image access

```powershell
php artisan storage:link
```

Check that GD is enabled:

```powershell
php -r "echo extension_loaded('gd') ? 'GD enabled' : 'GD missing';"
```

### 9. Run the application

```powershell
php artisan serve
```

Open:

```text
http://127.0.0.1:8000/login
```

Sign in using the staff account you created.

### Optional frontend asset build

If your checkout uses Vite-managed assets, install Node.js/npm and run:

```powershell
npm install
npm run build
```

## Main Pages

| URL | Purpose |
| --- | --- |
| `/login` | Staff login |
| `/dashboard` | Dashboard |
| `/products` | Chocolate product management |
| `/customers` | Customer management |
| `/staff` | Staff account management |
| `/sales/create` | Record a sale |
| `/sales` | Sales history |

Management pages require a signed-in staff account.

## Database Structure

| Table | Purpose |
| --- | --- |
| `products` | Chocolate names, prices, stock quantities, and image paths |
| `customers` | Customer names and contact information |
| `users` | Staff usernames, full names, hashed passwords, and avatar paths |
| `sales` | Product, optional customer, seller, quantity, total, and date |

### Relationships

- `sales.product_id` references `products.id`.
- `sales.customer_id` optionally references `customers.id`.
- `sales.sold_by` references `users.id`.

Laravel migrations define the database schema.

## Recording a Sale

1. Sign in with a staff account.
2. Open **Record Sale**.
3. Select a chocolate product.
4. Select a customer or choose **Walk-in customer**.
5. Enter a positive whole-number quantity.
6. Review the displayed total.
7. Submit the sale.
8. Check the transaction in **Sales History**.
9. Verify the updated stock on the Chocolates page.

The server calculates the final total using the stored product price. The sale record and inventory deduction are processed together in a database transaction.

## Validation and Image Handling

- Required fields and numeric values are validated.
- Staff usernames must be unique.
- Forms include CSRF protection.
- Staff avatars accept JPG, PNG, and WebP files up to 2 MB and 4096 × 4096 pixels.
- Avatars are cropped and saved as square PNG images with generated filenames.
- Leaving replacement password and avatar fields blank preserves their existing values.
- Staff accounts use soft deletion to preserve historical references.

## Testing

Run the available automated tests:

```powershell
php artisan test
```

### Manual Verification

Check the following workflows:

- Login, logout, and access to protected pages
- Product creation, editing, image uploads, and archiving
- Customer creation, editing, and deletion
- Staff creation, editing, avatar uploads, and deletion
- Password and avatar preservation during staff updates
- Sales with named customers and walk-in customers
- Correct transaction totals and stock deductions
- Rejection of quantities exceeding available stock
- Accurate sales history and historical record references

### Two-Tab Stock Test

Use a test chocolate priced at PHP 50.00 with five units in stock.

1. Open Record Sale in two tabs.
2. Select the chocolate and enter three units in both tabs.
3. Submit the first tab.
4. Submit the second tab without refreshing it.

Expected results:

- The first sale totals PHP 150.00.
- Stock decreases to two units.
- The second sale is rejected.
- Stock remains at two units.
- Only one new successful transaction appears in Sales History.

## Repository

[ChocoHaven on GitHub](https://github.com/LeannQ21/ChocoHaven)

## Hosting Link:
- http://chocohaven-pos.infinityfreeapp.com