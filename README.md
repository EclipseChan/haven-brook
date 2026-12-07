# Haven Brook

A meeting room and study room reservation website built with PHP and MySQL.

## Purpose and Target Users

Haven Brook lets students, staff and teams reserve meeting rooms and study rooms online, replacing manual sign-up sheets and preventing double bookings. Administrators approve or decline requests and manage the rooms.

## Features

**Users**
- Register, log in and log out (passwords are hashed, sessions are used)
- View the list of meeting and study rooms with capacity and description
- Reserve a room by date, start time, end time and purpose
- Validation: no empty fields, no past dates or times, end time must be after start time
- Double-booking prevention: overlapping slots for the same room are rejected (back-to-back bookings are allowed)
- My Reservations page with status (pending, approved, declined, cancelled) and cancellation of own bookings

**Admin**
- Admin-only pages protected on the server
- Dashboard: total rooms, registered users, pending requests, approved bookings, bookings today
- Approve or decline pending reservations
- Add, edit and delete rooms (a room with reservations cannot be deleted)

## Requirements

- PHP 8.0 or newer
- MySQL or MariaDB
- XAMPP (or any Apache + PHP + MySQL stack)

## Local Setup (XAMPP)

1. Copy the project folder into `C:\xampp\htdocs\` (for example `C:\xampp\htdocs\haven-brook`).
2. Start **Apache** and **MySQL** from the XAMPP Control Panel.
3. Open phpMyAdmin at `http://localhost/phpmyadmin`.
4. Create a database named `haven_brook`.
5. Select the database, open the **Import** tab, choose `database_setup.sql` from the project folder, and click **Go**.
6. No further configuration is needed locally. `config.php` defaults to host `localhost`, database `haven_brook`, user `root`, empty password. `haven_brook`, user `root`, empty password.
7. Open `http://localhost/haven-brook/` in your browser.

## Database Setup

The full schema and sample rooms are in [`database_setup.sql`](database_setup.sql). Import it through phpMyAdmin as described in Local Setup.

**Tables**

| Table | Purpose |
|-------|---------|
| `users` | Registered accounts, with hashed passwords and a `user` or `admin` role |
| `rooms` | Meeting and study rooms with type, capacity and description |
| `reservations` | Bookings linking a user to a room, with date, time, purpose and status |

## Creating an Admin Account

1. Register a normal account on `register.php`.
2. In phpMyAdmin, run:

```sql
UPDATE users SET role = 'admin' WHERE email = 'admin@havenbrook.test';
```

3. Log out and log in again. Admins are taken to the admin dashboard.

## How to Test

1. Register an account at `register.php`, then log in at `login.php`.
2. Open **Browse** and click **Reserve** on any room and book a slot for tomorrow, 10:00 to 11:00. The confirmation screen shows the request as pending approval. Open **My Bookings** to see it under **Upcoming**.
3. Book an overlapping time on the same room and date (10:30 to 11:30). It should be rejected.
4. Book 11:00 to 12:00 on the same room and date. It should be accepted.
5. Cancel a booking from My Reservations. It moves to the **Cancelled** tab.
6. Log in as admin. Approve and decline pending requests, then add, edit and delete a room.

## Demo Accounts

Create these accounts through `register.php` (and promote the admin as shown above). They are demo-only, not real accounts.

| Role  | Email | Password |
|-------|-------|----------|
| User  | user@havenbrook.test | Demo1234! |
| Admin | admin@havenbrook.test | Demo1234! |

## Project Structure

| File | Purpose |
|------|---------|
| `config.php` | Database connection (PDO), session start, timezone, `e()` output-escaping helper |
| `config.local.example.php` | Template for the host's database credentials (copy to `config.local.php`) |
| `header.php` / `footer.php` | Shared page layout and navigation |
| `style.css` | Site styles |
| `index.php` / `browse.php` | Home dashboard and searchable room list |
| `booking_confirmation.php` | Confirmation and status for a submitted booking |
| `register.php` | User registration |
| `login.php` | User login |
| `logout.php` | Ends the session |
| `reserve.php` | Reservation form and booking logic |
| `my_reservations.php` | User's bookings and cancellation |
| `admin/index.php` | Dashboard, all reservations, approve/decline |
| `admin/rooms.php` | Room list and delete |
| `admin/room_form.php` | Add and edit rooms |

## Deployment Notes

1. Create a MySQL database on the hosting service.
2. Import the SQL above (or a phpMyAdmin export) into that database.
3. On the host, copy `config.local.example.php` to `config.local.php` and enter the host's database name, username, password and host. This file is never committed to GitHub.
4. Upload all project files to `public_html` (or the host's web root).
5. Open the live URL and run through the test steps above.

## Tech Stack

PHP, MySQL (PDO with prepared statements), HTML, CSS