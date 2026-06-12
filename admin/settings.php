<?php include '_header.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach(['site_title','site_subtitle','hero_text','primary_color','secondary_color'] as $k) {
        save_setting($k, trim($_POST[$k] ?? ''));
    }
    header('Location: settings.php?saved=1'); exit;
}
?>
<h1>Configurações do site</h1><?php if(isset($_GET['saved'])): ?><div class="admin-card" style="color:#168443"><strong>Configurações salvas!</strong></div><?php endif; ?>
<div class="admin-card"><form method="post">
<label>Título do site</label><input name="site_title" value="<?= e(setting('site_title')) ?>">
<label>Subtítulo</label><input name="site_subtitle" value="<?= e(setting('site_subtitle')) ?>">
<label>Texto principal do banner</label><textarea name="hero_text" rows="4"><?= e(setting('hero_text')) ?></textarea>
<label>Cor principal</label><input type="color" name="primary_color" value="<?= e(setting('primary_color','#ff8c00')) ?>">
<label>Cor secundária</label><input type="color" name="secondary_color" value="<?= e(setting('secondary_color','#075aa5')) ?>">
<button>Salvar configurações</button></form></div><?php include '_footer.php'; ?>
