# Elder Care Management (Laravel)

The Laravel application implements the confirmed project workflows: account approval and role checks, patient and employee search, group and roster management, date/time based appointment scheduling, doctor meeting and prescription approval, caregiver activity tracking, missed activity reporting, family access codes, and monthly cash billing.

## View and asset organization

- `resources/views/layouts/app.blade.php` provides the shared Everwell header, responsive menu, alerts, and footer.
- `resources/views/layouts/navigation.blade.php` contains role-aware navigation.
- Page templates live directly under `resources/views/`; sign-in and registration templates are under `resources/views/auth/`.
- The partner's editable stylesheet and menu behavior are kept in `../assets/css/style.css` and `../assets/js/script.js`. Their Laravel-served copies are `public/css/style.css` and `public/js/app.js`.
- Selected project images are served from `public/images/`. Do not copy personal documents from the source images folder into public assets.

## Local setup

Requirements: PHP 8.3+, Composer, MySQL with the `pdo_mysql` extension enabled, and Node.js/npm if you want to build frontend assets. The Laravel app uses a fresh database separate from the legacy SQL schema in the repository root.

```sh
composer install
copy .env.example .env
php artisan key:generate
```

Create an empty MySQL database named `elderly_care_laravel` (or set `DB_DATABASE` to another new database) and set `DB_USERNAME` / `DB_PASSWORD` in `.env` to credentials that can access it. Do not point these migrations at the legacy `elderly_care_management` database created from `../database/schema.sql`; its column names differ from the Laravel schema.

Set `INITIAL_ADMIN_EMAIL` and `INITIAL_ADMIN_PASSWORD` in `.env` before the initial seed if you want a first Admin account. Then run:

```sh
php artisan migrate --seed
```

Clear the initial Admin password from `.env` after seeding. The seeder only creates that account if both values are set and the email does not already exist. Admin/Supervisor can create staff accounts and approve registrations. Create patient groups on the Roster page, assign patients to a group on the Patients page, then create that group's roster. Patients in the group are assigned across the selected caregivers.

To automatically mark activities missed after their deadline, keep Laravel's scheduler running locally:

```sh
php artisan schedule:work
```

The roster form includes suggested daily activity times that can be changed to match the project's final schedule. Appointment time availability uses the date and interval stored on that roster. Doctor appointment slots are treated as exclusive at an exact time.

## Confirmed billing rules

- Daily care: $10 for each daily care record marked completed.
- Doctor appointments: $50 for each completed appointment.
- Medication: $5 per medication whose active dates overlap the invoice month.
- Payments are cash only.
- An invoice is unique per patient and calendar month. Repeating Update returns the existing invoice and does not duplicate line items.

The project notes do not define partial-month medication proration. The current implementation charges $5 for a medication if its active dates overlap any part of that month. The project notes also do not define activity deadlines; the suggested times shown on the roster form are editable defaults.
