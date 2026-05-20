# Mineral Exploration Seminar — PHP site

This project runs as a **PHP-only** landing page (no Node.js, no Astro build required).

## Requirements

- PHP 8.1 or newer
- Images in `public/images/` (see below)

## Quick start (local)

### Step 1 — Copy environment file

```powershell
cd "d:\mineralexporationintheedgeofai\Mining-Seminar-feat-seminar-landing-page (1)\Mining-Seminar-feat-seminar-landing-page"
copy .env.example .env
```

Edit `.env` with your Google Form URL and `entry.*` field IDs (see [GOOGLE_FORM_SETUP.md](./GOOGLE_FORM_SETUP.md)).

### Step 2 — Add images

Place these files in `public/images/`:

- `hero_bg.png`
- `image1.png`, `image2.png`, `image3.png`, `image4.png`
- `Indian_Institute_of_Technology_Bombay_Logo.svg.png`

If you still have the old Astro `dist/images/` folder, copy from there.

### Step 3 — Start PHP built-in server

```powershell
php -S localhost:8080 -t public
```

Open **http://localhost:8080** in your browser.

## Registration form fields

The form collects:

| Field | Sent to Google Form |
|-------|---------------------|
| Full name | `GOOGLE_FORM_ENTRY_NAME` |
| Email | `GOOGLE_FORM_ENTRY_EMAIL` |
| Country code | `GOOGLE_FORM_ENTRY_COUNTRY_CODE` |
| Phone number | `GOOGLE_FORM_ENTRY_PHONE` (submitted as code + number) |
| Expertise | `GOOGLE_FORM_ENTRY_EXPERTISE` |
| Designation | `GOOGLE_FORM_ENTRY_DESIGNATION` |

Submissions POST directly to Google Forms via a hidden iframe (no PHP backend storage).

## Project layout

```
public/              ← web root (point your server here)
  index.php
  assets/css/app.css
  images/
config/
  env.php            ← loads .env
  paths.php
includes/
  seminar-data.php   ← page content
  google-form.php    ← form wiring from .env
  partials/          ← HTML sections
  views/home.php
.env                 ← your secrets (not committed)
```

## Deploy (Apache / cPanel)

1. Upload the whole project.
2. Set the document root to the `public/` folder.
3. Ensure `.htaccess` in `public/` is enabled (`mod_rewrite`).
4. Create `.env` on the server with your Google Form IDs.

## Deploy (nginx)

```nginx
root /var/www/seminar/public;
index index.php;
location / {
    try_files $uri $uri/ /index.php?$query_string;
}
location ~ \.php$ {
    fastcgi_pass unix:/run/php/php8.2-fpm.sock;
    fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
    include fastcgi_params;
}
```

## Note about Astro / Node

The `src/` Astro files are legacy. **Use only the PHP site** under `public/` for running and deployment. You do not need `npm install` or `npm run build`.
