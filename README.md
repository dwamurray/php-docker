# PHP + Apache + MariaDB Docker Stack

A local development environment built with Docker Compose:

| Service    | Image / Build      | Purpose                                  | Default URL             |
|------------|--------------------|------------------------------------------|-------------------------|
| `apache`   | `httpd:2.4`        | Web server, proxies `.php` to PHP-FPM    | http://localhost:8080   |
| `php`      | `php:8.3-fpm` (custom build) | PHP runtime with Composer      | (internal, port 9000)   |
| `db`       | `mariadb:11`       | Database                                 | (internal, port 3306)   |
| `phpmyadmin` | `phpmyadmin:latest` | Web UI for the database               | http://localhost:8081   |

PHP extensions installed: `pdo`, `pdo_mysql`, `mysqli`, `gd`, `zip`, `opcache`.

## Project structure

```
.
├── docker-compose.yml
├── .env.example        # copy to .env
├── apache/
│   ├── httpd.conf
│   └── vhost.conf
├── php/
│   ├── Dockerfile
│   └── php.ini
├── db/
│   └── init/           # .sql files here run on first DB start
└── src/
    └── index.php       # web root
```

## Getting started

```bash
cp .env.example .env     # then edit the passwords
docker compose up -d --build
docker compose ps
```

Open http://localhost:8080 — the test page shows the PHP version and whether the database connection works.

> Run all `docker compose` commands from the project root (where `docker-compose.yml` lives).

## Configuration

Settings live in `.env`:

| Variable              | Default        | Description                  |
|-----------------------|----------------|------------------------------|
| `MYSQL_ROOT_PASSWORD` | `rootpassword` | MariaDB root password        |
| `MYSQL_DATABASE`      | `appdb`        | Database created on first run|
| `MYSQL_USER`          | `appuser`      | Application DB user          |
| `MYSQL_PASSWORD`      | `apppassword`  | Application DB password      |
| `HTTP_PORT`           | `8080`         | Host port for Apache         |
| `PMA_PORT`            | `8081`         | Host port for phpMyAdmin     |

**Change the default passwords before using this anywhere other than your own machine.** The database user/password only take effect the first time the volume is created.

## Common tasks

### Composer

```bash
docker compose exec php composer install
docker compose exec php composer require vendor/package
```

### MariaDB command line

```bash
docker compose exec db mysql -u appuser -p appdb
```

### Import / export SQL

```bash
# Import
docker compose exec -T db mysql -u appuser -p appdb < dump.sql

# Export
docker compose exec db mysqldump -u appuser -p appdb > dump.sql
```

### Apply config changes

```bash
docker compose restart php               # runtime/config changes
docker compose up -d --build php         # after editing the Dockerfile or php.ini
```

### Logs

```bash
docker compose logs -f db
```

## Where is the database stored?

In the named Docker volume `db_data`, mounted at `/var/lib/mysql` in the container. Find its location on the host with:

```bash
docker volume ls
docker volume inspect <project>_db_data
```

(The volume name is prefixed with your project directory name.) Use `mysqldump` for backups rather than copying the raw files.

## Stopping and resetting

```bash
docker compose down        # stop containers, keep data
docker compose down -v     # stop containers AND delete the database volume
```

## Run commands against specific containers

All of these need to be run from CLI when you are in the root of the project directory

### Run composer in the php container

```
docker compose exec php composer require vendor/package

docker compose exec php composer install

docker compose exec php composer update

docker compose exec php php -i 'phpinfo();'
```

### Connect as the app user to database

```
docker compose exec db mariadb -u appuser -p appdb

docker compose exec db mariadb -u root -p
```

### Run a single query without entering the interactive shell

```
docker compose exec db mariadb -u appuser -papppassword appdb -e "SHOW TABLES;"
```

### Import a .sql dump

```
docker compose exec -T db mariadb -u appuser -papppassword appdb < dump.sql 
```

### Export a dump

In MariaDB 11+ the command is now mariadb-dump

```
docker compose exec db mysqldump -u appuser -papppassword appdb > dump.sql
```

### View logs for a specific container

```
docker compose logs db
```

## Notes

`src/` is mounted into both Apache and PHP-FPM, so edits show up immediately.
- `display_errors` is on in `php/php.ini`; turn it off for production.
- phpMyAdmin and the exposed ports are intended for local development only.
