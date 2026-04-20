<?php
/**
 * Database Configuration and PDO Connection
 */

define('DB_HOST', 'localhost');
define('DB_NAME', 'crud_db');
define('DB_USER', 'root');      // change for production
define('DB_PASS', '');          // change for production
define('DB_CHARSET', 'utf8mb4');

function get_database_connection(): PDO {
    try {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false
        ];
        return new PDO($dsn, DB_USER, DB_PASS, $options);
    } catch (PDOException $e) {
        error_log("Database connection failed: " . $e->getMessage());
        throw new Exception("Database connection failed.");
    }
}
?>