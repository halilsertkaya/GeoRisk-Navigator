<?php
$host = getenv('PGHOST') ?: 'localhost';
$db   = getenv('PGDATABASE') ?: 'webgis_db';
$user = getenv('PGUSER') ?: 'postgres';
$pass = getenv('PGPASSWORD') ?: 'your_password';
$port = getenv('PGPORT') ?: '5432';

$dsn = "pgsql:host={$host};port={$port};dbname={$db};";

try {
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false
    ]);
} catch (\PDOException $e) {
    error_log('PostGIS connection error: ' . $e->getMessage());
    http_response_code(500);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['error' => 'Database connection unavailable.']);
    exit;
}
?>