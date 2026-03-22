<?php
declare(strict_types=1);
require_once __DIR__ . '/../lib/db.php';

$pdo = db();
$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare('SELECT id, name, price, description FROM products WHERE id = :id');
$stmt->execute([':id' => $id]);
$product = $stmt->fetch();

http_response_code($product ? 200 : 404);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $product ? e((string)$product['name']) : 'Not found' ?></title>
  <link rel="stylesheet" href="/style.css">
</head>
<body>
<header class="container header">
  <div>
    <h1><a href="/">SQL App</a></h1>
    <div class="muted">Product details</div>
  </div>
  <nav class="nav">
    <a class="pill" href="/">Catalog</a>
    <a class="pill" href="/add.php">Add product</a>
    <a class="pill" href="/api/products.php">API</a>
  </nav>
</header>

<main class="container">
  <section class="card">
    <?php if (!$product): ?>
      <h2>Not found</h2>
      <p class="muted">No product with that id.</p>
      <a class="pill" href="/">Back</a>
    <?php else: ?>
      <h2><?= e((string)$product['name']) ?></h2>
      <div class="price"><?= number_format((int)$product['price']) ?> VND</div>
      <p><?= nl2br(e((string)$product['description'])) ?></p>
    <?php endif; ?>
  </section>
</main>
</body>
</html>
