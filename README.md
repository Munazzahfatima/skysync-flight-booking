# ✈️ SkySync — Flight Booking System

A full-stack flight booking web application built with **PHP**, **MySQL**, and **vanilla JavaScript**. SkySync allows customers to search, book, and manage flights, while admins have a dedicated dashboard to manage schedules, bookings, and revenue analytics.

---

## 📸 Preview

| Home | Search Results | Booking |
|------|---------------|---------|
| ![Home](docs/skysync_erd.drawio.png) | Search flights with flexible date support | Seat selection + passenger info |

---

## 🚀 Features

### 👤 Customer Side
- **Flight Search** — One-way and round-trip search with flexible ±3 day date matching
- **Live Autocomplete** — Airport search with name/code lookup
- **Seat Selection** — Interactive seat map with real-time booked seat blocking
- **Passenger Validation** — Phone with country flag + dial code (intl-tel-input), email format check, CNIC (13-digit auto-format) or Passport validation
- **Baggage Options** — Choose extra baggage allowance at booking
- **Payment Flow** — Pay now or pay later (7-day window)
- **E-Tickets** — Printable boarding passes for paid bookings
- **My Bookings** — Full booking history with status tracking
- **Currency Converter** — Live PKR / USD / EUR switching across all prices
- **User Auth** — Secure login and signup with bcrypt password hashing

### 🛡️ Admin Side
- **Admin Portal** — Database-backed login with signup support
- **Dashboard** — KPI cards (total bookings, revenue, avg fare) + Chart.js graphs (bookings per day, revenue bar chart, payment status doughnut)
- **Bookings Management** — Filter by airline, route, status, payment; sort by price/time; cancel with reason
- **Flight Management** — Schedule new flights, adjust departure/arrival times (+30m / -30m delay controls)
- **Top Customers & Routes** — Live leaderboards on the dashboard

---

## 🗂️ Project Structure

```
flight-booking-system/
│
├── assets/
│   ├── css/
│   │   ├── style.css          # Global styles
│   │   └── results.css        # Flight results page styles
│   ├── images/
│   │   └── plane.jpg          # Hero background
│   └── js/
│       ├── booking.js         # Seat map, baggage, checkout logic
│       ├── currency.js        # PKR/USD/EUR converter
│       ├── main.js            # Homepage search widget
│       ├── results.js         # Flight results rendering & filters
│       └── validation.js      # Shared phone/email/CNIC validators
│
├── backend/
│   ├── config.php             # Database connection
│   ├── login.php              # User login (JSON API)
│   ├── signup.php             # User registration (JSON API)
│   ├── logout.php             # Session destroy + redirect
│   ├── check_auth.php         # Auth status check (JSON API)
│   ├── booking.php            # Create booking with validation
│   ├── flight.php             # Flight search (one-way & round-trip)
│   ├── airports.php           # Airport list (JSON API)
│   ├── dest_prices.php        # Min prices per destination (JSON API)
│   ├── get_booked_seats.php   # Booked seats per schedule (JSON API)
│   ├── get_booking_by_ref.php # Booking lookup by reference
│   ├── get_airline_airports.php # Airline–airport mapping
│   ├── update_payment.php     # Update payment status
│   ├── admin_login_db.php     # Admin login (JSON API, DB-backed)
│   └── admin_signup.php       # Admin registration (JSON API)
│
├── frontend/
│   ├── index.php              # Homepage with hero search
│   ├── login.html             # User login / signup
│   ├── results.php            # Flight search results
│   ├── booking.php            # Booking form (seats, baggage, passenger)
│   ├── payment.php            # Payment selection
│   ├── ticket.php             # Boarding pass / e-ticket
│   ├── my_bookings.php        # Booking history
│   ├── my_tickets.php         # Paid tickets list
│   ├── user_dashboard.php     # User dashboard
│   ├── navbar.php             # Shared navbar component
│   ├── admin_login.php        # Admin login + signup portal
│   ├── admin_dashboard.php    # Admin analytics dashboard
│   ├── admin_flights.php      # Flight schedule management
│   ├── admin.php              # Bookings management
│   ├── admin_logout.php       # Admin session destroy
│   ├── admin.css              # Admin panel styles
│   └── layout/
│       ├── header.php         # Admin layout header
│       ├── sidebar.php        # Admin sidebar navigation
│       └── footer.php         # Admin layout footer
│
└── docs/
    ├── sql_scripts.sql        # Complete DB schema + sample data
    ├── skysync_erd.drawio.png # Entity Relationship Diagram
    └── SkySync_Report.docx    # Project report
```

