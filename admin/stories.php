<?php include '_header.php';
if (isset($_GET['delete'])) {
    $stmt = db()->prepare("DELETE FROM stories WHERE id=?");
    $stmt->execute([(int)$_GET['delete']]);
    header('Location: stories.php'); exit;
}
$stories = db()->query("SELECT * FROM stories ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<h1>Histórias</h1><p><a class="admin-btn" href="story_edit.php">+ Criar nova história</a></p>
<div class="admin-card"><table class="table"><tr><th>Título</th><th>Status</th><th>Destaque</th><th>Ações</th></tr>
<?php foreach($stories as $s): ?><tr><td><?= e($s['title']) ?></td><td><?= e($s['status']) ?></td><td><?= $s['featured']?'Sim':'Não' ?></td><td><a href="story_edit.php?id=<?= (int)$s['id'] ?>">Editar</a> | <a onclick="return confirm('Excluir esta história?')" href="?delete=<?= (int)$s['id'] ?>">Excluir</a></td></tr><?php endforeach; ?>
</table></div><?php include '_footer.php'; ?>
