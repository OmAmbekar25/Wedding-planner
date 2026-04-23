<?php
/**
 * Legacy mysqli wrapper — retired.
 *
 * All database access now goes through admin/include/pdo.php (app_pdo()),
 * using prepared statements via db_object.php.
 *
 * This file is kept as a no-op shim so any stray `require` paths still
 * load cleanly. Do not add new code here.
 */
require_once __DIR__ . '/pdo.php';
