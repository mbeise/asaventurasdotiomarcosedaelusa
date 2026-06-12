<?php include '_header.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $sort = (int)($_POST['sort_order'] ?? 0);
    $old = '';
    if ($id) {
        $stmt = db()->prepare("SELECT image FROM characters WHERE id=?"); $stmt->execute([$id]); $old = $stmt->fetchColumn();
    }
    $image = upload_image('image') ?: $old;
    if ($id) {
        $stmt = db()->prepare("UPDATE characters SET name=?,description=?,image=?,sort_order=? WHERE id=?");
        $stmt->execute([$name,$description,$image,$sort,$id]);
    } else {
        $stmt = db()->prepare("INSERT INTO characters(name,description,image,sort_order) VALUES(?,?,?,?)");
        $stmt->execute([$name,$description,$image,$sort]);
    }
    header('Location: characters.php'); exit;
}
if (isset($_GET['delete'])) { db()->prepare("DELETE FROM characters WHERE id=?")->execute([(int)$_GET['delete']]); header('Location: characters.php'); exit; }
$chars = db()->query("SELECT * FROM characters ORDER BY sort_order,name")->fetchAll(PDO::FETCH_ASSOC);
$edit = null; if(isset($_GET['edit'])) { $stmt=db()->prepare("SELECT * FROM characters WHERE id=?"); $stmt->execute([(int)$_GET['edit']]); $edit=$stmt->fetch(PDO::FETCH_ASSOC); }
?>
<h1>Personagens</h1><div class="grid"><div class="admin-card"><h2><?= $edit?'Editar':'Novo' ?> personagem</h2>
<form method="post" enctype="multipart/form-data"><input type="hidden" name="id" value="<?= e($edit['id'] ?? '') ?>">
<label>Nome</label><input name="name" required value="<?= e($edit['name'] ?? '') ?>">
<label>Descrição</label><textarea name="description" rows="5"><?= e($edit['description'] ?? '') ?></textarea>
<label>Ordem</label><input name="sort_order" type="number" value="<?= e($edit['sort_order'] ?? 0) ?>">
<label>Imagem</label><input type="file" name="image" accept="image/*"><button>Salvar personagem</button></form></div>
<div class="admin-card"><h2>Lista</h2><?php foreach($chars as $c): ?><p><?php if($c['image']): ?><img class="avatar" src="../<?= e(image_url($c['image'])) ?>"><?php endif; ?> <strong><?= e($c['name']) ?></strong><br><a href="?edit=<?= (int)$c['id'] ?>">Editar</a> | <a onclick="return confirm('Excluir?')" href="?delete=<?= (int)$c['id'] ?>">Excluir</a></p><?php endforeach; ?></div></div>
<?php include '_footer.php'; ?>
