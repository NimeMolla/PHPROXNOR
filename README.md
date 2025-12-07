$readme = @'
# Roxnor — PHP Form Submission System

Short description
- Pure PHP (OOP, MVC), PSR-4 autoloading, simple auth (signup/login/logout), AJAX form submission with frontend+backend validation, and a submissions report. No frameworks.

Repository layout (important files)
- `app/` — core classes, controllers, models (PSR-4 namespace `App\`).
- `app/Config/config.php` — DB credentials, `salt`, `cookie_name`.
- `public/` — web root (entry `index.php`, `css/`, `js/`, `.htaccess`).
- `views/` — view templates.
- `db.sql` — database schema.
- `composer.json` — PSR-4 autoload config.
- `Dockerfile`, `docker-compose.yml` — optional container setup.

Prerequisites
- For Docker: Docker & Docker Compose.
- For XAMPP: XAMPP (Apache + MySQL) and optionally Composer.
- Composer (recommended) for autoload if `vendor/autoload.php` missing.

1) Recommended: Run with Docker (isolated)
- Build and start containers (from project root):
docker-compose up --build -d

- Import DB schema (wait a few seconds for MySQL to initialize):
docker-compose exec -T db sh -c 'mysql -u root -prootpassword phproxnor' < db.sql

- Open app: http://localhost:8080

Notes for Docker:
- The default docker-compose in this project uses MySQL root password `rootpassword`, DB `phproxnor`, and app DB user `app` / `secret`. If you changed compose values, update `app/Config/config.php` or use environment variables.

2) Alternative: Run with XAMPP / local Apache
- Start XAMPP Apache and MySQL (XAMPP Control Panel).
- Edit `app/Config/config.php` to match your local MySQL credentials. Example for default XAMPP:
'db' => [
  'host' => '127.0.0.1',
  'name' => 'phproxnor',
  'user' => 'root',
  'pass' => '', // XAMPP default
  'charset' => 'utf8mb4'
],

- Create the database and tables:
  - Use phpMyAdmin (`http://localhost/phpmyadmin`) → Import `db.sql`
  - OR from PowerShell / CMD:
mysql -u root -p phproxnor < db.sql
# Press Enter if password is empty

- Ensure Apache serves the `public/` folder:
  - Option A: Access via `http://localhost/PHPROXNOR/public/`
  - Option B (recommended): set Apache DocumentRoot to `c:\xampp\htdocs\PHPROXNOR\public` or create a VirtualHost for `roxnor.local`.

3) Composer / Autoload
- If `vendor/autoload.php` is missing, run:
composer install
# or with Docker (if composer not installed locally)
docker run --rm -v ${PWD}:/app -w /app composer install

4) Basic usage / test flow
- Visit `http://localhost:8080` (Docker) or `http://localhost/PHPROXNOR/public/` (XAMPP if not using vhost).
- Signup: `/signup` → create a user.
- Login: `/login` → sets `$_SESSION['user_id']`.
- Create submission: `/submission/create` — complete the form and submit (AJAX).
- View reports: `/submission/list` — filter by date range and/or user id.

5) Important implementation notes
- Passwords hashed with `password_hash()`.
- PDO prepared statements used (see `app/Core/Database.php` and models).
- `buyer_ip` stored from `$_SERVER['REMOTE_ADDR']`.
- `hash_key` computed as `hash('sha512', receipt_id . salt)` — change `salt` in `app/Config/config.php` before production.
- Frontend validation uses JS; backend re-validates everything.
- Cookie (name in `app/Config/config.php`) prevents multiple submissions in 24 hours — both client and server check it.

6) Troubleshooting
- 404 when opening `http://localhost/PHPROXNOR/public/`: either set Apache DocumentRoot to `public/` or add base-path stripping in `public/index.php` so routes work from a subfolder (I can patch this if you want).
- Parse error "unexpected '<'": some view files accidentally started with `<?php` immediately followed by HTML. Remove leading `<?php` from view files that begin with HTML.
- DB connection error: confirm `app/Config/config.php` values and MySQL is running.
- If sessions not working: ensure PHP session save path is writable by Apache/PHP.

7) Security / production notes
- Replace sample DB passwords and `salt`.
- Use TLS, environment variables for secrets, and a secure Docker/DB setup in production.

8) Build & publish Docker image (optional)
docker build -t <yourhubuser>/roxnor:latest .
docker login
docker push <yourhubuser>/roxnor:latest

Contact / next steps
- If you want, I can:
  - Patch `public/index.php` to auto-handle subfolder base paths.
  - Fix the stray `<?php` issues in views.
  - Run `composer install` (if you allow file operations).
  - Update this `README.md` file for any customizations you made.
'@
Set-Content -Path "C:\xampp\htdocs\PHPROXNOR\README.md" -Value $readme -Encoding UTF8