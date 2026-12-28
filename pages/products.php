<?php
// pages/products.php - danh sách sản phẩm & bộ lọc
require_once '../config/db.php';

function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function param($k) { return isset($_GET[$k]) && is_string($_GET[$k]) ? trim($_GET[$k]) : ''; }

$f = [];
foreach (['q','cat','name','author','year_from','year_to','lang','price_min','price_max','stock','sort'] as $k) $f[$k] = param($k);

$where = ['p.is_active = 1'];
$args = [];
// Tìm theo chữ (mỗi dấu ? dùng prepared statement để chống SQL Injection)
$like = fn($s) => '%' . addcslashes($s, '%_\\') . '%';
if ($f['q'] !== '') {
    $where[] = '(p.name LIKE ? OR p.author LIKE ? OR p.code LIKE ? OR p.isbn LIKE ?)';
    array_push($args, $like($f['q']), $like($f['q']), $like($f['q']), $like($f['q']));
}
if ($f['name'] !== '')   { $where[] = 'p.name LIKE ?';   $args[] = $like($f['name']); }
if ($f['author'] !== '') { $where[] = 'p.author LIKE ?'; $args[] = $like($f['author']); }
if ($f['cat'] !== '')    { $where[] = '(c.slug = ? OR parent.slug = ?)'; array_push($args, $f['cat'], $f['cat']); }
if ($f['lang'] !== '')   { $where[] = 'p.language = ?';  $args[] = $f['lang']; }
foreach (['year_from' => 'p.publish_year >= ?', 'year_to' => 'p.publish_year <= ?',
          'price_min' => 'p.price >= ?', 'price_max' => 'p.price <= ?'] as $k => $cond) {
    if (ctype_digit($f[$k])) { $where[] = $cond; $args[] = (int)$f[$k]; }
}
if ($f['stock'] === '1') $where[] = 'COALESCE(s.stock,0) > 0';

// Sắp xếp: chỉ nhận giá trị trong danh sách cho phép
$sorts = [
    ''           => ['Mặc định',       'p.id'],
    'name'       => ['Tên A → Z',      'p.name, p.id'],
    'author'     => ['Tác giả A → Z',  'p.author, p.name, p.id'],
    'price_asc'  => ['Giá thấp → cao', 'p.price, p.id'],
    'price_desc' => ['Giá cao → thấp', 'p.price DESC, p.id'],
    'year_desc'  => ['Năm mới nhất',   'p.publish_year DESC, p.id'],
    'year_asc'   => ['Năm cũ nhất',    'p.publish_year IS NULL, p.publish_year, p.id'],
];
$sort = isset($sorts[$f['sort']]) ? $f['sort'] : '';

$from = 'FROM products p
  JOIN categories c ON c.id = p.category_id
  LEFT JOIN categories parent ON parent.id = c.parent_id
  LEFT JOIN v_stock s ON s.product_id = p.id
  WHERE ' . implode(' AND ', $where);

$st = $pdo->prepare("SELECT COUNT(*) $from");
$st->execute($args);
$total = (int)$st->fetchColumn();

$perPage = 24;
$pages = max(1, (int)ceil($total / $perPage));
$page = min($pages, max(1, (int)param('page')));
$offset = ($page - 1) * $perPage;

$st = $pdo->prepare("SELECT p.*, c.name AS cat_name, COALESCE(s.stock,0) AS stock $from ORDER BY {$sorts[$sort][1]} LIMIT $perPage OFFSET $offset");
$st->execute($args);
$products = $st->fetchAll();

$cats    = $pdo->query('SELECT slug, name, parent_id FROM categories ORDER BY COALESCE(parent_id,id), parent_id IS NOT NULL, id')->fetchAll();
$authors = $pdo->query('SELECT DISTINCT author FROM products ORDER BY author')->fetchAll(PDO::FETCH_COLUMN);
$langs   = $pdo->query('SELECT DISTINCT language FROM products WHERE language IS NOT NULL ORDER BY language')->fetchAll(PDO::FETCH_COLUMN);

// Ảnh tự nhận theo mã sản phẩm: assets/images/products/SP001.jpg
function productImage($code) {
    foreach (['jpg','jpeg','png','webp','JPG','PNG'] as $ext) {
        $file = "assets/images/products/$code.$ext";
        if (is_file(__DIR__ . "/../$file")) return "../$file?v=" . filemtime(__DIR__ . "/../$file");
    }
    return null;
}

