<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/db-connect.php';

try {
    $sql = "SELECT id, title, category, risk_level, description,
                   ST_AsGeoJSON(geom) AS geom
            FROM risk_points
            ORDER BY id DESC";

    $stmt = $pdo->query($sql);
    $records = $stmt->fetchAll();

    $features = [];

    foreach ($records as $row) {
        $features[] = [
            'type'       => 'Feature',
            'geometry'   => json_decode($row['geom'], true),
            'properties' => [
                'id'          => (int)$row['id'],
                'title'       => $row['title'],
                'category'    => $row['category'],
                'risk_level'  => $row['risk_level'],
                'description' => $row['description']
            ]
        ];
    }

    echo json_encode([
        'type'     => 'FeatureCollection',
        'features' => $features
    ], JSON_UNESCAPED_UNICODE);
} catch (Exception $e) {
    error_log('GeoRisk-Navigator query error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Failed to load spatial features.']);
}
?>