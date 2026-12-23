# Library Management System

A local classroom project using Laravel 13, Filament 5 and SQLite. Open the library folder in VS Code. All panel accounts are trusted library staff with the same access. Borrowers are recorded by name and do not need accounts.

## Start the installed project

In the VS Code terminal inside this folder, run `php artisan serve` if the server is stopped. Open http://127.0.0.1:8000/admin and sign in. Use Users to edit your account and change your password. Stop the terminal server with Ctrl+C.

## Set up a fresh copy on Windows

1. Check `php -v`, `php -m` and `composer --version`. This project was tested with PHP 8.5 and Composer 2. Enable intl, mbstring, pdo_sqlite and sqlite3.
2. Run these PowerShell commands inside the folder containing artisan. Keep APP_ENV=local and DB_CONNECTION=sqlite. The panel allows local and test environments only.

```powershell
composer install
if (!(Test-Path .env)) { Copy-Item .env.example .env }
php artisan key:generate
if (!(Test-Path database/database.sqlite)) { New-Item database/database.sqlite -ItemType File }
php artisan migrate --seed
php artisan make:filament-user
php artisan serve
```

3. Use the new account at http://127.0.0.1:8000/admin. The seed adds a sample category and book. No separate database server or frontend build is needed.

## Classroom walkthrough

1. In Categories, create a category such as Science. Its status is descriptive.
2. In Books, create a title with a unique ISBN, select Science, set quantity to 1. The table shows the category name because the book stores its category ID.
3. In Borrowings, choose the title and enter a borrower, borrow date and due date. Leave the return date empty. Save and check that the status reads Borrowed.
4. Try lending the same title again. The form prevents a second open loan when the only copy is out. Quantity counts all copies owned. New books have lending enabled by default.
5. Edit the first borrowing and enter the return date. The status becomes Returned and another borrower can take the copy. The dashboard counts open loans past their due dates as overdue.
6. In Users, create a staff account. Editing a user with a blank password preserves the existing hash. The table never displays passwords.
7. Use View to read details and Edit to make changes. Delete is available on eligible rows and through the bulk actions menu. Categories with books, books with borrowing records and your signed-in account are protected from deletion. Return a book by editing the transaction to preserve its history.

## Where to find each requirement

| Resource | Visible columns | Form components |
| --- | ---: | --- |
| Users | 5 | TextInput |
| Categories | 6 | TextInput, Select, Textarea |
| Books | 11 | TextInput, Select, DatePicker, Textarea |
| Borrowings | 9 | TextInput, Select, DatePicker |

- Start in `database/migrations` for tables and foreign keys. Laravel's original users table is reused.
- In `app/Models`, compare Category::books() with Book::category(), then Book::borrowings() with Borrowing::book(). Each pair has a hasMany side and a belongsTo side.
- In `app/Filament/Resources`, each resource connects its form and read-only infolist in Schemas, Tables listing and Pages classes. Compare the relationship selects with the category.name and book.title table columns.
- See `app/Enums/LibraryEnums.php` for the category status options and `app/Models/Borrowing.php` for loan status and availability checks.
- Run `php artisan test` to check the flow against a temporary in-memory database. See `tests/Feature/LibraryTest.php` for examples.

For sharing, use the source archive without .env, vendor, runtime files or the local SQLite database.

## Tailwind login and dashboard

The compiled stylesheet in public/library-theme is included. To edit the design, change resources/views/library or resources/css/library.css. Run `npm ci` once and `npm run build:library` after changing Tailwind classes. The separate build prefixes utilities with lib: to keep Filament styles intact.
