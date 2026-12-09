# Haven Brook

**A meeting room and study room reservation website** built with PHP and MySQL.

**Live site:** https://havenbrookwebdev.free.je

**Source code:** https://github.com/EclipseChan/haven-brook

Project category: H, Hotel / Room Reservation.

## About the Project

**Website name:** Haven Brook

**Purpose:** Haven Brook lets people reserve meeting rooms and study rooms online. Administrators review the requests and manage the rooms.

**Target users:**
- Students and staff who need a quiet study space or a room for a group meeting
- Administrators or room managers who approve bookings and maintain the room list

**Problem addressed:** Booking rooms through paper sign-up sheets or messages leads to double bookings, unclear availability and no record of who reserved what. Haven Brook checks every request against existing bookings, rejects overlapping time slots automatically, and gives administrators one place to approve, decline and track reservations.

## Features

**Users**
- Register, log in and log out (passwords are hashed, sessions are used)
- Home page with Meeting Rooms and Study Rooms categories, and the user's next three upcoming reservations
- Browse rooms by category, with each room's capacity and equipment shown as tags
- Search rooms by name or equipment (for example "projector" or "whiteboard")
- Reserve a room by date, start time, end time and purpose
- Validation: no empty fields, no past dates or times, end time must be after start time
- Automatic double-booking prevention: overlapping slots for the same room are rejected (back-to-back bookings are allowed)
- Booking confirmation page after each request
- My Bookings page with Upcoming, Past and Cancelled tabs and a status for each booking (pending, approved, declined or cancelled)
- Cancel your own upcoming bookings
- Account page showing the user's name and email
- Clear success and error messages on every form
- Responsive layout for desktop and mobile

