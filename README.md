# DaVinci After School

A web app that lets teachers book rooms at their school. I built it as a project for my high school, Liceo Scientifico "L. Da Vinci" in Jesi.

Teachers sign in with their school account, pick a day and a time slot, and the app shows only the rooms that are free in that slot. They can then book one, review their upcoming and today's bookings, and cancel them.

## Features

- Sign in with school credentials (authenticated against the school's LDAP directory)
- Book an event with a description, day, start and end time, and optional notes
- Room picker filtered by building and room type, showing only rooms free in the chosen slot
- Lists of upcoming bookings and today's bookings
- Report of a teacher's own bookings
- "Special" room type alongside classrooms and other spaces, with a description shown in the picker
- Cancel a booking
- Validation: the end time must be after the start time, and bookings can only be made for days after today

### Admin

- Built-in `admin` account (password hash in `ADMIN_PASS`) and an admin user type
- Book a room on behalf of any teacher
- Admin dashboard with room management (`/admin/aule`) and substitutions management (`/admin/sostituzioni`)
- Substitutions: record which teacher covers which class and hour, and export the list as PDF
- Public substitution display pages for today (`/displaySostituzioni`) and tomorrow (`/displaySostituzioniDomani`), which need no login
- Import of teachers and classes from the school's LDAP directory

## Tech stack

**Frontend**
- AngularJS 1.7 (`ngRoute`, `ngStorage`)
- Bootstrap 3, Font Awesome
- SweetAlert2, Moment.js, Bootstrap DateTimePicker, Select2, pdfmake

**Backend**
- PHP with PDO
- MySQL
- LDAP for authentication
- JWT ([firebase/php-jwt](https://github.com/firebase/php-jwt), bundled in `server/jwt`) for API authorization

## Project structure

```
index.html            Entry point of the single page app
applicazione/         App bootstrap: routes, config, services, directives
moduli/
  autenticazione/     Login
  home/               Home page
  dashboard/          Dashboard
  admin/              Rooms, substitutions and admin dashboard
  eventi/             New booking, today's and upcoming bookings, report
assets/               CSS, images, datetimepicker
server/
  config.php          Database connection and settings
  define.php          LDAP, JWT and admin password constants
  ws/                 HTTP endpoints (login, eventi, docenti, classi, sostituzioni)
  mgr/                Business logic (LoginMgr, EventiMgr, DocentiMgr, SostituzioniMgr)
  jwt/                JWT library
```

## Setup

You need a web server with PHP (with the `pdo_mysql` and `ldap` extensions), a MySQL database, and access to an LDAP server.

1. Copy the project into your web server's document root.
2. Edit `server/config.php` with your database host, user, password and database name.
3. Edit `server/define.php` with your LDAP server details, the secret key used to sign JWTs (`TK_KEY`) and the bcrypt hash of the admin password (`ADMIN_PASS`, generate it with `password_hash($pwd, PASSWORD_BCRYPT)`).
4. Create the database tables the backend expects, all with the `klv_` prefix: `klv_aule` (rooms), `klv_attivita` (bookings), `klv_docenti` (teachers), `klv_classi` (classes) and `klv_sostituzioni` (substitutions).
5. Open `index.html` in the browser through the web server.

The frontend calls the backend at `server/ws/` (see `applicazione/config.js`).

## Notes

- The LDAP search base and the credentials in `server/config.php` and `server/define.php` are placeholders and must be adapted to your environment. Don't commit real credentials.
- The UI is in Italian.

## Author

Kelvin Olaiya, class 5BS, Liceo Scientifico "L. Da Vinci" Jesi.
