<?php
declare(strict_types=1);
require_once __DIR__ . '/../../lib/db.php';

header('Content-Type: application/json; charset=utf-8');

$pdo = db();
$q = trim((string)($_GET['q'] ?? ''));
$limit = (int)($_GET['limit'] ?? 50);
$limit = ($limit >= 1 && $limit <= 200) ? $limit : 50;

$whereSql = '';
$params = [];
if ($q !== '') {
  $whereSql = 'WHERE name LIKE :q OR description LIKE :q';
  $params[':q'] = '%' . $q . '%';
}

$stmt = $pdo->prepare(
  "SELECT id, name, price, description\n   FROM products\n   $whereSql\n   ORDER BY id DESC\n   LIMIT :limit"
);
foreach ($params as $k => $v) {
  $stmt->bindValue($k, $v, PDO::PARAM_STR);
}
$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->execute();

echo json_encode([
  'ok' => true,
  'query' => $q,
  'limit' => $limit,
  'items' => $stmt->fetchAll(),
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
