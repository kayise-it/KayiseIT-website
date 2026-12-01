#!/bin/bash
# Prefer PHP 8.3 (composer platform / Laravel 9). Fall back to PATH php.
# Default :8002 — KAYISE OS API owns :8000 locally.
set -euo pipefail
cd "$(dirname "$0")"

PORT="${KAYISE_WEBSITE_PORT:-8002}"

PHP_BIN=""
for candidate in \
  /opt/homebrew/opt/php@8.3/bin/php \
  /usr/local/opt/php@8.3/bin/php \
  /Applications/MAMP/bin/php/php8.3.14/bin/php \
  /Applications/MAMP/bin/php/php8.2.26/bin/php
do
  if [[ -x "$candidate" ]]; then
    PHP_BIN="$candidate"
    break
  fi
done

if [[ -z "$PHP_BIN" ]]; then
  PHP_BIN="$(command -v php)"
fi

echo "Using $($PHP_BIN -v | head -1)"
echo "Website CRM → http://127.0.0.1:${PORT}"
exec "$PHP_BIN" -d error_reporting="E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED" \
  artisan serve --host=127.0.0.1 --port="$PORT"
