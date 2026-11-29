# Residents — deploy under **your** accounts

**GitHub:** `hermanedward009-rgb` · **Email:** `hermanedward009@gmail.com` · **Repo:** `Residents`

## Fresh hosting (November 2026)

| Step | Status |
|------|--------|
| Code on GitHub | [`hermanedward009-rgb/Residents`](https://github.com/hermanedward009-rgb/Residents) |
| Render blueprint | Connect repo **`Residents`** (see below) |
| Live URL | Set **`APP_URL`** on Render to your service hostname after first deploy |

Render can use existing Postgres **`block-l-db`** (free tier: one DB per workspace) or attach a new DB in the blueprint.

Accounts: **hermanedward009@gmail.com** on GitHub, Render, and Vercel.

## GitHub CLI must be **hermanedward009-rgb**

```powershell
cd "C:\Users\USER\OneDrive\Desktop\block L"
gh auth logout
gh auth login
# GitHub.com · HTTPS · browser · hermanedward009@gmail.com → account hermanedward009-rgb
.\scripts\deploy-herman.ps1
```

`origin` is `https://github.com/hermanedward009-rgb/Residents.git`.

### Render — `hermanedward009-rgb/Residents`

1. Push code with `.\scripts\deploy-herman.ps1` (requires `gh` as **hermanedward009-rgb**).
2. New blueprint: `https://dashboard.render.com/blueprint/new?repo=https://github.com/hermanedward009-rgb/Residents`
3. Set **`APP_URL`** to your Render web service URL, then redeploy once.

### Vercel — your account

```powershell
vercel logout
vercel login
# Use hermanedward009@gmail.com in the browser
```

**Add New Project** → import **`Residents`** from **`hermanedward009-rgb`**.

Production env (minimum): `APP_KEY`, `APP_ENV=production`, `APP_DEBUG=false`, `SESSION_DRIVER=database`, `CACHE_STORE=database`, and **`DATABASE_URL`** (e.g. Render Postgres).

Prefer **Render** as the main live URL (Laravel + uploads). Vercel is optional.

---

## After deploy — admin

| | |
|--|--|
| Email | `admin@blockl.local` |
| Phone | `0700000000` |
| Password | `BlockL@Admin2026!` |

Change the admin password after first login.