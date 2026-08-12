# Vehicle Scan

Vehicle Scan is a Laravel app for turning CCTV/ANPR snapshots into structured plate-recognition
records. Upload a photo of a vehicle (with the target vehicle highlighted by a green bounding
box, as ANPR systems typically produce), and the app sends it to OpenAI's GPT-4o Vision model to
extract:

- **Plate number**
- **Vehicle type** (car, bus, truck, bike, ...)
- **Confidence** of the plate read
- **Address**, **speed**, and **captured-at timestamp**, read from the overlay text burned into
  the image itself

Each scan is saved with its source photo and extracted data, searchable by plate number, and
scoped to the user who uploaded it.

## Access model

The app is not open registration — only accounts explicitly listed in
[`database/seeders/AllowedUsersSeeder.php`](database/seeders/AllowedUsersSeeder.php) can sign in
and use it (enforced by the `EnsureUserIsAllowed` middleware). A "Try the demo" button on the
login page (toggle via `DEMO_LOGIN_ENABLED`) lets reviewers sign in as the first allow-listed user
without needing credentials.

## Requirements

- PHP 8.2+
- Composer
- MySQL (this project was built against XAMPP's MySQL, but any MySQL/MariaDB server works)
- Node.js 18+ and npm
- An OpenAI API key with access to a vision-capable model (`gpt-4o`)

## Installation

1. **Install PHP dependencies**
   ```bash
   composer install
   ```

2. **Install JS dependencies and build front-end assets**
   ```bash
   npm install
   npm run build
   ```

3. **Create your environment file**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Configure `.env`**
   - `DB_*` — point at your MySQL server and create the database it names (e.g. via
     phpMyAdmin/HeidiSQL, or `mysql -u root -e "CREATE DATABASE vehicle_scan_app"`).
   - `APP_URL` — set to the exact address you'll browse to (e.g. `http://127.0.0.1:8000`).
     Mismatches here cause uploaded images and other generated links to point at the wrong host.
   - `OPENAI_API_KEY` — required for plate extraction to work.
   - `OPENAI_DAILY_LIMIT` — app-wide cap on scans processed per day (defaults to 20).
   - `DEMO_LOGIN_ENABLED` — set to `false` to hide the demo login button.

5. **Run migrations**
   ```bash
   php artisan migrate
   ```

6. **Seed the allow-list**
   Edit the user list in `database/seeders/AllowedUsersSeeder.php` to the accounts you want to
   allow, then run:
   ```bash
   php artisan db:seed --class=AllowedUsersSeeder
   ```

7. **Link storage** (so uploaded photos are servable over HTTP)
   ```bash
   php artisan storage:link
   ```

8. **Start the app**
   ```bash
   php artisan serve
   ```
   Visit the login page (e.g. `http://127.0.0.1:8000/login`) and sign in with a seeded account,
   or click **Try the demo**.

## Everyday development

- `npm run dev` — Vite dev server with hot reload while working on views/CSS/JS.
- `npm run build` — compile production assets (run this after any front-end change if you're not
  running `npm run dev`).
- `php artisan migrate:fresh --seed` — reset the database and reseed allow-listed users.
