<?php
/**
 * Copy this file to config.php and fill in your credentials.
 * config.php is git-ignored so your secrets stay local.
 *
 *   cp admin/include/config.example.php admin/include/config.php
 */

// DB host — may include :port (e.g. 127.0.0.1:3307)
define('DB_HOST', getenv('DB_HOST') ?: '127.0.0.1:3306');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');
define('DB_NAME', getenv('DB_NAME') ?: 'dbwedding');
