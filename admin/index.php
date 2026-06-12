<?php include '_header.php';
$counts = [
 'Histórias' => db()->query("SELECT COUNT(*) FROM stories")->fetchColumn(),
 'Publicadas' => db()->query("SELECT COUNT(*) FROM stories WHERE status='published'")->fetchColumn(),
 'Personagens' => db()->query("SELECT COUNT(*) FROM characters")->fetchColumn(),
 'Galeria' => db()->query("SELECT COUNT(*) FROM gallery")->fetchColumn()
];
?>
<h1>Painel Administrativo</h1><div class="grid">
<?php foreach($counts as $label=>$count): ?><div class="admin-card"><h2><?= e($count) ?></h2><p><?= e($label) ?></p></div><?php endforeach; ?>
</div><div class="admin-card"><h2>Ações rápidas</h2><a class="admin-btn" href="story_edit.php">+ Nova história</a> <a class="admin-btn success" href="gallery.php">+ Enviar imagem</a></div>
<?php include '_footer.php'; ?>
