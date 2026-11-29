# Block L — go live (GitHub + Render + Vercel)

## Done for you

- Code pushed: **https://github.com/Dmmkuliku/block-l-residents-portal**
- **Vercel** project linked to that repo: `block-l-residents-portal` (auto-deploy on push)
- **Render** blueprint: `render.yaml` (Docker + PostgreSQL)

**Recommended live URL:** **Render** (full Laravel, database, uploads).  
Vercel is optional; Laravel on Vercel still needs a cloud database in the Vercel dashboard.

---

## 1. Render (primary — do this first, ~5 min)

1. Open: [Create Blueprint from GitHub](https://dashboard.render.com/blueprint/new?repo=https://github.com/Dmmkuliku/block-l-residents-portal)
2. Sign in with **GitHub** (same account: `Dmmkuliku`).
3. Review services: **block-l-portal** (web) + **block-l-db** (Postgres).
4. Click **Apply Blueprint** and wait until the deploy is **Live**.
5. In the web service → **Environment** → set **APP_URL** to your Render URL (e.g. `https://block-l-portal.onrender.com`).
6. **Redeploy** once after setting `APP_URL`.

On first boot the container runs migrations, seeds rooms, and ensures the admin user.

**Admin login**

| | |
|--|--|
| Email | `admin@blockl.local` |
| Phone | `0700000000` |
| Password | `BlockL@Admin2026!` |

---

## 2. Vercel (connected to GitHub)

1. Open [Vercel project](https://vercel.com/dmmkuliku/block-l-residents-portal/settings/environment-variables).
2. Add **Production** variables:

| Variable | Value |
|----------|--------|
| `APP_KEY` | Run locally: `php artisan key:generate --show` |
| `APP_ENV` | `production` |
| `APP_DEBUG` | `false` |
| `APP_URL` | Your Vercel URL |
| `SESSION_DRIVER` | `database` |
| `CACHE_STORE` | `database` |
| `DB_CONNECTION` | `pgsql` or `mysql` |
| `DB_URL` | External DB URL (e.g. Render Postgres **External** URL) |

3. **Deployments** → redeploy latest, or push to `main` on GitHub.

> Profile photos and receipts need persistent storage on Vercel; use Render for production traffic.

---

## 3. Local

```bash
php artisan serve
```

---

Built for Block L · 10 rooms, one community.