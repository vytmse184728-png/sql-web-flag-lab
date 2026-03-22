<?php
declare(strict_types=1);

function build_url(array $overrides = []): string {
    $merged = array_merge($_GET, $overrides);
    foreach ($merged as $k => $v) {
        if ($v === '' || $v === null) unset($merged[$k]);
    }
    return '/?' . http_build_query($merged);
}

function truncate(string $s, int $max): string {
    $s = trim(preg_replace("/\s+/", " ", $s));
    if ($s === "") return "";
    if (function_exists("mb_strlen") && function_exists("mb_substr")) {
        if (mb_strlen($s, "UTF-8") <= $max) return $s;
        return mb_substr($s, 0, $max - 1, "UTF-8") . "…";
    }
    if (strlen($s) <= $max) return $s;
    return substr($s, 0, $max - 1) . "…";
}

require_once __DIR__ . '/../lib/db.php';
$pdo = db();

$q = $_GET['q'] ?? '';
$sort = $_GET['sort'] ?? 'new';
$page = max(1, (int)($_GET['page'] ?? 1));
$limit = 12;
$offset = ($page - 1) * $limit;

try {
    if ($q !== '') {
        $whereSql = "WHERE name LIKE '%$q%' OR description LIKE '%$q%'";
        $query = "SELECT id, name, price, description FROM products $whereSql LIMIT $limit OFFSET $offset";
        $products = $pdo->query($query)->fetchAll();
        $total = count($products); 
    } else {
        $products = $pdo->query("SELECT id, name, price, description FROM products LIMIT $limit OFFSET $offset")->fetchAll();
        $total = (int)$pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
    }
    $totalPages = max(1, (int)ceil($total / $limit));
} catch (Throwable $e) {
    die("<pre style='color:red'>SQL ERROR: " . htmlspecialchars($e->getMessage()) . "</pre>");
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>SQL App — Product Catalog</title>
  <link rel="stylesheet" href="/style.css">
</head>
<body>
<header class="container header">
  <div>
    <h1>SQL App</h1>
    <div class="muted">Product catalog (safe queries)</div>
  </div>
  <nav class="nav">
    <a class="pill" href="/">Catalog</a>
    <a class="pill" href="/add.php">Add product</a>
    <a class="pill" href="/api/products.php">API</a>
  </nav>
</header>

<main class="container">
  <section class="card">
    <form class="row" method="get" action="/">
      <input class="grow" name="q" value="<?= e($q) ?>" placeholder="Search name/description...">

      <select name="sort">
        <option value="new" <?= $sort==='new'?'selected':'' ?>>Newest</option>
        <option value="price_asc" <?= $sort==='price_asc'?'selected':'' ?>>Price ↑</option>
        <option value="price_desc" <?= $sort==='price_desc'?'selected':'' ?>>Price ↓</option>
        <option value="name" <?= $sort==='name'?'selected':'' ?>>Name A→Z</option>
      </select>

      <select name="limit">
        <?php foreach ([12,24,36,48,60] as $n): ?>
          <option value="<?= $n ?>" <?= $limit===$n?'selected':'' ?>><?= $n ?>/page</option>
        <?php endforeach; ?>
      </select>

      <button>Search</button>
      <?php if ($q !== ''): ?><a class="muted" href="/">Clear</a><?php endif; ?>
    </form>

    <div class="row spaced">
      <div class="muted"><?= number_format($total) ?> results</div>
      <div class="muted">Page <?= $page ?> / <?= $totalPages ?></div>
    </div>
  </section>

  <section class="card">
    <div class="grid">
      <?php foreach ($products as $p): ?>
        <article class="product">
          <h3><a href="/product.php?id=<?= (int)$p['id'] ?>"><?= e((string)$p['name']) ?></a></h3>
          <div class="price"><?= number_format((int)$p['price']) ?> VND</div>
          <p><?= e(truncate((string)$p['description'], 140)) ?></p>
        </article>
      <?php endforeach; ?>
      <?php if (count($products) === 0): ?>
        <div class="muted">No matching products.</div>
      <?php endif; ?>
    </div>
  </section>

  <section class="card">
    <div class="row pagination">
      <a class="pill <?= $page<=1?'disabled':'' ?>" href="<?= $page<=1?'#':e(build_url(['page'=>1])) ?>">« First</a>
      <a class="pill <?= $page<=1?'disabled':'' ?>" href="<?= $page<=1?'#':e(build_url(['page'=>$page-1])) ?>">‹ Prev</a>
      <a class="pill <?= $page>=$totalPages?'disabled':'' ?>" href="<?= $page>=$totalPages?'#':e(build_url(['page'=>$page+1])) ?>">Next ›</a>
      <a class="pill <?= $page>=$totalPages?'disabled':'' ?>" href="<?= $page>=$totalPages?'#':e(build_url(['page'=>$totalPages])) ?>">Last »</a>
    </div>
  </section>
</main>
</body>
</html>
