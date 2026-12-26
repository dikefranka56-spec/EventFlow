# EventFlow – Event Discovery & Ticket Booking Platform

EventFlow is a modern, responsive event discovery and ticket reservation platform built with PHP and MySQL. It allows users to explore upcoming events, view event details, reserve tickets, and manage their bookings, while event organisers can create and manage their events.

## Project Overview

EventFlow was developed to simplify the process of discovering events and managing ticket reservations through a user-friendly web application.

The platform provides separate experiences for attendees and event organisers, with a centralised database for managing users, events, and bookings.

## Key Features

### For Attendees
- Browse upcoming events.
- Search and filter events by category.
- View event descriptions, dates, venues, and ticket prices.
- Register and log in securely.
- Reserve event tickets.
- View booking history and ticket information through a dashboard.

### For Event Organisers
- Create and publish events.
- Add event descriptions, dates, venues, prices, and cover images.
- Manage published events.
- Monitor event bookings and ticket reservations.
- Access an organiser dashboard.

### General Features
- Responsive user interface.
- PHP and MySQL database integration.
- User authentication and session management.
- Event availability and booking management.
- Unique ticket reference codes.
- Structured database design.

## Technologies Used

| Technology | Purpose |
|---|---|
| PHP | Backend development |
| MySQL | Database management |
| HTML5 | Page structure |
| CSS3 | Styling and responsive design |
| JavaScript | Client-side interactions |
| XAMPP | Local development environment |

## Project Structure

```text
EventFlow/
│
├── assets/
│   ├── css/
│   │   └── style.css
│   └── js/
│       └── app.js
│
├── Admin/
├── config.php
├── database.sql
├── index.php
├── event.php
├── register.php
├── login.php
├── dashboard.php
├── create-event.php
├── book.php
├── logout.php
├── header.php
├── footer.php
└── README.md
```

*Note: The structure above describes the main project files. Some folders or files may differ depending on the final project version.*

## Installation and Setup

Follow these steps to run EventFlow locally.

### 1. Requirements
- PHP 8.0 or later
- MySQL
- Apache server
- XAMPP or an equivalent local development environment
- Web browser

### 2. Clone the Repository

```bash
git clone https://github.com/dikefranka56-spec/EventFlow.git
```

### 3. Move the Project

Place the project folder inside your XAMPP `htdocs` directory:

```text
C:\xampp\htdocs\EventFlow
```

### 4. Create the Database

1. Start Apache and MySQL from XAMPP.
2. Open `http://localhost/phpmyadmin`.
3. Create a database named `eventflow`.
4. Import the provided `database.sql` file.

### 5. Configure the Database

Update your local database connection settings in `config.php` to match your MySQL configuration.

### 6. Run the Application

Open the following address in your browser:

```text
http://localhost/EventFlow/
```

## Database Design

The application uses MySQL to manage its core data, including:

- Users and organiser accounts.
- Event details and availability.
- Ticket reservations.
- Booking quantities and reservation totals.
- Unique ticket reference codes.

## Screenshots

Screenshots of the application will be added here to demonstrate the interface and major features.

## Future Improvements

- Online payment gateway integration.
- QR-code ticket generation and verification.
- Email booking confirmations.
- Advanced event analytics.
- Event reviews and ratings.
- Improved event discovery and recommendations.

## Developer

**Dike Frankjacob Chizurumoke**

Junior Full Stack Web Developer

- GitHub: [@dikefranka56-spec](https://github.com/dikefranka56-spec)

## Project Status

Developed as a full-stack web development portfolio project.

---

**EventFlow — Discover Events. Reserve Your Experience.**
