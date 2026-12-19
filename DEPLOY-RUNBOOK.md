# Deploy runbook — منصة القبطان

**Live site:** https://alqobtan.infinityfreeapp.com

Only this address is the production site. Everything below refers to it.

## Where it runs

| Item | Value |
| --- | --- |
| Host | InfinityFree (free plan, no card) |
| Control panel | https://dash.infinityfree.com |
| Hosting account | `if0_43733413` — label "Captain Learning Academy" |
| Domain | `alqobtan.infinityfreeapp.com` (free subdomain) |
| Document root | `/home/vol5_3/infinityfree.com/if0_43733413/htdocs` |
| FTP host | `ftpupload.net` (user `if0_43733413`) |
| PHP | 8.4.29 |
| Database | SQLite at `database/database.sqlite` (absolute path in `.env`) |
| TLS | valid certificate for `*.infinityfreeapp.com` (ZeroSSL), so the site is HTTPS |

Credentials live in the Instinct vault:
`InfinityFree hosting - Captain platform` (FTP/hosting) and
`Captain platform - teacher admin` (the teacher's dashboard login: phone `01029674176`).

## Deploying a new build

The host has no SSH, so the bundle ships as two archus a one-shot installer.

1. Build the bundle locally (`scripts/build-deploy.sh`): produces `captain-app.zip`,
2.    `captain-vendor.zip` and a seeded `database/database.sqlite`.
3.2. Rename the archives to `captain-app.bin` and `captain-vendor.bin` before uploading —
     some free hosts reject the `.zip` extension over FTP.
  3. Upload both `.bin` files and `install.php` into `htdocs/` over FTP.
  4. 4. Open `https://alqobtan.infinityfreeapp.com/install.php` once in a browser. It extracts
     5.    both archives, points `.env` at the htdocs path, sets `APP_URL`, and reports which
     6.   directories are writable.
     7.   5. Delete `install.php` and both `.bin` files from the server.
          6. 6. Check the home page, `/videos`, a grade page, `/login`, and the teacher dashboard at `/admin`.
            
             7. ## Notes
            
          7. - Free-plan anti-bot protection answers non-browser clients with a `dns-error.html` redirect,
             -   so `curl` is not a reliable smoke test here; use a real browser.
             -   - Images are served only to requests that carry a `Referer` - The teacher's password is changed from the dashboard account itself; the vault entry above
                 -   always holds the current one.
