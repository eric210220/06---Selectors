<?php
// db.php - PDO connection for the course catalog practice.
// Include it from index.php with: require 'db.php';

$host    = 'localhost';
$dbname  = 'course_catalog';
$user    = 'catalog_user';
$pass    = 'catalog_pass_2026';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    // Never show the raw exception to the visitor
    error_log($e->getMessage());
    http_response_code(500);
    exit('Sorry, the catalog is not available right now.');
}
