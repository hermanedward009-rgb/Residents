# BLOCK L RESIDENTS PORTAL

Laravel full-stack portal for Block L (10 rooms): resident approvals, electricity contributions, cleaning schedules, advice, announcements, and notifications.

## Requirements

- PHP 8.3+ (extensions: openssl, pdo_mysql or pdo_sqlite, mbstring, fileinfo, gd, zip)
- Composer
- MySQL (production) or SQLite (local default)

## Quick start (SQLite)

```bash
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Open `http://127.0.0.1:8000`

### Default administrator

- **Email:** `admin@blockl.local`
- **Password:** `BlockL@Admin2026!`

Change this password immediately after first login.

## MySQL

In `.env`:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=block_l
DB_USERNAME=...
DB_PASSWORD=...
```

Then run `php artisan migrate --seed`.

## Browser push notifications

Generate VAPID keys (example using `minishlink/web-push` CLI or an online VAPID generator) and add to `.env`:

```
VAPID_PUBLIC_KEY=...
VAPID_PRIVATE_KEY=...
VAPID_SUBJECT=mailto:admin@blockl.local
```

Residents click **Push** in the header and allow browser permission. In-app notifications work without push.

## Features

- Registration with admin approval — **up to 2 members per room**, identified by **name** (not room number)
- Cleaning for **rooms**, **small toilet**, and **large toilet**
- Dashboard statistics from the database
- Electricity submit / verify workflow with contribution period and outstanding detection
- Cleaning timetable and completion tracking
- Advice & suggestions with comments and likes
- Admin reports (PDF / Excel)
- Activity log and database notifications

## News & notifications on your login device

After you sign in, the portal can show:

- **Pop-up cards** on screen while you use the site (news, announcements, payments, cleaning, etc.)
- **Browser push** when the tab is closed (click **Alerts** or accept **Enable alerts** on first login)

Set VAPID keys in `.env` (required for push when the browser is in the background). HTTPS is required in production.

## Production

- Set `APP_ENV=production`, `APP_DEBUG=false`
- Configure a real `APP_URL`
- Use HTTPS for service worker and push
- Use `SESSION_DRIVER=database` or `cookie` on serverless hosts (not file sessions)
- Schedule queue worker if you later enable queued notifications

## Deploy to GitHub + Vercel

This repo includes `vercel.json` and `api/index.php` for [Vercel PHP](https://github.com/vercel-community/php). Laravel needs a **hosted database** on Vercel (SQLite will not persist). Use MySQL (PlanetScale, Railway, etc.) or another managed SQL service.

### 1. Push to GitHub (`hermanedward009@gmail.com`)

```bash
git init -b main
git add -A
git commit -m "Block L Residents Portal"
gh auth login
gh repo create block-l-residents-portal --public --source=. --remote=origin --push
```

### 2. Import on Vercel

1. Sign in at [vercel.com](https://vercel.com) with the same GitHub account.
2. **Add New Project** → import `block-l-residents-portal`.
3. Set environment variables (at minimum):

| Variable | Example |
|----------|---------|
| `APP_KEY` | from `php artisan key:generate --show` |
| `APP_ENV` | `production` |
| `APP_DEBUG` | `false` |
| `APP_URL` | `https://your-project.vercel.app` |
| `DB_CONNECTION` | `mysql` |
| `DB_HOST` / `DB_*` | your cloud database |
| `SESSION_DRIVER` | `database` |
| `VAPID_PUBLIC_KEY` / `VAPID_PRIVATE_KEY` | push signing keys |

4. Deploy, then run migrations against the cloud DB (locally with production `.env`, or a one-off Vercel command / CI job):

```bash
php artisan migrate --seed --force
php artisan portal:ensure-admin
```

> **Note:** Full Laravel on Vercel is limited (cold starts, no local disk). For heavier production traffic, consider Railway, Render, or Fly.io with the same GitHub repo.

Built for Block L · Ten rooms, one community.