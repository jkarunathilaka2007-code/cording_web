<?php
// db.php
// Database connection using MySQLi

$DB_HOST = 'sql112.infinityfree.com';
$DB_USER = 'if0_40320001';
$DB_PASS = 'REuSoXbZB6';
$DB_NAME = 'if0_40320001_cordingweb_db';

// Create connection
$mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);

// Check connection
if ($mysqli->connect_errno) {
    die("Database connection failed: " . $mysqli->connect_error);
}

// Set charset
$mysqli->set_charset('utf8mb4');

// Return the connection object
return $mysqli;
