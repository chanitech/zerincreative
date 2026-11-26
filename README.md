# Zarin Creative website

The website for **Zarin Creative**: *Strategy. Design. Content. Digital.*
Built with Laravel 13, Blade, Tailwind CSS 4 and Vite, and designed after the
Zarin Creative *Selected Work* deck: navy and electric blue, the green, yellow and red
brand squares, serif headlines with a blue full stop, and the numbered portfolio layout.

## Pages

| URL | What it shows |
| --- | --- |
| `/` | Hero, brand statement, About + the four service pillars, the two *Our Work* portfolio sections, call to action |
| `/work` | All projects, filterable by category (`/work?category=brand-identity`) |
| `/work/{slug}` | Project case study: gallery with lightbox, story, deliverables, previous/next and related projects |
| `/services` | Strategy, Design, Content and Digital in detail, each with a "discuss a project" link |
| `/about` | Who we are, what we do, how we work, the CHANI Technologies partnership |
| `/contact` | Enquiry form (validated, rate-limited, spam honeypot) saved to the database and emailed to the team |
| `/sitemap.xml`, `/robots.txt` | Generated automatically for search engines |

## Getting started

Requirements: PHP 8.3+, Composer, Node.js 20+.

```bash
composer run setup   # installs dependencies, creates .env + SQLite DB, migrates, seeds, builds assets
php artisan serve    # http://localhost:8000
```

During development run `npm run dev` alongside `php artisan serve` for hot reloading.

Run the tests with:

```bash
php artisan test
```

## Configuration

Company details live in `config/zarin.php` and are set from `.env`. Empty values are hidden
on the site, so the email, phone, WhatsApp and social links only appear once you fill them in:

```dotenv
ZARIN_EMAIL=hello@your-domain.com
ZARIN_PHONE="+255 ..."
ZARIN_WHATSAPP=255...          # digits only, used for the wa.me link
ZARIN_LOCATION="Dar es Salaam, Tanzania"
ZARIN_INBOX_EMAIL=             # where enquiries are emailed (defaults to ZARIN_EMAIL)
ZARIN_PARTNER_URL=             # link for "In collaboration with CHANI Technologies"
ZARIN_INSTAGRAM= / ZARIN_LINKEDIN= / ZARIN_FACEBOOK= / ZARIN_X=
```

To actually deliver enquiry emails, configure a mailer (`MAIL_MAILER`, `MAIL_HOST`, …). With the
default `MAIL_MAILER=log` they are written to `storage/logs/laravel.log`. Every enquiry is always
stored in the `inquiries` table, even if sending the email fails.

## Managing content

Services and portfolio projects are stored in the database and seeded from:

- `database/seeders/ServiceSeeder.php`: the four pillars (name, tagline, summary, offerings, icon colour)
- `database/seeders/PortfolioSeeder.php`: the portfolio categories and projects

To add or edit a project, put its images in `public/images/work/{project}/`, add or update the
entry in `PortfolioSeeder.php` and run:

```bash
php artisan db:seed --force
```

Seeders use `updateOrCreate` by slug, so they are safe to re-run. Set `is_published` to `false`
to hide a project, and `is_featured` to control what appears on the home page.

### Images

The portfolio images in `public/images` were cropped from the deck slides, so they are fairly
small. For the sharpest result, replace them with the original high-resolution exports using
the same file names. Gallery rows adapt automatically to each image's aspect ratio.

The logo is an SVG recreation in `resources/views/components/logo-mark.blade.php` (mark) and
`logo.blade.php` (mark + wordmark). If you have the official vector logo, paste its paths into
`logo-mark.blade.php`, and regenerate `public/favicon.svg`, `favicon.ico` and `apple-touch-icon.png`.

## Project structure

```
app/Http/Controllers/     Page, Service, Work, Contact and Sitemap controllers
app/Models/               Service, WorkCategory, Project, Inquiry
app/Mail/NewInquiry.php   Notification email for new enquiries
config/zarin.php          Company details, contact form topics
resources/css/app.css     Tailwind theme: brand colours, fonts, components
resources/js/app.js       Header, mobile menu, scroll reveal, gallery lightbox
resources/views/
  components/layouts/     Main layout (SEO + Open Graph tags)
  components/site/        Header, footer, page hero, statement, CTA, decorations
  components/work/        Portfolio showcase rows, category sections, project cards
  pages/ services/ work/  Page templates
vite.config.js            Brand fonts (DM Sans, Montserrat, Source Serif 4, Cormorant Garamond),
                          downloaded at build time and self-hosted
```

## Deployment

Step-by-step instructions for cPanel hosting (no Terminal needed) are in
**[DEPLOYMENT.md](DEPLOYMENT.md)**.

- After every push to `main` that passes the tests, GitHub Actions publishes a ready-to-run copy to
  the **`production`** branch, including `vendor/` and `public/build`. Servers deploy that branch, so
  they need neither Composer nor Node.js. The logic is in `.github/scripts/publish-production.sh`.
- On the server, `deploy.sh` runs migrations, re-seeds content and refreshes caches. On the first run
  it creates `.env` from `.env.production.example`. cPanel runs it via `.cpanel.yml`
  (**Deploy HEAD Commit**); with a terminal, run `bash deploy.sh`. It's safe to re-run and logs to
  `storage/logs/deploy.log`.
