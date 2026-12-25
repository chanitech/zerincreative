# Deploying to cPanel with Git™ Version Control (no Terminal needed)

This guide puts the Zarin Creative website live on cPanel shared hosting. Everything is
done in your web browser: GitHub, cPanel's **Git™ Version Control** and **File Manager**.
You don't need Terminal or SSH.

## How it works

- **`main`** holds the source code. Each time something is merged into `main`, GitHub
  runs the tests and publishes a **ready-to-run copy** to the **`production`** branch.
  That copy already includes the PHP packages and the built CSS, JavaScript and fonts,
  so your server needs neither Composer nor Node.js.
- cPanel downloads the `production` branch into a folder outside `public_html`.
- cPanel's **Deploy HEAD Commit** button runs `deploy.sh` (through `.cpanel.yml`). It
  sets up the database, the content, the caches and, for a main domain, links
  `public_html` to the site.

Throughout this guide, replace:

- `USERNAME` with your cPanel username (shown in cPanel's right-hand sidebar)
- `yourdomain.com` with your domain

**Your hosting needs:** PHP **8.3 or newer**, MySQL, and **Git™ Version Control** (under *Files* in cPanel).

---

## One-time setup

### 1. Merge the website into `main` (GitHub)

1. Open [chanitech/zerincreative#1](https://github.com/chanitech/zerincreative/pull/1), click **Ready for review**, then **Merge pull request**.
2. Open the **Actions** tab and wait for the **Tests** run on `main` to finish. Both jobs, *tests* and
   *Publish production build*, should get a green tick. This takes about 3 minutes.
3. The branch menu on the repository's main page now lists **`production`**.

If *Publish production build* fails with a permission error: go to **Settings → Actions → General
→ Workflow permissions**, choose **Read and write permissions**, save, then click **Re-run jobs**
on the failed run.

### 2. Let cPanel read the repository

cPanel can't use a password or token in the clone URL, so choose one of these:

#### Option A: make the repository public (easiest)

On GitHub, go to **Settings → General**, scroll to **Danger Zone**, click **Change visibility** and choose
**Public**. Your passwords are never in Git; they live only in `.env` on the server. Anyone could see the
code and images, but those are already visible on the website.

Your clone URL for step 6 is: `https://github.com/chanitech/zerincreative.git`

#### Option B: keep it private, with a deploy key

This needs **SSH Access** in cPanel (under *Security*). You only use its key manager, not Terminal.

1. **Create a key (cPanel).** Open **SSH Access → Manage SSH Keys → Generate a New Key**.
   - Key Name: leave it as **`id_rsa`**
   - Key Password: leave **empty**, and confirm when cPanel asks whether you want to continue without one
   - Key Type: **RSA**, Key Size: **4096**

   Click **Generate Key**.
2. **Copy the public key (cPanel).** Go back to **Manage SSH Keys**. Under **Public Keys**, click
   **View/Download** next to `id_rsa.pub` and copy the text (it starts with `ssh-rsa`).
3. **Add it to GitHub.** In the repository, go to **Settings → Deploy keys → Add deploy key**.
   - Title: `cPanel server`
   - Key: paste the text
   - Leave **Allow write access** unticked

   Click **Add key**.
4. **Tell the server it can trust GitHub (cPanel File Manager).**
   1. In your browser, open GitHub's page
      [GitHub's SSH key fingerprints](https://docs.github.com/en/authentication/keeping-your-account-and-data-secure/githubs-ssh-key-fingerprints).
      Copy the three lines that start with `github.com` (under "add the following ssh key entries to your
      ~/.ssh/known_hosts file").
   2. In **File Manager**, click **Settings**, tick **Show Hidden Files** and save.
   3. Open the **`.ssh`** folder in your home folder. Click **+ File**, name it **`known_hosts`**, then
      right-click it, choose **Edit**, paste the three lines and save.

Your clone URL for step 6 is: `git@github.com:chanitech/zerincreative.git`

If your cPanel has no **SSH Access** page, use option A or ask your host to enable it.

### 3. Set the PHP version (cPanel)

Open **MultiPHP Manager** (on CloudLinux servers: **Select PHP Version**), select your domain and
choose **PHP 8.3** or newer.

### 4. Create the database (cPanel)

Open **MySQL® Database Wizard**:

1. Database name: `zarin`. cPanel saves it as `USERNAME_zarin`.
2. Username: `zarin` (saved as `USERNAME_zarin`), with a strong password. Write the password down.
3. Tick **ALL PRIVILEGES** and finish.

### 5. Create the email account for the contact form (cPanel)

Open **Email Accounts → Create** and create e.g. `info@yourdomain.com`.
Click **Connect Devices** next to it and note the *outgoing server* (usually `mail.yourdomain.com`, port `465`).

### 6. Download the `production` branch into cPanel

cPanel downloads a repository's *default* branch, so make `production` the default for this one step.

1. **GitHub:** go to **Settings → General → Default branch**, click the ⇄ button and choose `production`.
2. **cPanel:** open **Files → Git™ Version Control → Create** and fill in:

   | Field | Value |
   | --- | --- |
   | Clone a Repository | On |
   | Clone URL | The URL from step 2: `https://github.com/chanitech/zerincreative.git` (option A) or `git@github.com:chanitech/zerincreative.git` (option B) |
   | Repository Path | `zarincreative`, which becomes `/home/USERNAME/zarincreative`. **Not** inside `public_html`. |
   | Repository Name | `Zarin Creative` |

   Click **Create** and wait until it finishes.
3. **GitHub:** switch the default branch back to **`main`**.
4. **cPanel:** click **Manage** next to the repository and check that **Checked-Out Branch** says `production`.

### 7. Create the settings file (cPanel)

1. In **Git™ Version Control → Manage**, open the **Pull or Deploy** tab and click **Deploy HEAD Commit**.
   This first run creates the settings file `.env` and then stops on purpose.
2. Open **File Manager**. Click **Settings** (top right), tick **Show Hidden Files** and save.
3. Go to `zarincreative`, right-click **`.env`** and choose **Edit**. Replace every `CHANGE_ME`:
   - `APP_URL`: `https://yourdomain.com`
   - `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`: from step 4
   - `MAIL_HOST`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_FROM_ADDRESS`: from step 5
   - `DEPLOY_LINK_PUBLIC_HTML`: see step 8.

   Leave `APP_KEY` empty; it's filled in automatically. Click **Save Changes**.

### 8. Point your domain at the site

- **If the site is your main domain** (the one that uses `public_html`): in `.env`, set
  `DEPLOY_LINK_PUBLIC_HTML=true`. The next deployment moves your current `public_html` to
  `public_html_old_<date>` (nothing is deleted) and replaces it with a link to the site.
- **If the site is an addon domain or subdomain:** leave `DEPLOY_LINK_PUBLIC_HTML=false`, open
  **Domains**, click **Manage** on the domain (or create it), and set **Document Root** to
  `zarincreative/public`.

### 9. Deploy

1. Back in **Git™ Version Control → Manage → Pull or Deploy**, click **Deploy HEAD Commit** again.
2. Wait about a minute. Then in File Manager, open `zarincreative/storage/logs/deploy.log`.
   The last line should say **"Deployment finished."** If it says **ERROR**, the message explains what to change.

### 10. PHP version again, then HTTPS

1. **Main domain only:** because `public_html` is now the site's folder, open **MultiPHP Manager**
   again and re-apply **PHP 8.3** to your domain.
2. Open **SSL/TLS Status** and click **Run AutoSSL**. This can take a few minutes.
3. Open **Domains** and switch **Force HTTPS Redirect** on.

### 11. Check the website

Open `https://yourdomain.com` and click through every page. Then send a test message from the
**Contact** page and check that it arrives at
`info@zarincreative.co.tz` (or at `ZARIN_INBOX_EMAIL`, if you set one in `.env`).

No cron job or queue worker is needed.

---

## Moving an existing installation to `production`

Use this once if cPanel already runs the site from another branch, such as `claude/wizardly-goldberg-742kn7`.
Your `.env` and database are kept.

1. Merge the pull request into `main` and wait until `production` exists (step 1 above).
2. **Back up the database:** in **phpMyAdmin**, select the site's database, then **Export → Export**.
   (If `.env` says `DB_CONNECTION=sqlite`, download `database/database.sqlite` in File Manager instead.)
3. In **Git™ Version Control → Manage → Basic Information**, set **Checked-Out Branch** to `production` and
   click **Update**. If `production` isn't listed, click **Update from Remote** on the *Pull or Deploy* tab
   first, then come back. The site can look broken until the next step is done.
4. On the **Pull or Deploy** tab, click **Deploy HEAD Commit**.
5. In File Manager, open `storage/logs/deploy.log` in the site's folder. The last line should say
   **"Deployment finished."**

From then on, follow *Updating the website* below.

## Updating the website

1. Merge the change into `main` on GitHub. Wait until the **Actions** run shows a green tick for
   *Publish production build* (about 3 minutes).
2. In cPanel, open **Git™ Version Control → Manage → Pull or Deploy**:
   1. click **Update from Remote** (downloads the new production build), then
   2. click **Deploy HEAD Commit**.

**After editing `.env`**, click **Deploy HEAD Commit** again. Settings are cached, so changes only
take effect after a deploy.

**Don't edit other files on the server.** Make changes on GitHub instead. Edited files make cPanel
refuse to update. Only `.env` and files that git ignores (logs, uploads) are safe to change.

**Services and portfolio content** come from `database/seeders/`. Every deployment re-runs the
seeders, matching entries by their slug. Removing an entry from a seeder doesn't delete it from the
database, so set `'is_published' => false` to hide a project instead.

**Contact-form enquiries** are stored in the `inquiries` table. You can browse it in **phpMyAdmin**.

---

## Troubleshooting

| Problem | Fix |
| --- | --- |
| Cloning fails with "Permission denied (publickey)" (option B) | The deploy key isn't set up. Check that `id_rsa` has no password and that its public key is listed under the repository's **Deploy keys** (step 2). |
| Cloning fails with "Host key verification failed" (option B) | `.ssh/known_hosts` is missing or incomplete. Repeat step 2, part 4, and paste all three `github.com` lines. |
| Cloning fails with "Repository not found" | The repository is private and you used the `https://` URL. Use option B's URL, or make it public (option A). |
| **Deploy HEAD Commit** is greyed out or says the working tree isn't clean | A file inside `zarincreative` was changed on the server. Undo that change, or ask me which file is involved. |
| Deploy seems to do nothing and `deploy.log` is empty or missing | Check cPanel's own log in File Manager: `.cpanel/logs/` in your home folder (the newest `…git_deploy…` file). If deployments can't run on your plan, use a one-off cron job instead: **Cron Jobs → Add New Cron Job**, *Once Per Five Minutes*, command `/bin/bash /home/USERNAME/zarincreative/deploy.sh >/dev/null 2>&1`. When `deploy.log` shows "Deployment finished.", **delete** the cron job. |
| `deploy.log` says "PHP 8.3 or newer was not found" | Ask your host to install PHP 8.3 for your account. |
| "500 Server Error" or a blank page | Read the end of `zarincreative/storage/logs/laravel.log` in File Manager. |
| "Your Composer dependencies require a PHP version >= 8.3" | The website runs on an older PHP. Fix it in **MultiPHP Manager** (step 10). |
| Page has no styling | The wrong branch is checked out. **Manage** must show `production` (step 6). |
| "419 Page Expired" when sending the contact form | HTTPS isn't active yet (step 10). Until it is, set `SESSION_SECURE_COOKIE=false` in `.env` and deploy again. |
| Contact messages don't arrive by email | Check the `MAIL_*` values (step 5). Errors are logged in `storage/logs/laravel.log`. Messages are still saved in the `inquiries` table. |

## With Terminal access or a VPS

The same files work from a terminal:

1. Clone the `production` branch.
2. Run `bash deploy.sh`.
3. Point the web server's document root at `public/`.

You can also deploy `main` directly; that needs Composer, plus `npm run build` to create `public/build`.
