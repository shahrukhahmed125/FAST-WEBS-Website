# FAST WEBS website (Laravel + Filament)

The FAST WEBS website with a content management system. The public site is Laravel 12 with Blade templates; the admin is a Filament 4 panel; the database is MySQL.

## Admin

- Address: `/admin` (locally http://127.0.0.1:8000/admin)
- Email: `admin@mail.com`
- Password: `123456789`
- Username: `admin`

**Change this password before the site goes live** (top right menu > Profile). It is short and listed here.

### What you can edit

| Admin section | What it controls |
|---|---|
| Leads > Inquiries | Every request from the popup, the contact form and the website questionnaire. Set a status (New, Contacted, Call booked, Won, Closed), keep private notes, reply by email or WhatsApp. A questionnaire shows its answers by section, and **Download for Claude** saves them as one Markdown file (with research and build instructions at the top) to give Claude for the build. |
| Website content > Home Page Content … 404 Page Content | One screen per page (Home, Services, Pricing, Compare, How It Works, About, Brief, Contact, Privacy, Terms, Thank You, 404), laid out like the Central Scotland Bathrooms admin: Hero Section, then every section on that page (label, title, accent words, lead, and on the homepage the offer features, process steps and founder), Privacy and Terms full text, then Search Engine Optimization (SEO) & Social Sharing. Save with the Save Content button or Ctrl+S. |
| Website content > Services | The five services: name, price, "from" prefix, card text and highlights, Services page section heading and intro, Pricing page summary, button label. Drag to reorder; switch off to hide. |
| Website content > FAQs | The questions on Home, Services, Pricing, Compare, How it works and Contact. They also feed the FAQ data Google reads. |
| Settings > Site settings | Company name, logo, phone and WhatsApp number, WhatsApp opening message, public email, the inbox that receives inquiries, default share image, social links. |

The interactive pieces (the 48-hour dial, the lens, the price chart, the concept mock-ups and the membership card) are designed elements in the Blade templates in `resources/views/pages/`.

## How forms work

All three forms post to `/inquiry`. Each submission is saved in the `inquiries` table (so a lead is never lost) and emailed to the "Send new inquiries to" address in Site settings, with the visitor as the reply-to address. Spam protection: a hidden trap field, a check for forms sent too fast, CSRF tokens and a limit of 6 sends per 10 minutes. The floating WhatsApp button (bottom left) is the only WhatsApp link; every other button opens the request form.

### The website questionnaire (`/start`)

One detailed questionnaire for clients from any industry: 11 steps, 70 questions, 16 of them required (About you, Your business, Products and services, Your customers, Competitors and market, Goals, Pages and features, Brand and design, Content, Domain and search, Launch details), then a review screen with Edit links. Answers save in the visitor's browser as they type, so they can stop and come back. On sending, the answers are stored twice: as readable text (`details`, also in the email) and as structured sections (`answers`, used by the admin view and the download).

The questions live in one file, `resources/questionnaire/questionnaire.cjs`. To add, remove or reword a question, edit that file and run:

```
node resources/questionnaire/build.cjs
```

It regenerates `resources/views/partials/questionnaire/indicator.blade.php` and `steps.blade.php`; don't edit those two by hand. Field names must not be form properties such as `action`, `style` or `role` (the build stops with an error if one is).

## Run it on this PC (XAMPP)

1. Start MySQL from the XAMPP control panel.
2. In this folder:

```bash
C:\xampp\php\php.exe artisan serve
```

3. Open http://127.0.0.1:8000 (site) and http://127.0.0.1:8000/admin (admin).

First-time setup on a new machine: copy `.env.example` to `.env`, create a MySQL database called `fast_webs`, then run `composer install`, `php artisan key:generate`, `php artisan migrate --seed` and `php artisan storage:link`. The seeder fills the CMS with the current website content and creates the admin account; running it again only adds what is missing and never overwrites anything edited in the admin.

PHP needs the `intl`, `zip`, `gd`, `pdo_mysql`, `mbstring` and `fileinfo` extensions (Filament requires `intl`).

## Deploy to cPanel

1. Create a MySQL database and user in cPanel > MySQL Databases.
2. Upload this whole folder (without `node_modules`) above `public_html`, for example to `~/fast-webs-laravel`.
3. Point the domain's document root at `fast-webs-laravel/public` (cPanel > Domains), or copy the contents of `public/` into `public_html` and change the two paths in `public_html/index.php` to point at the app folder.
4. Edit `.env` on the server:
   - `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://fastwebs.us`
   - the `DB_` values from step 1
   - mail: `MAIL_MAILER=smtp` with your cPanel mailbox (`MAIL_HOST=mail.fastwebs.us`, `MAIL_PORT=465`, `MAIL_SCHEME=smtps`, `MAIL_USERNAME=website@fastwebs.us`, `MAIL_PASSWORD=...`, `MAIL_FROM_ADDRESS=website@fastwebs.us`)
5. In cPanel > Terminal (or SSH), in the app folder:

```bash
php artisan migrate --seed --force
php artisan storage:link
php artisan optimize
php artisan filament:optimize
```

6. Send yourself a test request from the live site and check that it arrives by email and under Inquiries.

Locally, `MAIL_MAILER=log` writes the emails to `storage/logs/laravel.log` instead of sending them.

## Where things are

- `routes/web.php`: page routes, `/inquiry`, `/sitemap.xml`, and 301 redirects from the old `.html` addresses
- `app/Http/Controllers/PageController.php`, `InquiryController.php`
- `app/Models/`: `SiteSetting`, `Page` (hero, SEO and a `content` field with every section of the page), `Service`, `Faq`, `Inquiry`
- `app/Filament/Pages/ManagePageContent.php`: the shared layout of the page content screens; each `Manage…Content.php` lists its page sections
- `app/Filament/`: the admin pages, resources and dashboard widgets
- `resources/views/layouts/app.blade.php`: the page shell (meta tags, structured data, scripts)
- `resources/views/partials/`: header, footer (with the request popup), icon sprite, FAQ list
- `resources/views/pages/`: one Blade view per page; `errors/404.blade.php`
- `public/assets/`: the site's CSS, JavaScript and images
- `database/seeders/data/`: the starting content (pages, FAQs, services, homepage) taken from the static site
