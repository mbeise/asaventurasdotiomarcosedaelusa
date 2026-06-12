<?php include '_header.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $image = upload_image('image');
    if ($image) {
        $stmt = db()->prepare("INSERT INTO gallery(title,image,category) VALUES(?,?,?)");
        $stmt->execute([trim($_POST['title'] ?? ''), $image, trim($_POST['category'] ?? '')]);
    }
    header('Location: gallery.php'); exit;
}
if (isset($_GET['delete'])) { db()->prepare("DELETE FROM gallery WHERE id=?")->execute([(int)$_GET['delete']]); header('Location: gallery.php'); exit; }
$items = db()->query("SELECT * FROM gallery ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<h1>Galeria</h1><div class="admin-card"><h2>Enviar nova imagem</h2><form method="post" enctype="multipart/form-data"><label>Título</label><input name="title"><label>Categoria</label><input name="category" placeholder="Família, festas, viagens..."><label>Imagem</label><input type="file" name="image" accept="image/*" required><button>Enviar imagem</button></form></div>
<div class="gallery"><?php foreach($items as $i): ?><div><img src="../<?= e(image_url($i['image'])) ?>" alt=""><p><strong><?= e($i['title']) ?></strong><br><a onclick="return confirm('Excluir?')" href="?delete=<?= (int)$i['id'] ?>">Excluir</a></p></div><?php endforeach; ?></div>
<?php include '_footer.php'; ?>
