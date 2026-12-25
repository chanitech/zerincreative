#!/usr/bin/env bash
#
# Zarin Creative – deployment steps.
#
# On cPanel this runs when you click "Deploy HEAD Commit" in Git Version Control
# (see .cpanel.yml), so no terminal is needed. With a terminal: bash deploy.sh
#
# It is safe to run as often as you like. Output is also written to
# storage/logs/deploy.log, which you can open in cPanel's File Manager.
#
# Options (environment variables):
#     PHP=/path/to/php          PHP 8.3+ binary to use (auto-detected otherwise)
#     COMPOSER_BIN=/path        Composer to use (auto-detected otherwise)
#     SKIP_COMPOSER=1           Skip "composer install"
#     SKIP_SEED=1               Don't re-run the content seeders

set -euo pipefail
cd "$(dirname "$0")"
APP_DIR="$(pwd -P)"

mkdir -p storage/logs
# Only a real terminal gets a live copy of the log. The copy needs /dev/fd, which
# some cPanel accounts lack, and an output that stays open until the end, which
# cPanel does not guarantee. Without either, this script would stop right here.
if [ -t 1 ]; then
    exec > >(tee -a storage/logs/deploy.log) 2>&1
else
    exec >> storage/logs/deploy.log 2>&1
fi
printf '\n========== Deployment started %s ==========\n' "$(date '+%Y-%m-%d %H:%M:%S')"

say() { printf '\n==> %s\n' "$1"; }
fail() { printf '\nERROR: %s\n' "$1"; exit 1; }
# Reads one setting, ignoring quotes, stray spaces and Windows line endings.
env_value() { sed -n "s/^[[:space:]]*$1[[:space:]]*=//p" .env | tail -1 | tr -d "\"'\r" | sed 's/^[[:space:]]*//; s/[[:space:]]*$//'; }

# --- Settings file -------------------------------------------------------------
if [ ! -f .env ]; then
    cp .env.production.example .env
    chmod 600 .env
    fail "Created the settings file .env. Open it in File Manager (Settings > Show Hidden Files), replace every CHANGE_ME value, save, then deploy again."
fi

UNFILLED="$(grep -v '^[[:space:]]*#' .env | grep 'CHANGE_ME' | cut -d= -f1 | tr '\n' ' ' || true)"
if [ -n "$UNFILLED" ]; then
    fail "These settings in .env still say CHANGE_ME: $UNFILLED
Edit .env in File Manager, then deploy again."
fi

# --- PHP 8.3+ ------------------------------------------------------------------
# Shared hosts often have several PHP versions; the default one may be older
# than the one your website uses, so look for a suitable binary.
find_php() {
    local candidate
    for candidate in "${PHP:-}" php \
        /opt/cpanel/ea-php85/root/usr/bin/php /opt/cpanel/ea-php84/root/usr/bin/php /opt/cpanel/ea-php83/root/usr/bin/php \
        /opt/alt/php85/usr/bin/php /opt/alt/php84/usr/bin/php /opt/alt/php83/usr/bin/php \
        /usr/local/bin/php /usr/bin/php; do
        [ -n "$candidate" ] || continue
        command -v "$candidate" >/dev/null 2>&1 || continue
        if "$candidate" -r 'exit(PHP_VERSION_ID >= 80300 ? 0 : 1);' >/dev/null 2>&1; then
            echo "$candidate"
            return 0
        fi
    done
    return 1
}

PHP_BIN="$(find_php)" || fail "PHP 8.3 or newer was not found on this server. Ask your host to install PHP 8.3, or set PHP=/path/to/php8.3."
say "Using $("$PHP_BIN" -r 'echo "PHP ".PHP_VERSION;') ($PHP_BIN)"

# --- Dependencies --------------------------------------------------------------
if [ -f .production-build ]; then
    say "Using the bundled production build ($(cat .production-build))"
elif [ "${SKIP_COMPOSER:-0}" != "1" ]; then
    COMPOSER="${COMPOSER_BIN:-}"
    if [ -z "$COMPOSER" ]; then
        for candidate in "$(command -v composer 2>/dev/null || true)" /opt/cpanel/composer/bin/composer /usr/local/bin/composer "$HOME/composer.phar"; do
            if [ -n "$candidate" ] && [ -f "$candidate" ]; then COMPOSER="$candidate"; break; fi
        done
    fi
    [ -n "$COMPOSER" ] || fail "Composer was not found. Deploy the 'production' branch instead (see DEPLOYMENT.md), or install Composer."

    say "Installing PHP dependencies"
    "$PHP_BIN" "$COMPOSER" install --no-dev --optimize-autoloader --no-interaction --prefer-dist
fi

[ -f vendor/autoload.php ] || fail "vendor/ is missing. Deploy the 'production' branch (see DEPLOYMENT.md)."
[ -f public/build/manifest.json ] || fail "public/build is missing. Deploy the 'production' branch (see DEPLOYMENT.md), or run 'npm run build'."

# cPanel's PHP settings may add lines to public/.htaccess. Tell git to ignore
# those local edits so "Update from Remote" and "Deploy" keep working.
if command -v git >/dev/null 2>&1 && git rev-parse --is-inside-work-tree >/dev/null 2>&1; then
    git update-index --skip-worktree public/.htaccess 2>/dev/null || true
fi

# Caches from an earlier version can name packages this one does not include,
# which would stop every artisan command below. Laravel rebuilds them.
rm -f bootstrap/cache/*.php

# --- Main domain: point public_html at the site (opt-in) -----------------------
if [ "$(env_value DEPLOY_LINK_PUBLIC_HTML | tr '[:upper:]' '[:lower:]')" = "true" ]; then
    TARGET="$HOME/public_html"
    if [ -L "$TARGET" ]; then
        if [ "$(readlink "$TARGET")" != "$APP_DIR/public" ]; then
            fail "$TARGET already links somewhere else ($(readlink "$TARGET")). Remove that link in File Manager and deploy again."
        fi
    else
        if [ -e "$TARGET" ]; then
            BACKUP="${TARGET}_old_$(date +%Y%m%d%H%M%S)"
            say "Moving your old public_html to $BACKUP"
            mv "$TARGET" "$BACKUP"
        fi
        say "Linking public_html to $APP_DIR/public"
        ln -s "$APP_DIR/public" "$TARGET"
    fi
fi

# --- Application key (first deployment only) -----------------------------------
if [ -z "$(env_value APP_KEY)" ]; then
    say "Generating application key"
    "$PHP_BIN" artisan key:generate --force
fi

# --- Database ------------------------------------------------------------------
say "Running database migrations"
"$PHP_BIN" artisan migrate --force

if [ "${SKIP_SEED:-0}" != "1" ]; then
    say "Updating services and portfolio content"
    "$PHP_BIN" artisan db:seed --force
fi

# --- Caches --------------------------------------------------------------------
say "Refreshing caches"
"$PHP_BIN" artisan optimize:clear
"$PHP_BIN" artisan optimize

say "Deployment finished."
