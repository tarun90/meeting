# AFDB Annual Meeting 2026 — Laravel Web Platform

A full-featured Laravel 11 event management platform for the African Development Bank Annual Meeting 2026, themed around the AfDB.org brand identity (Navy · Gold · Teal).

---

## ✨ Features

| Area | Details |
|------|---------|
| **Public Site** | Home hero, featured sessions, featured speakers, Africa SVG map, Knowledge Challenge Q&A |
| **Sessions** | Filterable by day (May 25–29), session type badges, one-click registration |
| **Speakers** | Full speaker roster with avatar initials, titles, countries |
| **Africa Map** | Interactive SVG map with regional breakdowns and key facts |
| **Knowledge Challenge** | 5-question MCQ with instant feedback, modal form capture |
| **Admin Panel** | Dashboard, Sessions CRUD, Speakers CRUD, Q&A responses, User registrations |
| **Auth** | Login / Register / Logout with admin role guard |

---

## 🛠 Tech Stack

- **Laravel 11** (PHP 8.2+)
- **MySQL** (or SQLite for local dev)
- **Blade** templates — no front-end build step required
- **Vanilla CSS** — custom AfDB design system (no Tailwind/Bootstrap dependency)
- **Vanilla JS** — Q&A module, scroll animations

---

## 🚀 Quick Start

### 1. Clone & Install

```bash
git clone https://github.com/your-org/afdb2026.git
cd afdb2026
composer install
```

### 2. Environment

```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env` and set your database credentials:

```env
DB_CONNECTION=mysql
DB_DATABASE=afdb2026
DB_USERNAME=root
DB_PASSWORD=your_password
```

> **SQLite (fastest local setup):**
> ```env
> DB_CONNECTION=sqlite
> # DB_DATABASE defaults to database/database.sqlite
> ```
> ```bash
> touch database/database.sqlite
> ```

### 3. Migrate & Seed

```bash
php artisan migrate
php artisan db:seed
```

This seeds:
- **Admin user** → `admin@afdb2026.org` / `AfDB2026!`
- All 15 conference sessions (May 25–29)
- 8 featured speakers

### 4. Run

```bash
php artisan serve
```

Visit: **http://localhost:8000**

---

## 📁 Project Structure

```
afdb2026/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── HomeController.php
│   │   │   ├── SessionController.php
│   │   │   ├── SpeakerController.php
│   │   │   ├── MapController.php
│   │   │   ├── QaController.php
│   │   │   ├── Auth/
│   │   │   │   ├── LoginController.php
│   │   │   │   └── RegisterController.php
│   │   │   └── Admin/
│   │   │       ├── DashboardController.php
│   │   │       ├── AdminSessionController.php
│   │   │       ├── AdminSpeakerController.php
│   │   │       ├── AdminQaController.php
│   │   │       └── AdminUserController.php
│   │   └── Middleware/
│   │       └── AdminMiddleware.php
│   ├── Models/
│   │   ├── User.php
│   │   ├── Session.php
│   │   ├── Speaker.php
│   │   ├── QaResponse.php
│   │   └── SessionRegistration.php
│   └── Providers/
│       └── AppServiceProvider.php
│
├── database/
│   ├── migrations/
│   │   ├── ..._create_users_table.php
│   │   ├── ..._create_sessions_table.php
│   │   ├── ..._create_speakers_table.php
│   │   ├── ..._create_qa_responses_table.php
│   │   └── ..._create_session_registrations_table.php
│   └── seeders/
│       └── DatabaseSeeder.php
│
├── public/
│   ├── css/
│   │   └── afdb.css          ← Full AfDB design system
│   └── js/
│       └── afdb.js           ← Q&A module + scroll animations
│
├── resources/views/
│   ├── layouts/app.blade.php ← Master layout + nav + footer
│   ├── home/index.blade.php
│   ├── sessions/index.blade.php
│   ├── speakers/index.blade.php
│   ├── map/index.blade.php
│   ├── qa/index.blade.php
│   ├── auth/
│   │   ├── login.blade.php
│   │   └── register.blade.php
│   ├── admin/
│   │   ├── dashboard.blade.php
│   │   ├── sessions/
│   │   │   ├── index.blade.php
│   │   │   └── form.blade.php
│   │   ├── speakers/
│   │   │   ├── index.blade.php
│   │   │   └── form.blade.php
│   │   ├── qa/index.blade.php
│   │   └── users/index.blade.php
│   └── vendor/pagination/default.blade.php
│
├── routes/web.php
├── bootstrap/app.php
└── composer.json
```

---

## 🔐 Admin Access

After seeding, go to `/login`:

| Field | Value |
|-------|-------|
| Email | `admin@afdb2026.org` |
| Password | `AfDB2026!` |

Then visit `/admin` for the full dashboard.

---

## 🎨 Design System

All styles live in `public/css/afdb.css` using CSS custom properties:

| Variable | Value | Usage |
|----------|-------|-------|
| `--gold` | `#C8A84B` | Primary accent, CTAs |
| `--gold-light` | `#E8D08A` | Hover states |
| `--navy` | `#0A1628` | Page background |
| `--navy-mid` | `#122240` | Cards, sidebar |
| `--teal` | `#00B4A0` | Secondary accent |
| `--text-muted` | `#5A6478` | Subtitles, metadata |

Typography: **Playfair Display** (headings) + **DM Sans** (body) — loaded from Google Fonts.

---

## 📦 Deployment (Production)

```bash
# Optimise autoloader & config
composer install --optimize-autoloader --no-dev
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Run migrations
php artisan migrate --force

# Seed if fresh database
php artisan db:seed --force
```

Set `APP_ENV=production` and `APP_DEBUG=false` in your `.env`.

---

## 🗺 Routes Overview

| Method | URI | Name | Description |
|--------|-----|------|-------------|
| GET | `/` | `home` | Landing page |
| GET | `/sessions` | `sessions` | Sessions list (filterable by `?day=`) |
| POST | `/sessions/register` | `sessions.register` | Register for a session |
| GET | `/speakers` | `speakers` | Full speaker roster |
| GET | `/map` | `map` | Africa SVG map |
| GET | `/qa` | `qa` | Knowledge Challenge |
| POST | `/qa/submit` | `qa.submit` | AJAX answer submission |
| GET | `/login` | `login` | Login form |
| POST | `/login` | — | Process login |
| POST | `/logout` | `logout` | Logout |
| GET | `/register` | `register` | Registration form |
| POST | `/register` | — | Process registration |
| GET | `/admin` | `admin.dashboard` | Admin dashboard |
| GET/POST | `/admin/sessions` | `admin.sessions.*` | Sessions CRUD |
| GET/POST | `/admin/speakers` | `admin.speakers.*` | Speakers CRUD |
| GET | `/admin/qa` | `admin.qa` | Q&A responses |
| GET | `/admin/users` | `admin.users` | User registrations |

---

© 2026 African Development Bank Group. Built with Laravel 11 · MySQL · AWS.
