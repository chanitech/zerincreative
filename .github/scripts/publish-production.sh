#!/usr/bin/env bash
#
# Publishes a ready-to-run copy of the site to the "production" branch:
# the application plus vendor/ (no dev packages) and public/build, so servers
# without Composer, Node.js or a terminal (e.g. cPanel) can deploy it with a
# plain "git pull".
#
# Run from the repository root AFTER:
#     composer install --no-dev --optimize-autoloader
#     npm ci && npm run build
#
# Each run adds one commit on top of the previous production commit, so the
# server can always fast-forward.

set -euo pipefail

BRANCH="${PRODUCTION_BRANCH:-production}"
REMOTE="${PRODUCTION_REMOTE:-origin}"
SOURCE_SHA="$(git rev-parse HEAD)"
SOURCE_SHORT="$(git rev-parse --short HEAD)"
WORKTREE="$(mktemp -d)"

cleanup() { git worktree remove --force "$WORKTREE" >/dev/null 2>&1 || rm -rf "$WORKTREE"; }
trap cleanup EXIT

[ -f vendor/autoload.php ] || { echo "vendor/ is missing: run composer install --no-dev first." >&2; exit 1; }
[ -f public/build/manifest.json ] || { echo "public/build is missing: run npm run build first." >&2; exit 1; }

if git ls-remote --exit-code --heads "$REMOTE" "$BRANCH" >/dev/null 2>&1; then
    git fetch --quiet --depth=1 "$REMOTE" "$BRANCH"
    git worktree add --quiet --detach "$WORKTREE" FETCH_HEAD
    git -C "$WORKTREE" checkout --quiet -B "$BRANCH"
else
    git worktree add --quiet --detach "$WORKTREE"
    git -C "$WORKTREE" checkout --quiet --orphan "$BRANCH"
fi

# Replace the worktree contents with the freshly built application.
find "$WORKTREE" -mindepth 1 -maxdepth 1 ! -name .git -exec rm -rf {} +
tar --exclude=./.git \
    --exclude=./.github \
    --exclude=./node_modules \
    --exclude=./tests \
    --exclude=./.env \
    --exclude=./public/hot \
    --exclude='./bootstrap/cache/*.php' \
    --exclude='./storage/logs/*.log' \
    --exclude='./database/*.sqlite' \
    -cf - . | tar -xf - -C "$WORKTREE"

printf 'Built from %s\n' "$SOURCE_SHA" > "$WORKTREE/.production-build"

cd "$WORKTREE"
git add -A
git add -f vendor public/build

if git diff --cached --quiet && git rev-parse --verify --quiet HEAD >/dev/null; then
    echo "Production branch already up to date with $SOURCE_SHORT."
    exit 0
fi

git commit --quiet -m "Production build of $SOURCE_SHORT" -m "Source commit: $SOURCE_SHA"
git push --quiet "$REMOTE" "HEAD:refs/heads/$BRANCH"
echo "Published $SOURCE_SHORT to $BRANCH."
