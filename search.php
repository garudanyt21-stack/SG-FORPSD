<?php
require __DIR__ . '/config.php';
$q = trim($_GET['q'] ?? '');
$pdo = db();

if ($q !== '') {
    $stmt = $pdo->prepare("SELECT f.*, c.name category_name FROM files f LEFT JOIN categories c ON c.id=f.category_id
        WHERE f.status='published' AND (f.title LIKE ? OR f.description LIKE ? OR f.tags LIKE ?)
        ORDER BY f.created_at DESC");
    $like = '%' . $q . '%';
    $stmt->execute([$like, $like, $like]);
} else {
    $stmt = $pdo->query("SELECT f.*, c.name category_name FROM files f LEFT JOIN categories c ON c.id=f.category_id WHERE f.status='published' ORDER BY f.created_at DESC");
}
$files = $stmt->fetchAll();
include __DIR__ . '/includes/header.php';
?>
<main class="container page">
    <div class="page-title"><span class="eyebrow">SEARCH</span><h1><?= $q ? 'Results for “' . e($q) . '”' : 'All PSD Files' ?></h1></div>
    <form class="search-bar" action="search.php" method="get">
        <input type="search" name="q" value="<?= e($q) ?>" placeholder="Search files...">
        <button>Search</button>
    </form>
    <div class="file-grid"><?php if ($files): foreach ($files as $file) include __DIR__ . '/includes/file-card.php'; else: ?><div class="empty">No PSD files found.</div><?php endif; ?></div>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
