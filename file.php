<?php
require __DIR__ . '/config.php';
$slug = trim($_GET['slug'] ?? '');
$stmt = db()->prepare("SELECT f.*, c.name category_name FROM files f LEFT JOIN categories c ON c.id=f.category_id WHERE f.slug=? AND f.status='published'");
$stmt->execute([$slug]);
$file = $stmt->fetch();
if (!$file) { http_response_code(404); exit('File not found.'); }

include __DIR__ . '/includes/header.php';
?>
<main class="container page">
    <div class="detail">
        <div class="detail-preview">
            <?php if ($file['preview_path']): ?>
                <img src="<?= e($file['preview_path']) ?>" alt="<?= e($file['title']) ?>">
            <?php else: ?><div class="preview-placeholder">PSD</div><?php endif; ?>
        </div>
        <div class="detail-info">
            <span class="badge"><?= $file['is_premium'] ? 'PREMIUM' : 'FREE' ?></span>
            <h1><?= e($file['title']) ?></h1>
            <p class="muted"><?= e($file['category_name'] ?? 'Uncategorized') ?> · <?= number_format((float)$file['file_size']/1048576, 2) ?> MB · <?= (int)$file['downloads'] ?> downloads</p>
            <p><?= nl2br(e($file['description'] ?? '')) ?></p>
            <?php if ($file['width'] && $file['height']): ?><p><strong>Dimensions:</strong> <?= (int)$file['width'] ?> × <?= (int)$file['height'] ?> px</p><?php endif; ?>
            <?php if ($file['tags']): ?><p><strong>Tags:</strong> <?= e($file['tags']) ?></p><?php endif; ?>
            <a class="button large" href="download.php?id=<?= (int)$file['id'] ?>">Download PSD</a>
        </div>
    </div>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