---

## 🗄️ Database Schema

The system uses **6 core tables**:

| Table | Description |
|-------|-------------|
| `users` | Registered customers |
| `admins` | Admin accounts (separate from users) |
| `flights` | Airlines |
| `airports` | Airport list with IATA codes |
| `airline_airports` | Many-to-many: which airlines serve which airports |
| `schedules` | Individual flight schedules with pricing |
| `bookings` | Customer bookings (outbound + optional return) |

Plus **3 views** for reporting: `vw_upcoming_flights`, `vw_user_booking_summary`, `vw_route_revenue`.

---

## ⚙️ Setup & Installation

### Prerequisites
- [XAMPP](https://www.apachefriends.org/) (PHP 8.x + MySQL 8.x + Apache)
- A modern browser

### Steps

**1. Clone the repository**
```bash
git clone https://github.com/your-username/flight-booking-system.git
```
Place the folder inside `C:/xampp/htdocs/`.

**2. Start XAMPP**
Start **Apache** and **MySQL** from the XAMPP Control Panel.

**3. Create the database**
- Open [phpMyAdmin](http://localhost/phpmyadmin)
- Create a new database named `skysync`
- Import `docs/sql_scripts.sql`

This will create all tables, indexes, views, and insert sample data including 5 airlines, 6 airports, flight schedules, and 5 sample bookings.

**4. Configure the database connection**

Open `backend/config.php` and update if needed:
```php
$conn = new mysqli("localhost", "root", "", "skysync");
```

**5. Open the app**
```
http://localhost/flight-booking-system/frontend/index.php
```

---

## 🔐 Default Credentials

### Admin Portal
```
URL:      http://localhost/flight-booking-system/frontend/admin_login.php
Email:    admin@skysync.com
Password: admin1234
```
> You can also create a new admin account directly from the Sign Up tab on the admin login page.

### Sample Customer Accounts
All sample users have the password: `password123`

| Name | Email |
|------|-------|
| Anwar Khan | anwar.khan42@gmail.com |
| Sara Ahmed | sara.ahmed85@hotmail.com |
| Ali Hassan | ali.hassan31@yahoo.com |
| Fatima Malik | fatima.malik67@gmail.com |
| Usman Tariq | usman.tariq19@outlook.com |

---

## 🛠️ Tech Stack

| Layer | Technology |
|-------|-----------|
| Frontend | HTML5, CSS3, Vanilla JavaScript |
| Backend | PHP 8 (procedural) |
| Database | MySQL 8 |
| Charts | [Chart.js](https://www.chartjs.org/) |
| Date Picker | [Flatpickr](https://flatpickr.js.org/) |
| Phone Input | [intl-tel-input v23](https://intl-tel-input.com/) |
| Server | Apache (XAMPP) |

---

## ✅ Validation Rules

All forms enforce the following rules on both the **frontend** and **backend**:

| Field | Rule |
|-------|------|
| Email | Valid format with real domain (e.g. `@gmail.com`, `@hotmail.com`) |
| Phone | International format with country code via flag picker; per-country digit validation |
| CNIC | Exactly 13 digits, auto-formatted as `XXXXX-XXXXXXX-X` |
| Passport | 6–9 alphanumeric characters (international standard) |
| Password | Minimum 6 characters; bcrypt hashed before storage |

---

## 📊 ERD

![Entity Relationship Diagram](docs/skysync_erd.drawio.png)

---

## 📄 License

This project was developed as an academic submission. All rights reserved.

---

<div align="center">
  Built with ❤️ using PHP & MySQL
</div>
