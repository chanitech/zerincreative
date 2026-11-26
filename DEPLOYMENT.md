# Deploying to cPanel with Git™ Version Control

This guide puts the Zarin Creative website live on cPanel shared hosting, using
cPanel's **Git™ Version Control** to pull the code straight from GitHub.

**How it works:** cPanel clones the GitHub repository into a folder *outside*
`public_html`. Your domain points at that folder's `public/` subfolder, so only the
public files are reachable from the web. After each update, `deploy.sh` installs
dependencies, updates the database and refreshes caches. The CSS, JavaScript and
fonts are already built and committed (`public/build`), so the server doesn't need
Node.js.

Throughout this guide, replace:

- `USERNAME` with your cPanel username (shown in cPanel's right-hand sidebar)
- `yourdomain.com` with your domain

## What your hosting needs

- PHP **8.3 or newer**, plus MySQL
- **Terminal** (or SSH access) in cPanel. If you can't find *Advanced → Terminal*, ask your host to enable shell access.
- **Git™ Version Control** (under *Files*)
- Composer. Most cPanel servers have it; step 8 explains what to do if yours doesn't.

---

## One-time setup

### 1. Get the code onto `main` on GitHub

1. Open the pull request [chanitech/zerincreative#1](https://github.com/chanitech/zerincreative/pull/1), click **Ready for review**, then **Merge pull request**.
2. In the repository, go to **Settings → General → Default branch** and switch it to `main`.

### 2. Set the PHP version

In cPanel, open **MultiPHP Manager** (on CloudLinux servers it's called **Select PHP Version**).
Select your domain and choose **PHP 8.3** or newer.

If your host shows a list of PHP extensions, make sure these are ticked:
`pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `dom`, `ctype`, `fileinfo`, `curl`.
They are usually on by default.

### 3. Create the database

Open **MySQL® Database Wizard**:

1. Database name: `zarin`. cPanel saves it as `USERNAME_zarin`.
2. Username: `zarin` (saved as `USERNAME_zarin`), with a strong password. Write the password down.
3. Tick **ALL PRIVILEGES** and finish.

### 4. Create the email account for the contact form

Open **Email Accounts → Create** and create e.g. `hello@yourdomain.com`.
Click **Connect Devices** next to it and note the *outgoing server* (usually `mail.yourdomain.com`, port `465`).

### 5. Give cPanel read access to the private GitHub repository

The repository is private, so the server needs an SSH **deploy key**.

Open **Terminal** in cPanel and run:

```bash
ls ~/.ssh/id_ed25519.pub 2>/dev/null || ssh-keygen -t ed25519 -N "" -f ~/.ssh/id_ed25519 -C "cpanel-zarincreative"
```

```bash
cat ~/.ssh/id_ed25519.pub
```

Copy the line that starts with `ssh-ed25519`. Then on GitHub:

1. In the repository, open **Settings → Deploy keys → Add deploy key**.
2. Title: `cPanel server`. Key: paste the line. Leave **Allow write access** unticked.
3. Click **Add key**.

Back in Terminal, connect once so the server trusts GitHub:

```bash
ssh -T git@github.com
```

Type `yes` when asked. You should see
*"Hi chanitech/zerincreative! You've successfully authenticated…"*.

### 6. Clone the repository

Open **Files → Git™ Version Control → Create**:

| Field | Value |
| --- | --- |
| Clone a Repository | On |
| Clone URL | `git@github.com:chanitech/zerincreative.git` |
| Repository Path | `zarincreative`, which becomes `/home/USERNAME/zarincreative`. **Not** inside `public_html`. |
| Repository Name | `Zarin Creative` |

Click **Create**. When it finishes, click **Manage** and check that **Checked-Out Branch** is `main`.

### 7. Point your domain at the `public` folder

**If the site is on an addon domain or subdomain:** open **Domains**, then create the domain
(or click **Manage** on it), and set **Document Root** to `zarincreative/public`.

**If the site is your main domain** (which always uses `public_html`), replace
`public_html` with a link to the `public` folder. In Terminal:

```bash
mv ~/public_html ~/public_html_old
```

```bash
ln -s ~/zarincreative/public ~/public_html
```

Your old files are kept in `public_html_old`. If your host blocks this, ask their support to
set the document root of your domain to `/home/USERNAME/zarincreative/public`.

### 8. Create the settings file (`.env`)

In Terminal:

```bash
cd ~/zarincreative && cp .env.production.example .env && chmod 600 .env
```

Then open **File Manager**. Click **Settings** (top right), tick **Show Hidden Files**, go to
`zarincreative`, right-click `.env` and choose **Edit**. Replace every `CHANGE_ME`:

- `APP_URL`: `https://yourdomain.com`
- `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`: from step 3
- `MAIL_HOST`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_FROM_ADDRESS`: from step 4
- `ZARIN_EMAIL`, `ZARIN_PHONE`, `ZARIN_WHATSAPP`, `ZARIN_LOCATION` and the social links:
  shown on the website. Leave a value empty to hide it.

Leave `APP_KEY` empty; the deploy script fills it in. Save the file.

### 9. Run the first deployment

In Terminal:

```bash
cd ~/zarincreative && bash deploy.sh
```

It ends with **"Deployment finished."** If it stops early:

- **"PHP 8.3 or newer was not found"**: list the installed versions with `ls /opt/cpanel | grep php`
  (or `ls /opt/alt`), then run it with the full path, for example:
  `PHP=/opt/cpanel/ea-php83/root/usr/bin/php bash deploy.sh`
- **"Composer was not found"**: install Composer into your home folder, then run `bash deploy.sh` again:
  ```bash
  cd ~ && curl -sS https://getcomposer.org/installer | php && cd ~/zarincreative
  ```
  (If `php` there is older than 8.3, use the full PHP path from the previous point instead of `php`.)

### 10. Turn on HTTPS

1. Open **SSL/TLS Status** and click **Run AutoSSL**. This can take a few minutes.
2. Open **Domains** and switch **Force HTTPS Redirect** on for your domain.

### 11. Check the website

Open `https://yourdomain.com` and click through every page. Then send a test message from the
**Contact** page and check that it arrives in the inbox from `ZARIN_INBOX_EMAIL` (or `ZARIN_EMAIL`).

No cron job or queue worker is needed.

---

## Updating the website

1. Make the change on your computer and merge it into `main` on GitHub.
   **If you changed styles, scripts or Blade templates**, run `npm run build` first and commit the
   updated `public/build` folder.
2. In cPanel, open **Git™ Version Control → Manage → Pull or Deploy**:
   1. click **Update from Remote** (downloads the latest `main`), then
   2. click **Deploy HEAD Commit**, which runs `deploy.sh` through `.cpanel.yml`.

Or do both from Terminal:

```bash
cd ~/zarincreative && git pull && bash deploy.sh
```

**After editing `.env`**, run `bash deploy.sh` again. Settings are cached, so changes only
take effect after a deploy.

**Services and portfolio content** come from `database/seeders/`. Every deployment re-runs the
seeders. Entries are matched by their slug and updated; removing an entry from a seeder doesn't
delete it from the database, so set `'is_published' => false` to hide a project instead.

**Contact-form enquiries** are stored in the `inquiries` table. You can browse it in **phpMyAdmin**.

---

## Troubleshooting

| Problem | Fix |
| --- | --- |
| "500 Server Error" or a blank page | Read the end of `~/zarincreative/storage/logs/laravel.log` (File Manager or `tail -50 storage/logs/laravel.log`). |
| "Your Composer dependencies require a PHP version >= 8.3" | The website uses an older PHP than the Terminal does. Fix it in **MultiPHP Manager** (step 2). |
| Page has no styling | Check that `~/zarincreative/public/build/manifest.json` exists and that the domain points at `zarincreative/public` (step 7). |
| "419 Page Expired" when sending the contact form | HTTPS isn't active yet (step 10). Until it is, set `SESSION_SECURE_COOKIE=false` in `.env` and run `bash deploy.sh`. |
| Clone fails with "Permission denied (publickey)" or "Host key verification failed" | Repeat step 5 and make sure `ssh -T git@github.com` greets you. |
| GitHub says "Key is already in use" | That key is already used elsewhere on GitHub. Create a dedicated one with `ssh-keygen -t ed25519 -N "" -f ~/.ssh/zarin_deploy`, add `~/.ssh/zarin_deploy.pub` as the deploy key, and create `~/.ssh/config` containing `Host github.com` / `IdentityFile ~/.ssh/zarin_deploy` / `IdentitiesOnly yes` on three lines. |
| **Deploy HEAD Commit** is disabled or says the working tree isn't clean | Run `cd ~/zarincreative && git status`. If cPanel's PHP settings added lines to `public/.htaccess`, run `git update-index --skip-worktree public/.htaccess` and try again. |
| Contact messages don't arrive by email | Check the `MAIL_*` values (step 4). Errors are logged in `storage/logs/laravel.log`. The messages are still saved in the `inquiries` table. |

## Using a VPS instead of cPanel

The same steps work on any Linux server with PHP 8.3+, MySQL and Composer:

1. Clone the repository.
2. `cp .env.production.example .env` and fill it in.
3. `bash deploy.sh`.
4. Point the web server's document root (Nginx `root` / Apache `DocumentRoot`) at the `public/` folder.
