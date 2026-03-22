<?php
declare(strict_types=1);
require_once __DIR__ . '/../lib/db.php';

$pdo = db();

$errors = [];
$name = '';
$price = '';
$description = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim((string)($_POST['name'] ?? ''));
  $price = trim((string)($_POST['price'] ?? ''));
  $description = trim((string)($_POST['description'] ?? ''));

  if ($name === '' || strlen($name) > 255) {
    $errors[] = 'Name is required (max 255 chars).';
  }
  if ($price === '' || !ctype_digit($price) || (int)$price < 0) {
    $errors[] = 'Price must be a non-negative integer.';
  }
  if (strlen($description) > 5000) {
    $errors[] = 'Description is too long (max 5000 chars).';
  }

  if (!$errors) {
    $stmt = $pdo->prepare('INSERT INTO products (name, price, description) VALUES (:n, :p, :d)');
    $stmt->execute([
      ':n' => $name,
      ':p' => (int)$price,
      ':d' => $description,
    ]);
    $newId = (int)$pdo->lastInsertId();
    header('Location: /product.php?id=' . $newId);
    exit;
  }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Add product</title>
  <link rel="stylesheet" href="/style.css">
</head>
<body>
<header class="container header">
  <div>
    <h1><a href="/">SQL App</a></h1>
    <div class="muted">Add a product (safe insert)</div>
  </div>
  <nav class="nav">
    <a class="pill" href="/">Catalog</a>
    <a class="pill" href="/add.php">Add product</a>
    <a class="pill" href="/api/products.php">API</a>
  </nav>
</header>

<main class="container">
  <section class="card">
    <h2>Add product</h2>

    <?php if ($errors): ?>
      <div class="error">
        <strong>Fix the following:</strong>
        <ul>
          <?php foreach ($errors as $e): ?><li><?= e($e) ?></li><?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form method="post" class="form">
      <label>
        Name
        <input name="name" value="<?= e($name) ?>" maxlength="255" required>
      </label>

      <label>
        Price (VND)
        <input name="price" value="<?= e($price) ?>" inputmode="numeric" pattern="\d+" required>
      </label>

      <label>
        Description
        <textarea name="description" rows="5" maxlength="5000"><?= e($description) ?></textarea>
      </label>

      <div class="row">
        <button type="submit">Create</button>
        <a class="pill" href="/">Cancel</a>
      </div>
    </form>
  </section>
</main>
</body>
</html>
