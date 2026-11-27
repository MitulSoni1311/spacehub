# SpaceHub

Internal meeting-room booking for a co-working reception desk: rooms, same-day bookings, overlap protection, day view, availability search, staff login, and admin-controlled permissions.

**New to the repo?** Use this README only: pick [Docker](#option-a-docker-recommended) or [local PHP](#option-b-local-development), run the listed commands, then sign in with the [demo users](#demo-users).

---

## Contents

1. [Technology stack & versions](#technology-stack--versions)
2. [What you need installed](#what-you-need-installed)
3. [Get the app running](#get-the-app-running)
4. [Environment variables](#environment-variables)
5. [Day-to-day commands](#day-to-day-commands)
6. [Quality & tests](#quality--tests)
7. [Demo users](#demo-users)
8. [Repository layout](#repository-layout)
9. [Troubleshooting](#troubleshooting)
10. [Assumptions and trade-offs](#assumptions-and-trade-offs)
11. [Future improvements](#future-improvements)
12. [AI tools used](#ai-tools-used)
13. [Further reading](#further-reading)

---

## Technology stack & versions

Versions below are **locked in `composer.lock` and `package-lock.json`**. After clone, `composer install` and `npm ci` install these exact versions.

### Runtime & application

| Layer | Technology | Version / constraint | Notes |
|--------|------------|----------------------|--------|
| Language | PHP | **^8.2** (Docker image `php:8.2-fpm-bookworm`) | Extensions: `pdo_mysql`, `zip` (build) |
| Framework | Laravel | **11.57.2** | Monolith: routes, controllers, Blade, Eloquent |
| UI | Blade | (Laravel) | Server-rendered pages |
| Interactions | Alpine.js | **3.17.5** | Cancel modal, mobile nav, login helpers |
| CSS | Tailwind CSS | **3.4.19** | `tailwind.config.js`, `@layer` in `resources/css/app.css` |
| JS bundler | Vite | **6.4.6** | `laravel-vite-plugin` **1.3.0** |
| HTTP server (Docker) | nginx + php-fpm | Debian Bookworm | Config: `docker/nginx/default.conf` |
| Database (prod path) | MySQL | **8.0** (`mysql:8.0` image) | MariaDB 10.4+ usually works for local XAMPP |

### Quality & testing

| Tool | Version | Command / config |
|------|---------|------------------|
| Pest | **3.8.7** | `php artisan test` |
| pest-plugin-laravel | **3.2.0** | `tests/Pest.php` |
| PHPUnit | **11.5.56** | Used by Pest |
| Laravel Pint | **1.30.4** | `./vendor/bin/pint` |
| PHPStan | **2.3.7** | `phpstan.neon` |
| Larastan | **3.0.0** | Level **5**, path `app/` |

### DevOps

| Tool | Details |
|------|---------|
| Docker Compose | **2 services:** `app` (build from `Dockerfile`), `db` (MySQL 8) |
| Docker build stages | `php:8.2-cli`, `node:20-bookworm-slim`, `php:8.2-fpm` |
| GitHub Actions | PHP **8.2**, `composer quality`, `npm run build` (see `.github/workflows/ci.yml`) |
| pre-commit (optional) | Pint → PHPStan → Pest (`.pre-commit-config.yaml`) |

### PHP dependencies (direct)

Declared in `composer.json`:

- **require:** `laravel/framework` ^11.31, `laravel/tinker` ^2.9  
- **require-dev:** `pestphp/pest` 3.8.7, `pestphp/pest-plugin-laravel` 3.2.0, `laravel/pint`, `larastan/larastan` 3.0, `phpunit/phpunit` 11.5.56, `fakerphp/faker`, `laravel/pail`, `mockery/mockery`, `nunomaduro/collision`

### Frontend dependencies (direct)

Declared in `package.json`:

- `vite` ^6.0.11, `tailwindcss` ^3.4.13, `alpinejs` ^3.17.5, `laravel-vite-plugin`, `postcss`, `autoprefixer`, `axios`, `concurrently`

---

## What you need installed

### Option A — Docker only

| Tool | Minimum |
|------|---------|
| Docker Desktop (or Docker Engine + Compose plugin) | Latest stable |
| Git | To clone the repo |

No local PHP, Composer, Node, or MySQL required.

### Option B — Local development

| Tool | Minimum | Check |
|------|---------|--------|
| PHP | **8.2+** | `php -v` |
| Composer | **2.x** | `composer -V` |
| Node.js | **20+** (Vite 6) | `node -v` |
| npm | **10+** | `npm -v` |
| MySQL | **8.0** (or MariaDB **10.4+**) | Server running on port 3306 |

**PHP extensions (typical):** `openssl`, `pdo`, `pdo_mysql`, `mbstring`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`, `fileinfo`.

---

## Get the app running

### Clone and enter the project

```bash
git clone <repository-url>
cd SpaceHub
```

Do **not** commit your local `.env`. Copy from the template:

```bash
cp .env.example .env
```

---

### Option A: Docker (recommended)

**1. Start everything (first time builds images):**

```bash
docker compose up --build
```

**2. Open in the browser:**

| URL | Purpose |
|-----|---------|
| http://localhost:8000/login | Sign in |
| http://localhost:8000 | Dashboard (after login) |

**What happens on start** (`docker/entrypoint.sh`):

1. Create `.env` from `.env.example` if missing; align DB settings with Compose env  
2. Wait for MySQL (`db` service)  
3. `php artisan key:generate` when needed  
4. `php artisan migrate --force` and `php artisan db:seed --force` (idempotent seeders)  
5. nginx + php-fpm serve on port **80** → host **8000**

**Docker env (already set in `docker-compose.yml`):**

- `DB_HOST=db`, `DB_DATABASE=spacehub`, user/password `spacehub`  
- Root MySQL password: `root` (container only)  
- `SPACEHUB_SEED_DEMO_BOOKINGS=true`

**Everyday Docker commands:**

```bash
docker compose up              # foreground after first build
docker compose up -d           # background
docker compose down            # stop; keeps volumes (data persists)
docker compose down -v         # stop; delete DB + storage volumes
docker compose up --build      # rebuild app image after code changes
docker compose logs -f app     # application logs
docker compose logs -f db      # database logs
```

**Reviewer persistence check:** create a booking → `docker compose down` (no `-v`) → `docker compose up` → booking still in day view.

---

### Option B: Local development

**1. Install PHP and JavaScript dependencies:**

```bash
composer install
npm ci
npm run build
php artisan key:generate
```

**2. Configure MySQL in `.env`:**

Docker uses `DB_HOST=db`. On your machine use **127.0.0.1**:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=spacehub
DB_USERNAME=spacehub
DB_PASSWORD=spacehub
```

Create database and user (adjust client path if needed):

```bash
mysql -uroot -e "CREATE DATABASE IF NOT EXISTS spacehub CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
mysql -uroot -e "CREATE USER IF NOT EXISTS 'spacehub'@'localhost' IDENTIFIED BY 'spacehub'; GRANT ALL ON spacehub.* TO 'spacehub'@'localhost'; FLUSH PRIVILEGES;"
```

On **XAMPP**, start **MySQL** in the control panel first. If you use `root` with an empty password instead:

```env
DB_USERNAME=root
DB_PASSWORD=
```

**3. Migrate, seed, run:**

```bash
php artisan migrate --seed
php artisan serve
```

Open **http://127.0.0.1:8000/login** (default `artisan serve` port **8000**).

**4. (Optional) Hot-reload frontend while editing CSS/JS:**

```bash
npm run dev
```

Run in a second terminal while `php artisan serve` is running.

**5. (Optional) All-in-one dev script (serve + queue + logs + Vite):**

```bash
composer dev
```

Requires `concurrently` (installed via `composer install` / `npm ci`).

---

## Environment variables

| Variable | Purpose | Docker default | Local typical |
|----------|---------|----------------|---------------|
| `APP_URL` | Links, redirects | `http://localhost:8000` | Same or `http://127.0.0.1:8000` |
| `APP_TIMEZONE` | Booking rules | `UTC` | `UTC` (change if required) |
| `DB_*` | Database | `db` / `spacehub` | `127.0.0.1` / your credentials |
| `SPACEHUB_SEED_DEMO_BOOKINGS` | Sample bookings on seed | `true` in Compose | `true` or `false` in `.env` |

Full template: **`.env.example`**. Never commit **`.env`**.

---

## Day-to-day commands

| Task | Command |
|------|---------|
| Run migrations | `php artisan migrate` |
| Fresh DB + seed | `php artisan migrate:fresh --seed` |
| Seed only | `php artisan db:seed` |
| Clear config cache | `php artisan config:clear` |
| Production assets | `npm run build` |
| Watch assets | `npm run dev` |

**Seeders (order in `DatabaseSeeder`):** `UserSeeder` → `PermissionSeeder` → `RoomSeeder` → `DemoBookingSeeder` (if enabled).

---

## Quality & tests

**Single command (same as CI quality gate):**

```bash
composer quality
```

Runs in order:

1. `./vendor/bin/pint --test` — code style  
2. `./vendor/bin/phpstan analyse --memory-limit=512M` — static analysis (level 5)  
3. `php artisan test` — Pest feature tests  

**Run individually:**

```bash
./vendor/bin/pint --test
./vendor/bin/pint                    # auto-fix style
./vendor/bin/phpstan analyse --memory-limit=512M
php artisan test
php artisan test --filter=BookingUiTest
```

**Optional pre-commit:**

```bash
pip install pre-commit
pre-commit install
pre-commit run --all-files
```

Requires `php` on PATH when hooks run.

**Commit message hook:** after clone, run `.\scripts\install-git-hooks.ps1` so local commits never keep unwanted `Co-authored-by` trailers.

### Optional SQL import

`database/spacehub.sql` is a MariaDB/MySQL dump (schema + seeded demo data). Import after creating an empty database:

```bash
mysql -u root -p spacehub < database/spacehub.sql
```

Prefer migrations: `php artisan migrate --seed`.

---

## Demo users

| Role  | Email                 | Password   |
|-------|------------------------|------------|
| Staff | `staff@spacehub.test`  | `password` |
| Admin | `admin@spacehub.test`  | `password` |

- **Admin:** all screens + **Roles & permissions** (`/admin/roles`).  
- **Staff:** only screens granted by admin (defaults: dashboard, rooms, day view, new booking, find rooms).

Reset users: `php artisan db:seed --class=UserSeeder`.

---

## Repository layout

```text
app/                  HTTP layer, BookingService, policies, enums
database/             migrations, factories, seeders
docker/               entrypoint, nginx, supervisord
resources/views/      Blade UI
resources/css|js/     Tailwind + Alpine (Vite)
routes/web.php        Web routes + auth + permission middleware
tests/                Pest feature tests
Dockerfile            Multi-stage PHP + Node build
docker-compose.yml    app + MySQL 8
```

Business rules and acceptance criteria: **`MASTER_IMPLEMENTATION_BRIEF.md`**.

---

## Troubleshooting

| Problem | What to do |
|---------|------------|
| Port **8000** in use | Stop other servers or change `ports` in `docker-compose.yml` / use `php artisan serve --port=8080` |
| Docker: `docker` not found | Install [Docker Desktop](https://www.docker.com/products/docker-desktop/); on Windows enable WSL2 |
| Docker: app exits waiting for MySQL | `docker compose logs db`; wait for health check |
| Docker: no CSS | `docker compose up --build` (assets built in image) |
| Local: connection refused / SQLSTATE | Start MySQL; check `DB_HOST`, database exists, user grants |
| Local: 419 / session issues | `php artisan config:clear`; check `APP_URL` matches browser URL |
| Blank styles locally | Run `npm run build` or `npm run dev` |
| Wrong login | Run `php artisan db:seed --class=UserSeeder` or `migrate:fresh --seed` |
| Fresh Docker DB | `docker compose down -v` then `docker compose up --build` |

**Security:** Passwords in `docker-compose.yml` and demo users are for **local review only**.

---

## Assumptions and trade-offs

| Topic | Decision |
|-------|----------|
| **Timezone** | `APP_TIMEZONE` (default **UTC** in `.env.example`). Operating hours 08:00–20:00 are evaluated in that zone. |
| **Same-day bookings** | Start and end must fall on the **same calendar day**; cross-midnight slots are rejected. |
| **Overlap model** | Half-open intervals `[start, end)` — adjacent back-to-back slots in one room are allowed. |
| **Cancellation** | Soft delete via `status` (`confirmed` / `cancelled`); cancelled rows stay for history but do not block availability. |
| **Concurrency** | `BookingService` uses a transaction, `lockForUpdate()` on the room row, then re-checks overlap before insert. This serializes concurrent creates per room; not a distributed lock. |
| **Architecture** | Single Laravel monolith (Blade + server validation) instead of a separate SPA API — smaller surface, easier CSRF and form flows for an internal tool. |
| **Roles** | Session login; **admin** has full access; **staff** sees only screens granted under **Roles & permissions**. Cancel is admin by default; staff needs `bookings.cancel`. |
| **Attendee count** | Optional on create; **required** for availability search (`people`) to filter by capacity. |
| **Demo data** | `SPACEHUB_SEED_DEMO_BOOKINGS` controls optional sample bookings (on in Docker Compose). |
| **Local vs Docker** | Reviewers should use **Docker** (`docker compose up --build`). Local XAMPP/MySQL path is documented for development. |

---

## Future improvements

With more time, the next items would be:

- **Edit / reschedule** an existing booking without cancel + recreate.
- **Stronger concurrency proof** — parallel HTTP test on MySQL (e.g. Paratest) for same-room double-book attempts.
- **Booking audit trail** — who cancelled and when (beyond `cancelled_at`).
- **General recurrence** — configurable RRULE instead of fixed “weekly × 4”.
- **Production hardening** — non-root container user, stricter CSP, `APP_DEBUG=false` template for deployment.
- **Email / calendar** notifications for members (out of scope for the take-home prototype).

---

## AI tools used

AI-assisted coding tools (IDE assistants and documentation helpers) were used during development to speed up scaffolding, tests, Docker wiring, and README drafting.

**How they were used:** exploring Laravel patterns, generating initial Blade/Tailwind layout, Pest examples, and static-analysis fixes.

**Author responsibility:** All code was reviewed manually. Booking rules, overlap logic, transactions, and test expectations were verified with **`composer quality`** (Pint, PHPStan, Pest). Design decisions and the ability to explain every file remain with the developer — ready for the live walkthrough in the interview.

---

## Further reading

| Document | Use |
|----------|-----|
| `MASTER_IMPLEMENTATION_BRIEF.md` | Requirements, overlap rules, definition of done |
| `AGENTS.md` | Contributor conventions |
| `.github/workflows/ci.yml` | CI pipeline |

---

## License

MIT (Laravel application skeleton). Submission for employer review.