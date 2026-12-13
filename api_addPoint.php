<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/db-connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed.']);
    exit;
}

$title       = trim((string)($_POST['title'] ?? ''));
$category    = trim((string)($_POST['category'] ?? ''));
$risk_level  = trim((string)($_POST['risk_level'] ?? 'Low'));
$description = trim((string)($_POST['description'] ?? ''));
$lat         = filter_var($_POST['lat'] ?? null, FILTER_VALIDATE_FLOAT);
$lng         = filter_var($_POST['lng'] ?? null, FILTER_VALIDATE_FLOAT);

$allowedCategories = ['earthquake', 'landslide', 'subsidence', 'flood'];
$allowedRisks      = ['Low', 'Medium', 'High'];

if ($title === '' || mb_strlen($title) > 150 || $lat === false || $lng === false) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Valid title and coordinates are required.']);
    exit;
}

if ($lat < -90.0 || $lat > 90.0 || $lng < -180.0 || $lng > 180.0) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Coordinates out of WGS84 bounds.']);
    exit;
}

if (!in_array($category, $allowedCategories, true)) {
    $category = 'earthquake';
}
if (!in_array($risk_level, $allowedRisks, true)) {
    $risk_level = 'Low';
}

try {
    $sql = "INSERT INTO risk_points (title, category, risk_level, description, geom)
            VALUES (:title, :category, :risk_level, :description, ST_SetSRID(ST_MakePoint(:lng, :lat), 4326))";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'title'       => $title,
        'category'    => $category,
        'risk_level'  => $risk_level,
        'description' => $description,
        'lng'         => $lng,
        'lat'         => $lat
    ]);

    echo json_encode(['success' => true, 'message' => 'Risk point saved successfully.']);
} catch (Exception $e) {
    error_log('GeoRisk-Navigator insert error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Internal database error while saving point.']);
}
?>