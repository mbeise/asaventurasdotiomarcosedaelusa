<?php include '_header.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$story = ['title'=>'','summary'=>'','content'=>'','cover_image'=>'','status'=>'draft','featured'=>0];
if ($id) {
    $stmt = db()->prepare("SELECT * FROM stories WHERE id=?");
    $stmt->execute([$id]);
    $story = $stmt->fetch(PDO::FETCH_ASSOC) ?: $story;
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $title = trim($_POST['title'] ?? '');
        if ($title === '') throw new RuntimeException('Informe o título.');
        $summary = trim($_POST['summary'] ?? '');
        $content = trim($_POST['content'] ?? '');
        $status = $_POST['status'] === 'published' ? 'published' : 'draft';
        $featured = !empty($_POST['featured']) ? 1 : 0;
        $image = upload_image('cover') ?: ($story['cover_image'] ?? null);
        if ($id) {
            $slug = unique_slug($title, $id);
            $stmt = db()->prepare("UPDATE stories SET title=?,slug=?,summary=?,content=?,cover_image=?,status=?,featured=?,updated_at=CURRENT_TIMESTAMP WHERE id=?");
            $stmt->execute([$title,$slug,$summary,$content,$image,$status,$featured,$id]);
        } else {
            $slug = unique_slug($title);
            $stmt = db()->prepare("INSERT INTO stories(title,slug,summary,content,cover_image,status,featured) VALUES(?,?,?,?,?,?,?)");
            $stmt->execute([$title,$slug,$summary,$content,$image,$status,$featured]);
        }
        header('Location: stories.php'); exit;
    } catch(Throwable $e) { $error = $e->getMessage(); }
}
?>
<h1><?= $id ? 'Editar história' : 'Nova história' ?></h1>
<?php if($error): ?><div class="admin-card" style="color:#d92d20"><?= e($error) ?></div><?php endif; ?>
<div class="admin-card"><form method="post" enctype="multipart/form-data">
<label>Título</label><input name="title" required value="<?= e($story['title']) ?>">
<label>Resumo</label><textarea name="summary" rows="3"><?= e($story['summary']) ?></textarea>
<label>Texto da história</label><textarea name="content" rows="10"><?= e($story['content']) ?></textarea>
<label>Capa da história</label><input type="file" name="cover" accept="image/*">
<?php if(!empty($story['cover_image'])): ?><p><img src="../<?= e(image_url($story['cover_image'])) ?>" style="max-width:220px;border-radius:12px"></p><?php endif; ?>
<label>Status</label><select name="status"><option value="draft" <?= $story['status']==='draft'?'selected':'' ?>>Rascunho</option><option value="published" <?= $story['status']==='published'?'selected':'' ?>>Publicado</option></select>
<label><input type="checkbox" name="featured" value="1" style="width:auto" <?= $story['featured']?'checked':'' ?>> Destacar na página inicial</label><br><br>
<button>Salvar história</button> <a class="admin-btn danger" href="stories.php">Cancelar</a>
</form></div><?php include '_footer.php'; ?>