**Administrators**
- Admin-only pages, protected on the server
- Dashboard with pending requests, approved bookings, total reservations, room and user counts, bookings today, and a monthly chart of approved bookings
- View all reservations and approve or decline pending ones
- Add, edit and delete rooms (list a room's equipment in its description, separated by commas, and it appears as tags)
- A room that has reservations cannot be deleted, so booking history is kept

## Screenshots

| Page | Screenshot |
|------|------------|
| Home Page (Unlogged) | ![Home Page (Unlogged)](screenshots/1.%20Home%20Page%20%28Unlogged%29.png) |
| Browse Rooms (Unlogged) | ![Browse Rooms (Unlogged)](screenshots/2.%20Browse%20Rooms%20%28Unlogged%29.png) |
| Login Page | ![Login Page](screenshots/3.%20Login%20Page.png) |
| Register Page | ![Register Page](screenshots/4.%20Register%20Page.png) |
| Home Page (User) | ![Home Page (User)](screenshots/5.%20Home%20Page%20%28User%29.png) |
| Browse Rooms (User) | ![Browse Rooms (User)](screenshots/6.%20Browse%20Rooms%20%28User%29.png) |
| My Bookings (User) | ![My Bookings (User)](screenshots/7.%20My%20Bookings%20%28User%29.png) |
| Accounts details (User) | ![Accounts details (User)](screenshots/8.%20Accounts%20details%20%28User%29.png) |
| Home Page (Admin) | ![Home Page (Admin)](screenshots/9.%20Home%20Page%20%28Admin%29.png) |
| Browse Rooms (Admin) | ![Browse Rooms (Admin)](screenshots/10.%20Browse%20Rooms%20%28Admin%29.png) |
| Admin Dashboard | ![Admin Dashboard](screenshots/11.%20Admin%20Dashboard.png) |
| Account details (Admin) | ![Account details (Admin)](screenshots/12.%20Account%20details%20%28Admin%29.png) |
| Booking Room (User) | ![Booking Room (User)](screenshots/13.%20Booking%20Room%20%28User%29.png) |
| Reservation Confirmed (User) | ![Reservation Confirmed (User)](screenshots/14.%20Reservation%20Confirmed%20%28User%29.png) |
| Room Management (Admin) | ![Room Management (Admin)](screenshots/15.%20Room%20Management%20%28Admin%29.png) |
| Add Rooms (Admin) | ![Add Rooms (Admin)](screenshots/16.%20Add%20Rooms%20%28Admin%29.png) |
| Mobile Showcase | ![Mobile Showcase](screenshots/17.%20Mobile%20Showcase.png) |

## Database

**Database name:** `haven_brook` (on the hosting service the name carries the host's account prefix)

**Tables**

| Table | Purpose |
|-------|---------|
| `users` | Registered accounts. Stores the name, a unique email, a hashed password and a role (`user` or `admin`). |
| `rooms` | The rooms that can be booked. Stores the name, type (`Meeting` or `Study`), capacity and description (which lists the equipment). |
| `reservations` | One row per booking. Links a user to a room and stores the date, start and end time, purpose and status (`pending`, `approved`, `declined` or `cancelled`). |

**Relationships:** one user has many reservations, and one room has many reservations. `reservations.user_id` references `users.id`, and `reservations.room_id` references `rooms.id`.

**ERD**

![ERD](docs/erd.png)

The same diagram as an editable vector file: [docs/erd.svg](docs/erd.svg).

**SQL files**
- [`database_setup.sql`](database_setup.sql): schema and sample rooms, used for setup
- [`database_export.sql`](database_export.sql): phpMyAdmin export of the database

## Security Measures

- Passwords are stored with `password_hash()` and checked with `password_verify()`
- All database queries that use user input are PDO prepared statements, which protects against SQL injection
- All output is escaped with an `e()` helper that wraps `htmlspecialchars()`
- The session ID is regenerated on login
- Every private page checks the session on the server, and every admin page also checks the admin role
- Users can only view their own booking confirmation and cancel their own reservations
- Database credentials are kept in `config.local.php`, which is excluded from Git

## Demo Accounts

These are demo-only accounts that exist on the live site. They are not real or personal accounts.

| Role  | Email | Password |
|-------|-------|----------|
| User  | user@haven-brook.test | Demo1234! |
| Admin | admin@haven-brook.test | Demo1234! |

## Requirements

- PHP 8.0 or newer
- MySQL or MariaDB
- XAMPP (or any Apache + PHP + MySQL stack) for local use
- An internet connection in the browser, so the Google Fonts (Manrope and Playfair Display) can load

## Local Setup (XAMPP)

1. Copy the project folder into `C:\xampp\htdocs\` (for example `C:\xampp\htdocs\haven-brook`).
2. Start **Apache** and **MySQL** from the XAMPP Control Panel.
3. Open phpMyAdmin at `http://localhost/phpmyadmin`.
4. Create a database named `haven_brook`.
5. Select the database, open the **Import** tab, choose `database_setup.sql` from the project folder, and click **Go**.
6. No further configuration is needed. `config.php` defaults to host `localhost`, database `haven_brook`, user `root`, empty password.
7. Open `http://localhost/haven-brook/` in your browser.

If your local MySQL uses a different user or password, create a `config.local.php` next to `config.php` with your values (see `config.local.example.php`). This file is ignored by Git.

## Creating an Admin Account

1. Sign up for a normal account on the Sign Up page.
2. In phpMyAdmin, run:

```sql
UPDATE users SET role = 'admin' WHERE email = 'admin@haven-brook.test';
```

3. Log out and log in again. Admins are taken to the admin dashboard.

## How to Test

1. Sign up for an account, then log in. The home page greets you by name.
2. Open **Browse**, choose Meeting Rooms, and search for "projector". Only rooms with a projector are listed.
3. Click **Reserve** on a room and book a slot for tomorrow, 10:00 to 11:00. You see the confirmation page with the status `Pending`.
4. Book an overlapping time on the same room and date (10:30 to 11:30). It should be rejected.
5. Book 11:00 to 12:00 on the same room and date. It should be accepted.
6. Open **My Bookings** and cancel a booking. It moves to the Cancelled tab.
7. Log in as the admin. Approve and decline pending requests on the dashboard, then add, edit and delete a room.
8. Try to delete a room that has reservations. It should be blocked with a message.

## Project Structure

| File | Purpose |
|------|---------|
| `config.php` | Database connection (PDO), session start, timezone, `e()` output-escaping helper |
| `config.local.example.php` | Template for the host's database credentials (copy to `config.local.php`) |
| `database_setup.sql` | Database schema and sample rooms |
| `header.php` / `footer.php` | Shared page layout: sidebar navigation, and the login / sign-up layout |
| `ui.php` | Helper functions for icons, room icons and booking times |
| `style.css` | Site styles (full-width layout, responsive) |
| `assets/` | SVG icons used across the site |
| `index.php` | Home page with room categories and upcoming reservations |
| `browse.php` | Browse and search rooms by category |
| `reserve.php` | Reservation form and booking logic |
| `booking_confirmation.php` | Confirmation page shown after a booking request |
| `booking_card.php` | Reusable booking row used on the home and My Bookings pages |
| `my_reservations.php` | User's bookings (Upcoming, Past, Cancelled) and cancellation |
| `account.php` | The logged-in user's profile |
| `register.php` / `login.php` | Sign up and log in pages |
| `auth_form.php` | Form shared by the sign-up and log-in pages |
| `logout.php` | Ends the session |
| `admin/index.php` | Dashboard, all reservations, approve and decline |
| `admin/rooms.php` | Room list and delete |
| `admin/room_form.php` | Add and edit rooms |
| `docs/` | ERD diagram (PNG and SVG) |

## Tech Stack

PHP, MySQL (PDO with prepared statements), HTML, CSS (custom stylesheet with SVG icons and Google Fonts)

## Possible Future Improvements

- An admin page for managing users
- Email notifications when a request is approved or declined
- CSRF tokens on forms
- Profile pictures, with a secure image upload (file type and size checks)

## Credits

- UI/UX design: Cellyn Sandoval, Bohdana Balansay; Figma concept: https://www.figma.com/design/8YezyAHZ2QFCIxSc1f9rVR/Untitled?node-id=0-1&t=zsENImjh8l2fTxgB-0
- Backend (PHP and MySQL): Euan Joseph Vera Cruz
- Frontend: Justine Philip Raguin
- Quality Assurance: Monica Jane Robiso, Edrian Deblois
- Database Administrator: JD Butanas
