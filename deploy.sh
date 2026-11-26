#!/usr/bin/env bash
#
# Zarin Creative – deployment steps.
#
# Run this in the project folder on the server after pulling new code:
#     bash deploy.sh
#
# cPanel's Git Version Control runs it automatically on "Deploy HEAD Commit"
# (see .cpanel.yml). It is safe to run as often as you like.
#
# Options (environment variables):
#     PHP=/path/to/php          PHP 8.3+ binary to use (auto-detected otherwise)
#     COMPOSER_BIN=/path        Composer to use (auto-detected otherwise)
#     SKIP_COMPOSER=1           Skip "composer install" (when dependencies did not change)
#     SKIP_SEED=1               Don't re-run the content seeders

set -euo pipefail
cd "$(dirname "$0")"

say() { printf '\n\033[1;34m==>\033[0m %s\n' "$1"; }
fail() { printf '\n\033[1;31mError:\033[0m %s\n' "$1" >&2; exit 1; }

# --- PHP 8.3+ -----------------------------------------------------------------
# Shared hosts often have several PHP versions; the default CLI one may be older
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

PHP_BIN="$(find_php)" || fail "PHP 8.3 or newer was not found. Run: PHP=/path/to/php8.3 bash deploy.sh"
say "Using $("$PHP_BIN" -r 'echo "PHP ".PHP_VERSION;') ($PHP_BIN)"

# --- Environment file ---------------------------------------------------------
[ -f .env ] || fail ".env is missing. Copy .env.example to .env and fill in your settings first (see DEPLOYMENT.md)."

# --- Dependencies -------------------------------------------------------------
if [ "${SKIP_COMPOSER:-0}" != "1" ]; then
    COMPOSER="${COMPOSER_BIN:-}"
    if [ -z "$COMPOSER" ]; then
        for candidate in "$(command -v composer 2>/dev/null || true)" /opt/cpanel/composer/bin/composer /usr/local/bin/composer "$HOME/composer.phar" ./composer.phar; do
            if [ -n "$candidate" ] && [ -f "$candidate" ]; then COMPOSER="$candidate"; break; fi
        done
    fi
    [ -n "$COMPOSER" ] || fail "Composer was not found. Install it (https://getcomposer.org/download/) or set COMPOSER_BIN=/path/to/composer."

    say "Installing PHP dependencies"
    "$PHP_BIN" "$COMPOSER" install --no-dev --optimize-autoloader --no-interaction --prefer-dist
fi

# --- Application key (first deployment only) ----------------------------------
if ! grep -qE '^APP_KEY=.+' .env; then
    say "Generating application key"
    "$PHP_BIN" artisan key:generate --force
fi

# --- Front-end assets ---------------------------------------------------------
[ -f public/build/manifest.json ] || fail "public/build is missing. Run 'npm run build' on your computer and commit public/build."

# --- Database -----------------------------------------------------------------
say "Running database migrations"
"$PHP_BIN" artisan migrate --force

if [ "${SKIP_SEED:-0}" != "1" ]; then
    say "Updating services and portfolio content"
    "$PHP_BIN" artisan db:seed --force
fi

# --- Caches -------------------------------------------------------------------
say "Refreshing caches"
"$PHP_BIN" artisan optimize:clear
"$PHP_BIN" artisan optimize

say "Deployment finished."
