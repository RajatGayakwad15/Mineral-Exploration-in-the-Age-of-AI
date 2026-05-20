# Mineral Exploration in the Age of AI — IIT Bombay

Invite-only workshop landing page with registration linked to Google Forms.

## Run the site (PHP only)

See **[README_PHP.md](./README_PHP.md)** for step-by-step setup:

1. Copy `.env.example` → `.env` and add Google Form IDs  
2. Put images in `public/images/`  
3. Run: `php -S localhost:8080 -t public`  
4. Open http://localhost:8080  

Google Form wiring: **[GOOGLE_FORM_SETUP.md](./GOOGLE_FORM_SETUP.md)**

## Registration fields

- Full name  
- Email  
- Country code  
- Phone number  
- Expertise  
- Designation  

## Legacy Astro files

The `src/` folder contains an older Astro version. **Use the PHP site in `public/`** — no Node.js or `npm` required.
