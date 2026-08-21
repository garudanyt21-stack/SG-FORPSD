<?php
require __DIR__ . '/config.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = db()->prepare("SELECT * FROM files WHERE id=? AND status='published'");
$stmt->execute([$id]);
$file = $stmt->fetch();

if (!$file || !is_file($file['file_path'])) {
    http_response_code(404);
    exit('File unavailable.');
}

$pdo = db();
$pdo->prepare("UPDATE files SET downloads=downloads+1 WHERE id=?")->execute([$id]);
$pdo->prepare("INSERT INTO downloads(file_id,user_id,ip_address) VALUES(?,?,?)")
    ->execute([$id, $_SESSION['user_id'] ?? null, $_SERVER['REMOTE_ADDR'] ?? null]);

$path = $file['file_path'];
$downloadName = basename($file['file_name']);
header('Content-Type: application/octet-stream');
header('Content-Length: ' . filesize($path));
header('Content-Disposition: attachment; filename="' . str_replace('"', '', $downloadName) . '"');
header('X-Content-Type-Options: nosniff');
readfile($path);
exit;
