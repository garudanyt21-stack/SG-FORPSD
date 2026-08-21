<?php
require __DIR__ . '/config.php';
$slug = trim($_GET['slug'] ?? '');
$pdo = db();
$stmt = $pdo->prepare("SELECT * FROM categories WHERE slug=?");
$stmt->execute([$slug]);
$category = $stmt->fetch();
if (!$category) { http_response_code(404); exit('Category not found.'); }

$stmt = $pdo->prepare("SELECT f.*, c.name category_name FROM files f LEFT JOIN categories c ON c.id=f.category_id WHERE f.status='published' AND f.category_id=? ORDER BY f.created_at DESC");
$stmt->execute([$category['id']]);
$files = $stmt->fetchAll();
include __DIR__ . '/includes/header.php';
?>
<main class="container page">
    <div class="page-title"><span class="eyebrow">CATEGORY</span><h1><?= e($category['name']) ?></h1></div>
    <div class="file-grid"><?php foreach ($files as $file) include __DIR__ . '/includes/file-card.php'; ?></div>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
