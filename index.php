<?php
require __DIR__ . '/config.php';

$pdo = db();
$featured = $pdo->query("SELECT f.*, c.name category_name FROM files f LEFT JOIN categories c ON c.id=f.category_id WHERE f.status='published' AND f.is_featured=1 ORDER BY f.created_at DESC LIMIT 8")->fetchAll();
$latest = $pdo->query("SELECT f.*, c.name category_name FROM files f LEFT JOIN categories c ON c.id=f.category_id WHERE f.status='published' ORDER BY f.created_at DESC LIMIT 12")->fetchAll();
$categories = $pdo->query("SELECT c.*, COUNT(f.id) file_count FROM categories c LEFT JOIN files f ON f.category_id=c.id AND f.status='published' GROUP BY c.id ORDER BY c.name")->fetchAll();
include __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <div class="container hero-inner">
        <span class="eyebrow">CREATIVE RESOURCE LIBRARY</span>
        <h1>Find the perfect <span>PSD</span> for your next design.</h1>
        <p><?= e(setting('site_tagline', 'Premium PSD Files & Creative Resources')) ?></p>
        <form class="hero-search" action="search.php" method="get">
            <input type="search" name="q" placeholder="Search PSD files, posters, templates..." required>
            <button type="submit">Search</button>
        </form>
    </div>
</section>

<main class="container">
    <section class="section">
        <div class="section-head">
            <div><span class="eyebrow">BROWSE</span><h2>Categories</h2></div>
    </div>
        <div class="category-grid">
            <?php foreach ($categories as $cat): ?>
                <a class="category-card" href="category.php?slug=<?= e($cat['slug']) ?>">
                    <strong><?= e($cat['name']) ?></strong>
                    <span><?= (int)$cat['file_count'] ?> files</span>
                </a>
            <?php endforeach; ?>
        </div>
    </section>

    <?php if ($featured): ?>
    <section class="section">
        <div class="section-head"><div><span class="eyebrow">EDITOR'S PICKS</span><h2>Featured PSDs</h2></div><a href="search.php?q=">View all →</a></div>
        <div class="file-grid"><?php foreach ($featured as $file) include __DIR__ . '/includes/file-card.php'; ?></div>
    </section>
    <?php endif; ?>

    <section class="section">
        <div class="section-head"><div><span class="eyebrow">NEW ARRIVALS</span><h2>Latest PSD Files</h2></div><a href="search.php?q=">View all →</a></div>
        <div class="file-grid"><?php foreach ($latest as $file) include __DIR__ . '/includes/file-card.php'; ?></div>
    </section>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
