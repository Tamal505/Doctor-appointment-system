# MediCare — Doctor Appointment System

A complete PHP + MySQL + CSS web application for booking and managing doctor appointments. Built with plain PHP (no framework) using mysqli, sessions for auth, and a custom design system.

## Features

**Public**
- Stylish, responsive homepage with live stats, "how it works", and featured doctors
- Doctor directory with search by name/specialization
- Doctor profile pages (bio, fee, availability)
- About page

**Patients**
- Sign up / sign in (secure password hashing)
- Dashboard with appointment stats and upcoming visits
- Book appointments (choose doctor, date, time, reason)
- View & cancel appointments
- View and download medical reports shared by doctors
- Edit profile (age, gender, blood group, address)

**Doctors**
- Sign up / sign in as a doctor
- Dashboard with today's schedule and stats
- Confirm / complete / cancel appointment requests
- Upload reports (notes + optional file attachment) for completed appointments
- Edit public profile (specialization, fee, bio, availability)

## Tech stack
- **Backend:** PHP (mysqli, sessions, password_hash/password_verify)
- **Database:** MySQL / MariaDB
- **Frontend:** Hand-written CSS (no framework) — Fraunces + Inter + IBM Plex Mono, a teal/pulse-red "vitals monitor" themed design system
- **JS:** Small vanilla script for mobile nav + confirm dialogs

## Setup (XAMPP / WAMP / Laragon / any local PHP+MySQL stack)

1. Copy the `doctor_appointment_system` folder into your server's web root
   (e.g. `htdocs/` for XAMPP, `www/` for WAMP).
2. Create the database by importing `database/schema.sql`:
   - Using phpMyAdmin: create nothing manually — just import the file, it creates the DB itself.
   - Or via CLI: `mysql -u root -p < database/schema.sql`
3. Open `config/db.php` and update `DB_USER` / `DB_PASS` if your MySQL root user has a password.
4. Visit `http://localhost/doctor_appointment_system/index.php` in your browser.

### Sample login (seeded doctors)
| Email | Password | Role |
|---|---|---|
| farhana@medicare.com | 123456 | Doctor (Cardiologist) |
| rakibul@medicare.com | 123456 | Doctor (Dermatologist) |

Or just click **Get started** to create your own patient/doctor account.

## Folder structure
```
doctor_appointment_system/
├── config/db.php              # DB connection
├── includes/                  # header, footer, auth helpers, sidebars
├── assets/css/style.css       # design system
├── assets/js/script.js
├── uploads/reports/           # doctor-uploaded report files land here
├── database/schema.sql        # tables + seed data
├── index.php, about.php, doctors.php, doctor_profile.php
├── signup.php, signin.php, logout.php, dashboard.php
├── patient/                   # patient dashboard, profile, booking, appointments, reports
└── doctor/                    # doctor dashboard, profile, appointments, upload_report
```

## Notes
- All forms use prepared statements (protection against SQL injection).
- Passwords are hashed with `password_hash()`.
- Report downloads are access-checked so a patient can only download their own files.
- This was built for learning/demo purposes — for production use, add CSRF tokens, rate limiting, and HTTPS.

## Tested
This project was run end-to-end on a local PHP 8.3 + MariaDB server: signup, login (patient & doctor), booking, confirming/completing appointments, uploading and downloading reports — all verified working with zero PHP warnings/errors.
