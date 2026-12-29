# Bro Code website

Open **http://localhost/brocode/** in the local XAMPP environment.

This is the Bro Code business website for custom website and POS development services. It includes a responsive claymorphism design, the supplied logo, locally hosted Manrope fonts, website/POS service pages, original concept previews, about/process content, FAQs, a project enquiry form, and privacy information. The POS preview is an in-browser demonstration, not a production POS application.

## Pages

- `index.php`: homepage
- `websites.php`: website, e-commerce, and web application services
- `pos.php`: POS services and interactive sample checkout
- `work.php`: clearly labelled design concepts
- `about.php`: approach and process
- `contact.php`: enquiry form, phone, and WhatsApp
- `privacy.php`: site-specific privacy information

## Local requirements

PHP 7.3+ with PDO SQLite and Apache. No build process or external JavaScript dependencies. All runtime visual assets are local. JavaScript enables the mobile navigation and sample POS. The enquiry form works without JavaScript.

## Enquiries

Submissions are stored outside the web root at `C:\xamppsnew\brocode-website-private\enquiries.sqlite` by default. The path is configurable in `config.php`. Ensure only authorised server operators can read this directory, and include it in private backups. Do not place it inside the public document root.

The form uses server-side validation, prepared statements, a session CSRF token, a honeypot, atomic per-IP-hash rate limiting, and a redirect after success. It does **not** send automatic email. Visitors see a saved-enquiry reference and can continue on WhatsApp. The public site has no enquiry-list or admin endpoint.

Read enquiries locally:

```powershell
& C:\xamppsnew\php\php.exe tools/enquiries.php
```

Export CSV to a private location:

```powershell
& C:\xamppsnew\php\php.exe tools/enquiries.php --csv | Set-Content -Encoding UTF8 C:\xamppsnew\brocode-website-private\enquiries-export.csv
```

Delete a specific enquiry when appropriate (replace `123` with its numeric ID):

```powershell
& C:\xamppsnew\php\php.exe tools/enquiries.php --delete 123
```

CSV values that could be interpreted as spreadsheet formulas are prefixed with an apostrophe.

## Branding and content

The original logo is kept unchanged in `assets/logo.png`; CSS frames its transparent padding. Contact number: **075 025 7785**, WhatsApp: **+94 75 025 7785**. `config.php` holds contact settings and the optional public website URL. No physical office, client testimonials, completed client projects, fixed prices, or delivery timelines have been invented. All concept data is labelled as sample content.

## Before publishing

1. Set the final HTTPS `site_url` in `config.php` to enable canonical and social-image URLs.
2. Configure `enquiry_dir` outside the hosting web root with appropriate permissions and backups.
3. Confirm the enquiry monitoring process. Add authenticated email delivery if notifications are desired; an email address alone does not enable sending.
4. Review the business copy and privacy text, and test the contact workflow on the hosting server.
5. Confirm Apache allows the supplied `.htaccess` rules (or translate those access rules for another server), and enforce HTTPS on the host.

This build is local only. No hosting upload or production deployment has been performed.

## Validation

PHP syntax check:

```powershell
Get-ChildItem -Recurse -Filter *.php | ForEach-Object { & C:\xamppsnew\php\php.exe -l $_.FullName }
```

Browser verification script: `tools/check_site.py` (Python + Playwright and installed Microsoft Edge). It checks page rendering and overflow, navigation, POS calculations and reset, validation, and HTTP access restrictions. Its screenshots are written below `tools/screenshots/`, which Apache denies publicly.

`tools/check_submission.py` verifies a real local enquiry submission without JavaScript, persisted data and reference, redirect/reload behaviour, and repeated-submission protection. It deletes its exact synthetic enquiry afterwards. It uses the default local storage path and should only be run against this local build; allow one minute after a recent submission because the actual rate limit is exercised.

Verified on 7 September 2026: all seven pages at 1440px, 390px, and 320px with no horizontal overflow; mobile menu and Escape; product filters/search, cart quantities/totals, sample receipt and reset; form validation and CSRF rejection; successful enquiry persistence and rate limiting; restricted public access to internal files; no browser JavaScript errors. Desktop and mobile homepage screenshots were visually reviewed.

## Day and night appearance

The header toggle switches every page between day and night modes. The initial appearance follows the device setting; an explicit choice is saved locally under `brocode-website-theme` and shared across tabs. `assets/theme.js` applies it before styles load to avoid a bright flash. `assets/theme.css` contains the theme colours and clay shadows. The original logo and illustrative concept canvases retain their original colours. Verified across all seven pages at desktop, tablet, and phone widths.

## Owner administration

Open `http://localhost/brocode/admin/` (or `http://localhost/POS/owner.php`) and sign in with the existing POS platform-owner account. The site footer includes an **Owner admin** link. This routes to the real POS application and its database, not the website sample checkout.

From the dashboard you can create businesses with a main branch and your owner membership; edit business/contact/website details; enable storefronts; activate or suspend businesses; configure plans, branch/member limits, and access expiry; and open any active workspace under your own owner identity. Workspace permissions cover all branches. Owner actions are audited. Type and currency are fixed after creation to protect transaction history. Suspension preserves records; no business deletion is provided.

Set member/branch limits to `0` and leave the expiry blank for unrestricted ongoing access. An expired business can be renewed from this dashboard without entering its workspace. No login credentials were changed. The dashboard requires `platform_admin=1` on an active POS account; normal customer and staff accounts cannot use it.

Validation: 18 isolated owner-service checks and all 78 existing POS integration checks passed. The browser check is `tools/check_owner.py`; it creates an isolated test database and temporary local server so your actual businesses are unchanged. For hosting, deploy the POS application alongside the website and update the admin redirect if the POS URL differs from `/POS/`.
