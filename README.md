# CoFi — Location-Based Service & Geospatial Intelligence

Web platform pencarian dan analisis spasial cafe berbasis **Location-Based Service (LBS)** dan **Geospatial Intelligence (GI)** menggunakan PHP, MySQL, Mapbox GL JS, dan Turf.js.

## Fitur Location-Based Service (LBS) & Geospatial Intelligence (GI)

- **Real-Time Geolocation & Pin-on-Map**: Deteksi GPS browser (`navigator.geolocation` + `GeolocateControl`) serta mode *Pin di Peta* untuk simulasi lokasi referensi.
- **Proximity & Radius Buffer Search**: Filter cafe berdasarkan radius (`1 km`, `2 km`, `5 km`, `10 km`) menggunakan formula **Haversine** di backend (`/get_cafes.php`) dan visualisasi poligon buffer **Turf.js** di peta.
- **In-App Routing & ETA**: Navigasi langsung di peta (Berkendara & Jalan Kaki) melalui Mapbox Directions API beserta estimasi waktu tempuh dan arah mata angin.
- **LBS Check-In & Geofencing (500m)**: Verifikasi jarak check-in pengguna terhadap radius geofence 500 meter (`/api/geospatial_analytics.php`) dengan pencatatan ke tabel `spatial_activity_logs`.
- **Geospatial Intelligence Hub (`/geospatial`)**: Analisis **Density Heatmap**, **4x4 Spatial Density Grid** (identifikasi *High-Density Hotspot* vs *Underserved Opportunity Zone*), **Geographic Centroid**, **Convex Hull**, **Nearest-Neighbor Analysis**, serta **Export RFC 7946 GeoJSON**.
- **Admin Map Coordinate Picker**: Pemilihan koordinat `latitude` & `longitude` interaktif langsung dari peta saat menambah cafe (`/cafe/add`), disertai *reverse geocoding*.

## Migrasi Database Tambahan (Opsional untuk Log LBS)

Setelah mengimpor `src/Core/sql/cofi_cafe_db.sql`, jalankan `src/Core/sql/geospatial_migration.sql` untuk mengaktifkan tabel `spatial_activity_logs` dan indeks koordinat:

```powershell
mysql -u <db_user> -p <database_name> < src/Core/sql/geospatial_migration.sql
```

## About

This repository contains the code for the `CoFi` project. It uses plain PHP with Composer-managed dependencies and a small project structure inside `src/` and `public/` for the served site.

## Requirements

- PHP 8.0+ (the Docker image uses PHP 8.3)
- Composer
- MySQL or MariaDB
- Docker + Docker Compose (for the containerized setup)

## Quick start (local PHP)

1. Clone the repository:

```powershell
git clone <repo-url>
cd cofi.cafe
```

2. Install dependencies with Composer:

```powershell
composer install
```

3. Copy the environment template and configure the values:

```powershell
Copy-Item .env.example .env
```

Open `.env` and fill in the database credentials, salts, and Mapbox token.

4. Import the database schema and seed data:

```powershell
mysql -u <db_user> -p <database_name> < src/Core/sql/cofi_cafe_db.sql
```

5. Run the development server (PHP built-in server):

```powershell
php -S localhost:8000 -t public
```

Then open `http://localhost:8000` in your browser.

## Docker deployment

The repository ships with a `Dockerfile` and `docker-compose.yml` that run:

- an Apache + PHP 8.3 container for the application, and
- a MariaDB 10.11 container for the database.

`.htaccess` rewriting, the `mysqli` extension, upload limits, writable upload folders, database readiness checks, and persistent volumes are already configured.

### 1. Configure

Copy the Docker environment template and change every secret:

```powershell
Copy-Item .env.docker.example .env.docker
```

Edit `.env.docker`:

- `COFI_DB_ROOT_PASSWORD` / `COFI_DB_PASSWORD` – use strong passwords
- `COFI_LOGIN_SALT` / `COFI_REGIS_SALT` / `COFI_ADD_CAFE_SALT` – use long random values
- `COFI_MAPBOX_API` – your Mapbox public token
- `COFI_APP_PORT` – host port (default `8080`)

`.env.docker` is ignored by Git. Never commit real secrets.

### 2. Build and start

```powershell
docker compose --env-file .env.docker up -d --build
```

Open `http://localhost:8080`.

The SQL dump at `src/Core/sql/cofi_cafe_db.sql` is imported automatically **the first time** the database volume is created.

### 3. Useful commands

```powershell
# Follow application + database logs
docker compose --env-file .env.docker logs -f

# Stop the containers (data is kept)
docker compose --env-file .env.docker down

# Stop and delete the database + uploaded images (full reset)
docker compose --env-file .env.docker down -v
```

### Persistence

- `cofi_db_data` stores the MariaDB data.
- `cofi_uploads` stores uploaded cafe images. On first boot it is seeded with the images shipped in `public/uploads`.

### Run without Compose (optional)

```powershell
docker build -t cofi-cafe .
docker run -d --name cofi-cafe -p 8080:80 `
  -e DB_HOST=<db-host> -e DB_PORT=3306 `
  -e DB_USER=<db-user> -e DB_PASS=<db-password> -e DB_SELECTED=<db-name> `
  -e LOGIN_SALT=<salt> -e REGIS_SALT=<salt> -e ADD_CAFE_SALT=<salt> `
  -e MAPBOX_API=<token> `
  cofi-cafe
```

## Project Structure

- `public/` : Document root for the web server (`index.php`, assets, uploads).
- `src/` : Application source code.
  - `src/Core/` : Bootstrap, router, database connection, and SQL dump.
  - `src/Process/` : Request handlers (login, register, cafe CRUD, etc.).
  - `src/Views/` : Page templates.
  - `src/includes/` : Shared header, alerts, and map popup partials.
- `docker/` : Apache virtual host, PHP overrides, and container entrypoint.
- `archive/` : Misc exports and templates.
- `logs/` : Log files.

Notable files:

- `src/Core/sql/cofi_cafe_db.sql` – SQL dump used to create the application database.
- `.env.example` – local environment variables template.
- `.env.docker.example` – Docker/Compose environment variables template.

## Environment variables

| Variable | Description |
| --- | --- |
| `DB_HOST` | Database host (`db` inside Compose) |
| `DB_PORT` | Database port (default `3306`) |
| `DB_USER` | Database user |
| `DB_PASS` | Database password |
| `DB_SELECTED` | Database name |
| `DB_CONNECT_ATTEMPTS` | Connection retries while the database starts (Docker sets `15`) |
| `LOGIN_SALT` | Salt used by the login form |
| `REGIS_SALT` | Salt used by the registration form |
| `ADD_CAFE_SALT` | Salt used by the add-cafe form |
| `MAPBOX_API` | Mapbox public token |

In Docker these values are injected by `docker-compose.yml` from the `COFI_*` variables in `.env.docker`.

## Development notes

- On Windows PowerShell use the `Copy-Item` command shown above.
- If you run into permission issues with uploads or logs, ensure `public/uploads` and `logs/` are writable by your web server user. The Docker image handles this automatically.
- PHP error output is disabled in the Docker image and sent to the container logs instead.

## Testing

This repository does not include an automated test suite. Add tests and CI as needed.

## Contributing

1. Open an issue describing the change or bug.
2. Create a feature branch from `main` or `devRoi`.
3. Open a pull request with a clear description of changes.

## License

No license file found in the repository. Add a `LICENSE` file if you want to make the project's license explicit.
