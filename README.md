# ZARIN Creative website

The website for **ZARIN Creative**, an integrated creative, marketing and digital agency in Zanzibar, Tanzania.
Built with Laravel 13, Blade, plain CSS and Vite, following the design supplied by ZARIN Creative.

## Pages

| URL | What it shows |
| --- | --- |
| `/` | Hero, the four capabilities, selected projects, why ZARIN, process, ShulePRO, client experiences |
| `/services` | Strategy, Design, Content and Digital; each service links to the enquiry form with that service selected |
| `/work` | All projects. Old links such as `/work/arise-creative` redirect to the project on this page |
| `/products` | ShulePRO: five functions and ten modules |
| `/about` | Story, philosophy, founder's message, mission and vision, values, people |
| `/contact` | Enquiry form (validated, rate-limited, spam honeypot), saved to the database and emailed; FAQs |
| `/privacy` | Privacy notice |
| `/sitemap.xml`, `/robots.txt` | Generated for search engines |

Visitors can switch between light and dark mode; their choice is remembered.

## Getting started

Requirements: PHP 8.3+, Composer, Node.js 20+.

```bash
composer run setup   # installs dependencies, creates .env + SQLite DB, migrates, seeds, builds assets
php artisan serve    # http://localhost:8000
```

During development run `npm run dev` alongside `php artisan serve`. Run the tests with `php artisan test`.

## Editing content

| What | Where |
| --- | --- |
| Email, WhatsApp, Instagram, location, budget ranges | `config/zarin.php` |
| Services (also fill the enquiry form's service list) | `database/seeders/ServiceSeeder.php` |
| Projects on *Our Work* | `database/seeders/PortfolioSeeder.php` |
| All other text | `resources/views/pages/` |

After changing a seeder run `php artisan db:seed --force` (deployments do this for you). Entries are matched by
slug, so re-running is safe. Set `'is_published' => false` to hide a project.

To deliver enquiry emails, set the `MAIL_*` values in `.env`. With the default `MAIL_MAILER=log` they are only
written to `storage/logs/laravel.log`. Every enquiry is also stored in the `inquiries` table.

## Images

Images are in `public/assets`, with the same folders and names as the supplied design. To replace one, overwrite the
file and keep its name.

**Not supplied yet.** The site shows a branded placeholder until these files are added under `public/assets/images/`:

- `team/founder-portrait.webp`
- `projects/dr-nassor-hamad.jpg`, `projects/misukosuko.jpg`, `projects/kaya-wellness-foundation.jpg`

**Stand-ins to replace with the originals:**

- `sections/home-hero.webp`, `about-values/*.jpg`: free stock photos from Pexels
- `projects/zanzibar-rovers.jpg`, `arise-creative.jpg`, `yam-enterprises.jpg`, `hisense-azikiwe.jpg`, `hisense-content-series.jpg`,
  `hisense-tanzania.jpg`: enlarged from presentation slides
- `projects/hisense-fifa-world-cup.jpg`: enlarged from the supplied 320 x 169 image
- `sections/cta-whats-next.webp`, `sections/why-zarin-background.webp`: from presentation slides

**Photo sources.** `capabilities/*.jpg` are the full-size originals of the photos ZARIN Creative supplied as small
crops, from Unsplash (`images.unsplash.com/photo-…`): strategy `1552664730-d307ca884978`, design
`1545235617-9465d2a55698`, content `1492619375914-88005aa9e8fb`, digital `1519389950473-47ba0277781c`.
`sections/services-hero.webp`, `sections/zanzibar-doorway.webp` and `team/about-team.webp` are the Pexels photos named
in the supplied design (Edmond Dantès, photo 37087439, and Tima Miroshnichenko).

## Styles

- `resources/css/styles.css`: the supplied stylesheet, reduced to the rules the site uses
- `resources/css/website-overrides.css`: brand fonts, light and dark themes, and the sections `styles.css` does not
  cover. It stands in for the design's own `website-overrides.css`, which was not supplied.

Fonts (Space Grotesk and DM Sans) are downloaded at build time and self-hosted.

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
