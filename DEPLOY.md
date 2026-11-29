# Block L — deploy under **your** accounts

**GitHub:** `hermanedward009-rgb` · **Email:** `hermanedward009@gmail.com` · **Repo:** `Block_L`

## Fresh hosting (November 2026)

| Step | Status |
|------|--------|
| Code on GitHub | [`Dmmkuliku/Block_L`](https://github.com/Dmmkuliku/Block_L) (transfer to **`hermanedward009-rgb/Block_L`** pending) |
| Render blueprint | **`Block_L`** — web service **`block-l-portal-4u87`** |
| Live URL (when deploy finishes) | **https://block-l-portal-4u87.onrender.com** |

After the first deploy succeeds, set **`APP_URL`** on Render to that exact URL (Environment → edit `APP_URL`, or re-sync blueprint with the correct value), then redeploy once.

Render uses existing Postgres **`block-l-db`** (free tier: one DB per workspace).

Your intended accounts use **hermanedward009@gmail.com** on GitHub, Render, and Vercel.

## Important: CLI on this PC was a different login

When the project was pushed from this machine, the tools were signed in as:

| Service | Who the CLI used | Your intended identity |
|--------|-------------------|-------------------------|
| GitHub | `Dmmkuliku` | Your GitHub linked to **hermanedward009@gmail.com** |
| Vercel | `raymondtungaraza20-1852` | Your Vercel linked to **hermanedward009@gmail.com** |

So the repo and Vercel project may be on the **wrong** GitHub/Vercel user until you sign in with **your** accounts below.

---

## Fix (one time)

### 1. GitHub — your account

```powershell
cd "C:\Users\USER\OneDrive\Desktop\block L"
gh auth logout
gh auth login
# Choose GitHub.com, HTTPS, login in browser with hermanedward009@gmail.com
```

Create the repo under **your** username (replace `YOUR_GITHUB_USER`):

```powershell
gh repo create Block_L --public --source=. --remote=origin --push
```

If `origin` already points to `Dmmkuliku/...`, update it:

```powershell
git remote set-url origin https://github.com/hermanedward009-rgb/Block_L.git
git push -u origin main
```

(Optional) Delete or archive `Dmmkuliku/block-l-residents-portal` if that account is not yours.

### 2. Render — your account

1. Sign in at [render.com](https://render.com) with **GitHub** (the account for **hermanedward009@gmail.com**).
2. Open: `https://dashboard.render.com/blueprint/new?repo=https://github.com/hermanedward009-rgb/Block_L`
3. **Apply Blueprint** (`render.yaml` → web + Postgres).
4. Set **APP_URL** to your Render URL, then redeploy.

### 3. Vercel — your account

```powershell
vercel logout
vercel login
# Use hermanedward009@gmail.com in the browser
```

In the dashboard: **Add New Project** → import **`block-l-residents-portal`** from **your** GitHub (not Dmmkuliku unless that is you).

Production env (minimum): `APP_KEY`, `APP_ENV=production`, `APP_DEBUG=false`, `SESSION_DRIVER=database`, `CACHE_STORE=database`, and a **`DB_URL`** (e.g. Render Postgres external URL).

Prefer **Render** as the main live URL (Laravel + uploads). Vercel is optional.

---

## After deploy — admin

| | |
|--|--|
| Email | `admin@blockl.local` |
| Phone | `0700000000` |
| Password | `BlockL@Admin2026!` |

Change the admin password after first login.