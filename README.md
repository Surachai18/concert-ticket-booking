# Concert Ticket Booking

A third-year university project for browsing concerts, booking tickets, and checking in attendees. The application uses Laravel 9, Blade, MySQL, and Vite.

## What you can explore

- Ticket booking and ticket listing
- Concert details and reservations
- A check-in route for issued tickets

## Run locally

You need PHP 8 (8.0.2 or newer within the PHP 8 series), Composer, Node.js with npm, and MySQL.

1. From the repository root, run `composer install` and `npm install`.
2. Copy `.env.example` to `.env`. Create a local MySQL database and set the `DB_*` values in `.env` to match it.
3. Run the following commands from the repository root.

~~~sh
php artisan key:generate
php artisan migrate
php artisan serve
~~~

4. In a second terminal, run `npm run dev`. Open the URL printed by Artisan. The home route redirects to the ticket booking page.

## Project structure

- [routes/web.php](routes/web.php) defines the booking and check-in routes.
- [app/Http/Controllers](app/Http/Controllers) contains the request handlers.
- [resources/views](resources/views) holds the Blade templates.
- [database](database) contains the database migrations and seeders.
