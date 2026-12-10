---
type: Runbook
title: "Local setup"
description: "Install PHP 8.4 CLI and extensions (with or without sudo), Composer dependencies, environment init and dev server."
tags: [runbook, setup, php]
status: stable
generated: { by: microsoft-copilot/cowork, at: 2026-12-10T08:30:00+01:00 }
# verified: { by: François Gros, at: 2026-12-10T16:30:00+01:00 }
# stale_after: YYYY-MM-DDT00:00:00Z
---

# Steps
1. **Install PHP 8.4 CLI and extensions** (required by `composer install`, the test suites and static analysis).
   - When `sudo` IS available: `sudo apt update && sudo apt install php-cli php-common php-mbstring php-xml php-curl php-zip php-mysql`
   - When `sudo` is unavailable (e.g. sandboxed environment): install PHP in user space from the Debian packages, see [user-space install](#user-space-php-84-install) below.
2. **Install the PHP dependencies:** `composer install`
3. **Initialize the environment:** `php init` (choose Development).
4. **Create the database** (MariaDB, `utf8mb4_unicode_ci`), import `v03.sql` (schema and reference data), and set its DSN in `common/config/main-local.php`.
5. **Apply later changes:** `php yii migrate`, then `php yii cache/flush-all` (schema cache). [TO CONFIRM order: dump first, then migrations]
6. **Test database:** see [database refresh](/runbooks/database-refresh.md).
7. **Start the dev servers:** `php yii serve --docroot=@frontend/web --port=8080` (player app) and `php yii serve --docroot=@backend/web --port=8081` (administration).

# User-space PHP 8.4 install
```bash
mkdir -p ~/apt/lists ~/apt/cache/archives/partial ~/php-debs
APT="-o Dir::State::Lists=$HOME/apt/lists -o Dir::Cache=$HOME/apt/cache"
apt-get $APT update

# Resolve the dependency closure and download the packages that are not already installed
apt-cache $APT depends --recurse --no-recommends --no-suggests --no-conflicts --no-breaks --no-replaces --no-enhances \
        php-cli php8.4-cli php8.4-common php8.4-mbstring php8.4-xml php8.4-curl php8.4-zip php8.4-mysql \
    | grep -E '^[a-zA-Z0-9][a-zA-Z0-9.+-]*$' | sort -u > /tmp/pkgs.txt
while read -r p; do
    s=$(dpkg-query -W -f='${db:Status-Abbrev}' "$p" 2>/dev/null)
    [ "$s" = "ii " ] || (cd ~/php-debs && apt-get $APT download "$p")
done < /tmp/pkgs.txt

# Extract every package into a user-space prefix
mkdir -p ~/php-root
for f in ~/php-debs/*.deb; do dpkg -x "$f" ~/php-root; done

# php.ini: load the extensions by absolute path (the compile-time scan dir is not writable)
EXT=$HOME/php-root/usr/lib/php/20240924
mkdir -p ~/php-root/etc/php/8.4
cat > ~/php-root/etc/php/8.4/php.ini <<'EOF'
memory_limit = 1G
EOF
{ echo "extension_dir = \"$EXT\"";
  echo "extension=$EXT/mysqlnd.so";
  echo "extension=$EXT/pdo.so";
  echo "extension=$EXT/pdo_mysql.so";
  echo "extension=$EXT/mysqli.so";
  echo "extension=$EXT/xml.so";
  echo "extension=$EXT/dom.so";
  echo "extension=$EXT/simplexml.so";
  echo "extension=$EXT/xmlreader.so";
  echo "extension=$EXT/xmlwriter.so";
  echo "extension=$EXT/xsl.so";
  echo "extension=$EXT/curl.so";
  echo "extension=$EXT/mbstring.so";
  echo "extension=$EXT/zip.so";
  echo "extension=$EXT/iconv.so";
  echo "extension=$EXT/tokenizer.so";
  echo "extension=$EXT/fileinfo.so";
  echo "extension=$EXT/ctype.so";
  echo "extension=$EXT/phar.so";
  echo "extension=$EXT/posix.so";
  echo "extension=$EXT/readline.so";
  echo "extension=$EXT/sockets.so";
  echo "zend_extension=$EXT/opcache.so"; } >> ~/php-root/etc/php/8.4/php.ini

# Wrapper on the PATH
mkdir -p ~/bin
cat > ~/bin/php <<'EOF'
#!/bin/sh
export LD_LIBRARY_PATH="$HOME/php-root/usr/lib/x86_64-linux-gnu:$HOME/php-root/lib/x86_64-linux-gnu${LD_LIBRARY_PATH:+:$LD_LIBRARY_PATH}"
exec "$HOME/php-root/usr/bin/php8.4" -c "$HOME/php-root/etc/php/8.4/php.ini" "$@"
EOF
chmod +x ~/bin/php
echo 'export PATH="$HOME/bin:$PATH"' >> ~/.bashrc
```
