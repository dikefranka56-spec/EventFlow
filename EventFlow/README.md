# EventFlow — Event Booking & Ticketing Platform
A responsive PHP/MySQL portfolio application for discovering events, publishing events as an organiser, and reserving tickets with unique booking references.

## Features
- Event discovery with keyword and category filtering
- Event details, date, venue, pricing and ticket availability
- Customer and organiser registration/login
- Role-aware dashboard and event creation
- Ticket booking with capacity checks and unique booking references
- Booking history and demo event data

## Requirements
XAMPP with Apache, MySQL and PHP 8+ recommended.

## Install on XAMPP
1. Extract `EventFlow` into `C:\\xampp\\htdocs\\`.
2. Start Apache and MySQL in XAMPP.
3. Open `http://localhost/phpmyadmin` and import `database.sql`.
4. Check `config.php` database credentials (default database `eventflow`, user `root`, blank password).
5. Visit `http://localhost/EventFlow/setup_demo.php` to create demo accounts.
6. Open `http://localhost/EventFlow`.

## Demo accounts
- Admin: `admin@eventflow.test` / `Admin123!`
- Organiser: `organizer@eventflow.test` / `Organizer123!`
- Customer: `customer@eventflow.test` / `Customer123!`

## GitHub
Create a repository named `EventFlow`, then run these commands from the project folder:
```bash
git init
git add .
git commit -m "Build EventFlow event booking platform"
git branch -M main
git remote add origin https://github.com/YOUR-USERNAME/EventFlow.git
git push -u origin main
```

## Notes
This is a portfolio/demo project, not a production ticketing platform. It records bookings but does not collect real payments or create scannable QR codes. Remove `setup_demo.php` after use. Before production, add CSRF protection, email verification, password reset, payment integration, rate limiting, audit logging and secure environment configuration. Google Fonts and demo event photos load from external URLs.
