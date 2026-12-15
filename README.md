# FitTrack – personīgo treniņu dienasgrāmata

Tīmekļa lietotne treniņu vingrinājumu, svaru un atkārtojumu uzskaitei vienam lietotājam.
Izstrādāta ar **Laravel (PHP)** un **PostgreSQL**.

## Iespējas

- Treniņu sesiju izveide ar datumu un piezīmēm
- Ātra sēriju ievade (vingrinājums, svars, atkārtojumi, iesildīšanās atzīme)
- Pēdējo svaru un atkārtojumu automātiska ielikšana, izvēloties vingrinājumu
- Vingrinājumu saraksta pārvaldība
- Labāko svaru pārskats katrā vingrinājumā
- Rezerves kopijas lejupielāde un atjaunošana (JSON)

## Prasības

| Programma | Versija | Piezīme |
|---|---|---|
| PHP | 8.2 vai jaunāka | jābūt ieslēgtiem paplašinājumiem `pdo_pgsql` un `pgsql` |
| PostgreSQL | 13 vai jaunāka |

## Uzstādīšana

### 1. Lejupielādē projektu

```bash
git clone https://github.com/andris778/FitTrack.git
cd FitTrack
```

### 2. Uzstādi atkarības

```bash
composer install
```

### 3. Izveido `.env` failu

Windows (CMD / Laragon terminālis):

```bat
copy .env.example .env
```

Linux / macOS:

```bash
cp .env.example .env
```

Pēc tam ģenerē lietotnes atslēgu:

```bash
php artisan key:generate
```

### 4. Izveido PostgreSQL datubāzi

```bash
psql -U postgres -c "CREATE DATABASE fittrack;"
```

Ja `psql` nav atrodams, datubāzi var izveidot arī ar pgAdmin vai DBeaver, nosaukums: `fittrack`.

### 5. Iestati savienojumu `.env` failā

Atver `.env` un pārliecinies, ka šīs rindas izskatās šādi

```env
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

### 6. Izveido tabulas un noklusējuma vingrinājumus

```bash
php artisan migrate --seed
```

Tiks izveidotas tabulas `exercises`, `workouts`, `workout_sets` un pievienoti vingrinājumi:
Pietupieni, Spiešana guļus, Pievilkšanās, Svaru celšana.

### 7. Palaid lietotni

```bash
php artisan serve
```

Atver pārlūkā: **http://127.0.0.1:8000**
