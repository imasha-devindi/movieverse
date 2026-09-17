# 🎬 MovieVerse

MovieVerse is a movie ticket booking web application built with **PHP** and **MySQL**, developed as an HND IT capstone project. It lets users browse movies, pick seats, make a payment, and get a confirmation ticket with a QR code — all without relying on any framework.

---

## ✨ Features

### For Users
- Register and log in securely
- Browse movies and view showtimes
- Interactive seat selection
- Dummy payment gateway (test card, MM/YY auto-formatting)
- Booking confirmation with **QR code** and printable ticket
- Automated **email confirmation** after a successful booking

### For Admins
- Admin panel to add, edit, and manage movies and showtimes

### Under the Hood
- **SQL injection prevention** using prepared statements
- **Race condition handling** with database transactions and `FOR UPDATE` row locking
- **Input validation** via regex
- **XSS protection** using `htmlspecialchars()`
- **Session-based access control** for users and admins

---

## 🛠️ Tech Stack

| Layer | Technology |
|---|---|
| Backend | PHP (no framework) |
| Database | MySQL |
| Frontend | HTML, CSS, JavaScript |
| QR Code | [qrcodejs](https://github.com/davidshimjs/qrcodejs) |
| Email | PHP's built-in `mail()` function |

---

## 📁 Project Structure

```
movieverse/
├── admin/                 # Admin panel (add/edit/manage movies)
├── assets/                # CSS and JS files
├── includes/              # Shared PHP files (db, header, footer)
│   └── db.php              # Database connection & config
├── uploads/movies/        # Movie poster images
├── index.php               # Homepage
├── login.php / register.php
├── movies.php               # Movie listing
├── seat-selection.php       # Seat picking
├── payment.php               # Dummy payment gateway
├── process-booking.php      # Booking logic
├── confirmation.php          # Ticket + QR code
├── offers.php
└── about.php
```

---

## ⚙️ Setup Instructions

1. **Install a local server stack** such as XAMPP or WAMP (with PHP and MySQL).
2. **Copy the project folder** into your server's root directory (e.g. `htdocs/movieverse`).
3. **Create the database**:
   - Open phpMyAdmin (or MySQL CLI).
   - Create a database named `movieverse_db`.
   - Import the project's SQL file into it.
4. **Check the database config** in `includes/db.php`:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'movieverse_db');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   ```
   Update these if your local MySQL uses a different username/password.
5. **Start Apache and MySQL**, then open in your browser:
   ```
   http://localhost/movieverse
   ```

---

## 💳 Test Payment

The payment page uses a **dummy gateway** — no real payment is processed. Use any test card number with a valid MM/YY format to complete a booking.

---

## 👤 Author

Developed by **Imasha** as an HND IT final capstone project.
