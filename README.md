# Clinic Appointment System

Clinic Appointment System is a Laravel 12 + Vue 3 + Inertia application for managing patients, doctors, appointments, schedules, reports, queued email notifications, and PDF exports.

## Stack

- Laravel 12
- Vue 3 with Inertia
- Tailwind CSS
- MySQL
- Database queues
- Mailtrap
- `barryvdh/laravel-dompdf`
- `simplesoftwareio/simple-qrcode`

## Setup

1. Install dependencies:
   `composer install`
   `npm install`
2. Create the MySQL database:
   `mysql -uroot -p -e "CREATE DATABASE clinic_appointment_system CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"`
3. Copy environment values:
   `cp .env.example .env`
4. Update `.env` with your database and Mailtrap credentials.
5. Generate the application key:
   `php artisan key:generate`
6. Run migrations and seed demo data:
   `php artisan migrate --seed`
7. Create the public storage symlink:
   `php artisan storage:link`
8. Build frontend assets:
   `npm run build`

## Local Development

Run the application stack:

`composer run dev`

This starts:

- Laravel web server
- Queue listener
- Log tailing
- Vite dev server

If you prefer manual processes:

- `php artisan serve`
- `php artisan queue:work`
- `npm run dev`

## Demo Accounts

- Admin: `admin@clinic.test` / `password`

Additional doctors and patients are seeded with random credentials. Use Tinker or the database to inspect them.

## Mailtrap

Set these values in `.env`:

- `MAIL_MAILER=smtp`
- `MAIL_HOST=sandbox.smtp.mailtrap.io`
- `MAIL_PORT=2525`
- `MAIL_USERNAME=your_mailtrap_username`
- `MAIL_PASSWORD=your_mailtrap_password`
- `MAIL_SCHEME=tls`

Queued email jobs are dispatched by the `AppointmentObserver` when appointments are created or when their status or schedule changes.

## Useful Commands

- `php artisan migrate:fresh --seed`
- `php artisan queue:work`
- `php artisan test`
- `npm run build`

## Features

- Role-based dashboards for admin, doctor, and patient
- Doctor and patient profile image uploads
- Full CRUD for doctors, patients, and appointments
- Manual appointment booking with doctor schedules as availability guidance
- Queue-backed Mailtrap notifications
- Observer-driven job dispatch
- Browser analytics and PDF report export
- QR code generation for appointment detail pages
