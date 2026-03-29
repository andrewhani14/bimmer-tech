# CarPlay / MMI firmware download (Symfony)

This application replaces the legacy JSON + PHP API + Vue page with a Symfony 7 app: a public download checker, the same JSON API behaviour, and an EasyAdmin panel to manage firmware rows.

## Requirements

- PHP 8.2 or newer with extensions: `ctype`, `iconv`, `pdo_sqlite` (default) or PDO for your database
- Composer 2.x
- SQLite (default) **or** MySQL/MariaDB/PostgreSQL if you change `DATABASE_URL`

## Install and run (local / Linux)

```bash
cd symfony-app
composer install
cp .env .env.local   # optional: set APP_SECRET, DATABASE_URL, SHOP_URL
php bin/console doctrine:migrations:migrate --no-interaction
php bin/console app:load-software-versions --force
php bin/console app:create-admin you@company.com 'password'
```

Start the dev server (pick one):

```bash
php -S 0.0.0.0:8000 -t public
# or, if you use Symfony CLI:
# symfony server:start
```

Then open:

| URL | Purpose |
|-----|---------|
| `http://localhost:8000/carplay/software-download` | Customer firmware check page |
| `POST http://localhost:8000/api2/carplay/software/version` | Same API as before (`version`, `mcuVersion`, `hwVersion` — form POST or JSON) |
| `http://localhost:8000/login` | Admin sign-in |
| `http://localhost:8000/admin` | EasyAdmin — manage `SoftwareVersion` rows |

Default seed data is loaded from `data/softwareversions.json` (copy of the original list). The CLI `app:load-software-versions` preserves **row order** (used when two rows share the same customer version string).

### Environment variables

| Variable | Purpose |
|----------|---------|
| `APP_SECRET` | Random string; set in production |
| `DATABASE_URL` | Default: SQLite file under `var/data.db` |
| `SHOP_URL` | “Go back to the shop” link on the public page (default `https://bimmer-tech.net/`) |

## Managing software versions (non-developers)

1. Sign in at `/login` with an admin account (`app:create-admin` creates `ROLE_ADMIN` users).
2. Open **Software versions** in the admin menu.
3. **Sort order** matters: smaller numbers are checked first. When adding a new firmware line, place it in the correct order (often append a new row at the end with the next sort index, or use the list order in EasyAdmin).
4. Fields match the old JSON:
   - **Product line** (`name`): e.g. `MMI Prime CIC`, `LCI MMI Prime NBT`
   - **Display version** (`systemVersion`): e.g. `v3.3.7.mmipri.c`
   - **Match key** (`systemVersionAlt`): what the customer types (without the leading `v`)
   - **Main / ST / GD links**: Google Drive URLs; leave empty where the legacy data had empty strings
   - **Latest**: if enabled, customers on that version see “Your system is upto date!” with no download links

## Automated tests

Prepare the test database once:

```bash
APP_ENV=test php bin/console doctrine:migrations:migrate --no-interaction
APP_ENV=test php bin/console app:load-software-versions --force
./vendor/bin/phpunit
```

## Optional: MySQL / PostgreSQL

Set `DATABASE_URL` in `.env.local` to your server, then:

```bash
php bin/console doctrine:migrations:migrate --no-interaction
php bin/console app:load-software-versions --force
```

To generate raw SQL for review (schema only):

```bash
php bin/console doctrine:schema:update --dump-sql
```

Data is loaded via `app:load-software-versions` (not hand-written INSERTs) so it stays aligned with `data/softwareversions.json`.

## Help image (optional)

Place a screenshot at `public/images/mmi_software_version.jpg` for the “What is my current software?” modal. If the file is missing, the modal still opens but hides the image and shows a short note.
