<?php
require_once __DIR__ . '/includes/functions.php';
$pdo = db();
$stories = $pdo->query("SELECT * FROM stories WHERE status='published' ORDER BY featured DESC, created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
$characters = $pdo->query("SELECT * FROM characters ORDER BY sort_order, name")->fetchAll(PDO::FETCH_ASSOC);
$gallery = $pdo->query("SELECT * FROM gallery ORDER BY created_at DESC LIMIT 8")->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html><html lang="pt-BR"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e(setting('site_title')) ?></title><link rel="stylesheet" href="assets/css/style.css">
<style>:root{--primary:<?= e(setting('primary_color','#ff8c00')) ?>;--secondary:<?= e(setting('secondary_color','#075aa5')) ?>}</style>
</head><body>
<div class="topbar">⭐ <?= e(setting('site_subtitle')) ?></div>
<header class="hero"><div class="hero-inner"><div>
<div class="logo-box"><h1><?= e(setting('site_title')) ?></h1></div>
<p class="subtitle"><?= e(setting('hero_text')) ?></p><br>
<a class="btn" href="#historias">📖 Ler histórias</a><a class="btn" href="#personagens">👥 Personagens</a><a class="btn" href="#galeria">🖼️ Galeria</a>
</div><div class="characters">
<?php foreach(array_slice($characters,0,2) as $c): if($c['image']): ?><div class="cutout"><img src="<?= e(image_url($c['image'])) ?>" alt="<?= e($c['name']) ?>"></div><?php endif; endforeach; ?>
</div></div></header>
<nav><div><a href="index.php">🏠 Início</a><a href="#historias">📖 Histórias</a><a href="#personagens">👥 Personagens</a><a href="#galeria">🖼️ Galeria</a><a href="admin/">🔐 Admin</a></div></nav>
<main class="wrap">
<section id="historias"><h2 class="section-title">Histórias em quadrinhos</h2><div class="grid">
<?php if(!$stories): ?><div class="panel">Nenhuma história publicada ainda.</div><?php endif; ?>
<?php foreach($stories as $s): ?><article class="card">
<div class="card-img"><?php if($s['cover_image']): ?><img src="<?= e(image_url($s['cover_image'])) ?>" alt="<?= e($s['title']) ?>"><?php else: ?>📚<?php endif; ?></div>
<div class="card-body"><?php if($s['featured']): ?><span class="badge">Destaque</span><?php endif; ?><h3><?= e($s['title']) ?></h3><p><?= e($s['summary']) ?></p><a class="btn" href="story.php?slug=<?= e($s['slug']) ?>">Ler história</a></div>
</article><?php endforeach; ?>
</div></section>
<section id="personagens"><h2 class="section-title">Personagens</h2><div class="grid">
<?php foreach($characters as $c): ?><div class="panel person"><?php if($c['image']): ?><img class="avatar" src="<?= e(image_url($c['image'])) ?>" alt="<?= e($c['name']) ?>"><?php endif; ?><div><h3><?= e($c['name']) ?></h3><p><?= e($c['description']) ?></p></div></div><?php endforeach; ?>
</div></section>
<section id="galeria"><h2 class="section-title">Galeria</h2><div class="gallery">
<?php foreach($gallery as $g): ?><img src="<?= e(image_url($g['image'])) ?>" alt="<?= e($g['title']) ?>"><?php endforeach; ?>
<?php if(!$gallery): ?><div class="panel">Adicione imagens pelo painel administrativo.</div><?php endif; ?>
</div></section>
</main><footer><strong><?= e(setting('site_title')) ?></strong><br><a class="admin-link" href="admin/">Área do administrador</a></footer>
</body></html>
