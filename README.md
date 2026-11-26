# Haven Brook

A meeting room and study room reservation website built with PHP and MySQL.

## Current Features

- View the list of available meeting and study rooms
- User registration with hashed passwords
- User login and logout with session handling
- Room reservation form (date, start time, end time, purpose)
- Input validation (no empty fields, no past dates, end time must be after start time)
- Double-booking prevention: overlapping time slots for the same room are rejected
- New reservations are saved with a `pending` status

**Coming soon:** My Reservations page, admin panel (approve/decline bookings, manage rooms), responsive styling.

## Requirements

- PHP 8.0 or newer
- MySQL or MariaDB
- XAMPP (or any Apache + PHP + MySQL stack)

## Local Setup (XAMPP)

1. Copy the project folder into `C:\xampp\htdocs\` (for example `C:\xampp\htdocs\haven-brook`).
2. Start **Apache** and **MySQL** from the XAMPP Control Panel.
3. Open phpMyAdmin at `http://localhost/phpmyadmin`.
4. Create a database named `haven_brook`.
5. Select the database, open the **SQL** tab, and run the script below.
6. Check the database settings in `config.php`:
   - host: `localhost`
   - database: `haven_brook`
   - username: `root`
   - password: (empty by default in XAMPP)
7. Open `http://localhost/haven-brook/` in your browser.

## Database Setup SQL (Copy into the SQL tab of PHPMyAdmin)

```sql
CREATE TABLE rooms (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  type VARCHAR(20) NOT NULL DEFAULT 'Meeting',
  capacity INT NOT NULL,
  description TEXT
);

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('user','admin') NOT NULL DEFAULT 'user',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE reservations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  room_id INT NOT NULL,
  date DATE NOT NULL,
  start_time TIME NOT NULL,
  end_time TIME NOT NULL,
  purpose VARCHAR(255),
  status ENUM('pending','approved','declined','cancelled') NOT NULL DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id),
  FOREIGN KEY (room_id) REFERENCES rooms(id)
);

INSERT INTO rooms (name, type, capacity, description) VALUES
('Meeting Room A', 'Meeting', 12, 'Projector, whiteboard, video call setup'),
('Meeting Room B', 'Meeting', 6, 'Small huddle room with a projector'),
('Study Room 1', 'Study', 4, 'Quiet place for studying, includes desks and power outlets'),
('Study Room 2', 'Study', 4, 'Quiet place with a whiteboard and desks'),
('Study Room 3', 'Study', 2, 'Private pod for solo or duo studies');
```

## How to Test

1. Go to `register.php` and create an account.
2. Log in at `login.php`. The homepage should greet you by name.
3. Click **Reserve this room** on any room.
4. Submit a booking, for example tomorrow from 10:00 to 11:00. A success message should appear.
5. Submit an overlapping time on the same room and date (for example 10:30 to 11:30). It should be rejected.
6. Submit 11:00 to 12:00 on the same room and date. It should be accepted.
7. Check the `reservations` table in phpMyAdmin to see the saved bookings.

## Demo Accounts

| Role  | Email | Password |
|-------|-------|----------|
| User  | (add after creating one) | (add) |
| Admin | (coming with the admin panel) | (add) |

## Project Structure

| File | Purpose |
|------|---------|
| `config.php` | Database connection, session start, `e()` output-escaping helper |
| `index.php` | Homepage with the room list |
| `register.php` | User registration |
| `login.php` | User login |
| `logout.php` | Ends the session |
| `reserve.php` | Reservation form and booking logic |

## Deployment Notes

1. Create a MySQL database on the hosting service.
2. Import the SQL above (or a phpMyAdmin export) into that database.
3. Edit `config.php` with the host's database name, username, password, and host.
4. Upload all project files to `public_html` (or the host's web root).
5. Open the live URL and run through the test steps above.

## Tech Stack

PHP, MySQL (PDO with prepared statements), HTML, CSS
