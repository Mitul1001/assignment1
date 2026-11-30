<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/database.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate');
$stmt = $pdo->query("SELECT p.id, p.file_name, v.name AS visitor_name FROM photos p JOIN visitors v ON v.id = p.visitor_id WHERE p.status = 'approved' ORDER BY p.approved_at DESC, p.id DESC");
$slides = [];
foreach ($stmt->fetchAll() as $row) {
    $slides[] = [
        'id' => (int)$row['id'],
        'url' => 'uploads/' . rawurlencode($row['file_name']),
        'name' => $row['visitor_name']
    ];
}
echo json_encode(['slides' => $slides], JSON_UNESCAPED_SLASHES);
