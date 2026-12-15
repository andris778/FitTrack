# FitTrack – personīgo treniņu dienasgrāmata (Laravel + PostgreSQL)

Prasības: PHP 8.2+ ar `pdo_pgsql`, Composer, PostgreSQL 13+.

## Uzstādīšana

```bash
# 1. Jauns Laravel projekts
composer create-project laravel/laravel fittrack
cd fittrack

# 2. Šī arhīva saturu (app, database, resources, routes) iekopē projektā,
#    apstiprinot esošo failu aizvietošanu.

# 3. PostgreSQL datubāze
psql -U postgres -c "CREATE DATABASE fittrack;"
```

`.env` fails:

```
APP_LOCALE=lv
APP_TIMEZONE=Europe/Riga

DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=fittrack
DB_USERNAME=postgres
DB_PASSWORD=

SESSION_DRIVER=file
CACHE_STORE=file
```

```bash
# 4. Tabulas un noklusējuma vingrinājumi
php artisan migrate --seed

# 5. Palaist
php artisan serve
```

Atver http://127.0.0.1:8000