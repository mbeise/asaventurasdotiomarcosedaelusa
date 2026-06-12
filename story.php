<?php
require_once __DIR__ . '/includes/functions.php';
$slug = $_GET['slug'] ?? '';
$stmt = db()->prepare("SELECT * FROM stories WHERE slug = ? AND status='published'");
$stmt->execute([$slug]);
$story = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$story) { http_response_code(404); die('História não encontrada.'); }
?>
<!doctype html><html lang="pt-BR"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($story['title']) ?> - <?= e(setting('site_title')) ?></title><link rel="stylesheet" href="assets/css/style.css"></head>
<body><nav><div><a href="index.php">← Voltar para o início</a></div></nav>
<main class="wrap story-page"><h1 class="section-title"><?= e($story['title']) ?></h1>
<?php if($story['cover_image']): ?><img class="story-cover" src="<?= e(image_url($story['cover_image'])) ?>" alt="<?= e($story['title']) ?>"><?php endif; ?>
<div class="panel"><p><strong><?= e($story['summary']) ?></strong></p><div><?= nl2br(e($story['content'])) ?></div></div>
</main><footer><?= e(setting('site_title')) ?></footer></body></html>
