# PHILIA EVENTS

Luxury cinematic event management platform built with PHP 8.3, MySQL, TailwindCSS, and GSAP.

## Requirements
- PHP 8.3
- MySQL Database
- Apache/Nginx web server
- Composer (for any eventual vendor packages)

## Installation Guide

1. Clone the repository.
2. Ensure you have the proper folder structure permissions (e.g. `storage/` folder needs write permissions).
3. Copy `.env.example` to `.env` (or configure the generated `.env` file) and fill in your database and environment settings.
   - Example:
     ```
     DB_HOST=127.0.0.1
     DB_DATABASE=philia_events
     DB_USERNAME=root
     DB_PASSWORD=
     ```
4. Run the SQL schema script provided in `database.sql` to initialize the database structure and default admin account.
5. Direct your web server's document root to the `public/` directory, or access the site root depending on your hosting environment. If running locally with PHP's built-in server:
   ```bash
   php -S localhost:8000 -t public/
   ```
   *Note: Given the structure, you may need to run `php -S localhost:8000` from the root and access `/public/index.php`, but it's recommended to set up a proper virtual host pointing directly to `public` or adjusting paths if deploying to shared hosting.*

## Default Admin Credentials
- Email: `hello@philiaevents.com`
- Password: `admin123`

## Features
- **Frontend:** Responsive cinematic UI using TailwindCSS and GSAP scroll animations.
- **Backend:** Native PHP 8.3 using PDO for database interactions.
- **Admin Dashboard:** Full suite to manage inquiries, quotes, gallery items, and bookings.
- **Client Portal:** Clients can log in, view quotes, check event status, and manage their profile.

## Directory Structure
- `actions/`: Form handlers and processors.
- `config/`: Configuration files and `.env` parser.
- `includes/`: Core functional logic (Auth, Booking, Security, Helpers).
- `public/`: Publicly accessible files (assets, index, pages).
- `public/admin/`: Admin panel entry points.
- `public/client/`: Client portal entry points.
- `views/`: Reusable HTML/PHP partials (headers, footers, navbars).
