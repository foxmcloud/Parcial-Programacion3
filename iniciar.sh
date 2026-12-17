#!/bin/bash
# Arranque local para macOS y Linux. Conserva la base si ya existe.
set -eu
cd "$(dirname "$0")"
PHP_BIN="${PHP_BIN:-php}"
if ! command -v "$PHP_BIN" >/dev/null 2>&1; then
    if [ -x /Applications/XAMPP/xamppfiles/bin/php ]; then
        PHP_BIN=/Applications/XAMPP/xamppfiles/bin/php
    else
        echo "No encuentro PHP. Revisá el apartado de requisitos del README." >&2
        exit 1
    fi
fi
PUERTO="${PORT:-8080}"
"$PHP_BIN" instalar.php
echo "Abrí http://127.0.0.1:$PUERTO/ en el navegador. Para terminar usá Control + C."
exec "$PHP_BIN" -d upload_max_filesize=5M -d post_max_size=12M -S "127.0.0.1:$PUERTO" -t public