$pageTitle = 'Sản phẩm – StudyMate';
$rootPath = '../';
$activePage = 'products';
require_once '../includes/header.php';
?>
<link rel="stylesheet" href="../assets/css/products.css">
<div class="container section">
  <h1 class="section-title">Danh sách sản phẩm</h1>
  <div class="shop">
    <form class="filter" method="get">
      <?php if ($f['q'] !== ''): ?><input type="hidden" name="q" value="<?= e($f['q']) ?>"><?php endif; ?>
      <label>Tên sách / sản phẩm<input name="name" value="<?= e($f['name']) ?>"></label>
      <label>Tác giả / thương hiệu<input name="author" list="authors" value="<?= e($f['author']) ?>"></label>
      <datalist id="authors"><?php foreach ($authors as $a): ?><option value="<?= e($a) ?>"><?php endforeach; ?></datalist>
      <label>Danh mục<select name="cat">
        <option value="">Tất cả</option>
        <?php foreach ($cats as $c): ?>
          <option value="<?= e($c['slug']) ?>" <?= $f['cat'] === $c['slug'] ? 'selected' : '' ?>><?= $c['parent_id'] ? '— ' : '' ?><?= e($c['name']) ?></option>
        <?php endforeach; ?>
      </select></label>
      <fieldset><legend>Năm xuất bản lần đầu</legend>
        <input type="number" name="year_from" placeholder="Từ" aria-label="Từ năm" value="<?= e($f['year_from']) ?>">
        <input type="number" name="year_to" placeholder="Đến" aria-label="Đến năm" value="<?= e($f['year_to']) ?>">
      </fieldset>
      <fieldset><legend>Giá (đồng)</legend>
        <input type="number" min="0" name="price_min" placeholder="Từ" aria-label="Giá từ" value="<?= e($f['price_min']) ?>">
        <input type="number" min="0" name="price_max" placeholder="Đến" aria-label="Giá đến" value="<?= e($f['price_max']) ?>">
      </fieldset>
      <label>Ngôn ngữ<select name="lang">
        <option value="">Tất cả</option>
        <?php foreach ($langs as $l): ?><option <?= $f['lang'] === $l ? 'selected' : '' ?>><?= e($l) ?></option><?php endforeach; ?>
      </select></label>
      <label>Sắp xếp<select name="sort">
        <?php foreach ($sorts as $k => $s): ?><option value="<?= e($k) ?>" <?= $sort === $k ? 'selected' : '' ?>><?= e($s[0]) ?></option><?php endforeach; ?>
      </select></label>
      <label class="check"><input type="checkbox" name="stock" value="1" <?= $f['stock'] === '1' ? 'checked' : '' ?>> Chỉ hàng còn trong kho</label>
      <button class="btn btn-primary">Lọc sản phẩm</button>
      <a class="btn btn-outline" href="products.php">Xóa bộ lọc</a>
    </form>

    <div>
      <p class="count"><?= $total ?> sản phẩm<?= $f['q'] !== '' ? ' cho “' . e($f['q']) . '”' : '' ?></p>
      <?php if (!$products): ?><p>Không có sản phẩm phù hợp. Hãy bớt điều kiện lọc hoặc bấm “Xóa bộ lọc”.</p><?php endif; ?>
      <div class="product-grid">
        <?php foreach ($products as $p): $img = productImage($p['code']); ?>
          <article class="product">
            <div class="cover">
              <?php if ($img): ?><img src="<?= e($img) ?>" alt="<?= e($p['name']) ?>" loading="lazy">
              <?php else: ?><span><?= e($p['name']) ?><small><?= e($p['code']) ?></small></span><?php endif; ?>
            </div>
            <h2><?= e($p['name']) ?></h2>
            <p><?= e($p['author']) ?><?= $p['publish_year'] ? ', ' . (int)$p['publish_year'] : '' ?></p>
            <p><?= e($p['cat_name']) ?></p>
            <strong><?= number_format($p['price'], 0, ',', '.') ?>đ</strong>
            <p><?= $p['stock'] > 0 ? 'Còn ' . (int)$p['stock'] : 'Hết hàng' ?></p>
          </article>
        <?php endforeach; ?>
      </div>
      <?php if ($pages > 1): ?>
        <nav class="pager" aria-label="Phân trang">
          <?php for ($i = 1; $i <= $pages; $i++): ?>
            <a class="<?= $i === $page ? 'current' : '' ?>" href="?<?= e(http_build_query(array_filter($f, 'strlen') + ['page' => $i])) ?>"><?= $i ?></a>
          <?php endfor; ?>
        </nav>
      <?php endif; ?>
    </div>
  </div>
</div>
<?php require_once '../includes/footer.php'; ?>
