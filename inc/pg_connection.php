<?php
/*
 * Shared PostgreSQL connection helper.
 *
 * Reads the same TWITTERDB* environment variables the app has always used
 * (loaded from .env by vlucas/phpdotenv, or set in the real environment):
 *   TWITTERDBHOST  - database host
 *   TWITTERDBPORT  - database port (optional, defaults to 5432)
 *   TWITTERDBNAME  - database name
 *   TWITTERDBUSER  - database user
 *   TWITTERDBPASS  - database password
 */

if (!function_exists('twitterDbDsn')) {

  function twitterDbDsn()
  {
    $host = getenv('TWITTERDBHOST');
    $port = getenv('TWITTERDBPORT');
    if ($port === false || $port === '') {
      $port = '5432';
    }
    $dbname = getenv('TWITTERDBNAME');

    return 'pgsql:host=' . $host . ';port=' . $port . ';dbname=' . $dbname;
  }

  // Open a PDO connection to PostgreSQL. Throws PDOException on failure.
  function twitterDbConnect()
  {
    return new PDO(twitterDbDsn(), getenv('TWITTERDBUSER'), getenv('TWITTERDBPASS'),
      [
        PDO::ATTR_PERSISTENT => true,
        PDO::ATTR_ERRMODE    => PDO::ERRMODE_EXCEPTION
      ]);
  }
}
