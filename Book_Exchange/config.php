<?php
session_start();

$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = ''; // default XAMPP
$DB_NAME = 'book_exchange';

$mysqli = @new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($mysqli->connect_error) {
    die("DB connection failed: " . $mysqli->connect_error);
}
$mysqli->set_charset('utf8mb4');

// Ensure upload directories exist
$baseUpload = __DIR__ . '/uploads';
$bookUpload = $baseUpload . '/books';
if (!is_dir($baseUpload)) @mkdir($baseUpload, 0775, true);
if (!is_dir($bookUpload)) @mkdir($bookUpload, 0775, true);