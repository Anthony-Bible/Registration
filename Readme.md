## OverView
This is a social network I  am building from scratch using secure techniques and feautring a full login system.

## Requirements
- PHP 8.x with the `pdo_pgsql` extension
- PostgreSQL (tested with 18)

## Database setup
Create a database and load the schema:

```sh
createdb registration
psql -v ON_ERROR_STOP=1 -d registration -f sql/schema.postgres.sql
```

## Configuration
Connection settings are read from environment variables, loaded from a `.env`
file in the project root (see `.env.example`):

| Variable | Meaning |
| --- | --- |
| `TWITTERDBHOST` | PostgreSQL host |
| `TWITTERDBPORT` | PostgreSQL port (optional, default `5432`) |
| `TWITTERDBNAME` | database name |
| `TWITTERDBUSER` | database user |
| `TWITTERDBPASS` | database password |
| `SENDGRID_API_KEY` | SendGrid key for verification emails |

## Running in a container

```sh
podman build -t registration .
podman run -v ./.env:/var/www/html/.env:ro -p 8080:80 registration
```

The image uses the production `php.ini`; the app needs `output_buffering`
enabled (as `php.ini-production` does) because it writes output before
starting the session.
