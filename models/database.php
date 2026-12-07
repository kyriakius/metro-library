<?php
const DB_HOST = 'db';
const DB_USER = 'db';
const DB_PASS = 'db';
const DB_NAME = 'db';

/**
 * Returns a singleton MySQLi database connection configured with strict error reporting and UTF-8 encoding.
 *
 * @return mysqli Active database connection instance.
 * @throws mysqli_sql_exception If the database connection fails.
 */

function getDb(): mysqli {
    static $conn = null;

    if ($conn === null) {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        $conn->set_charset('utf8mb4');
    }

    return $conn;
}