<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../includes/functions.php';
require_admin();
?>
<!doctype html><html lang="pt-BR"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Painel Administrativo</title><link rel="stylesheet" href="../assets/css/style.css"></head>
<body class="admin-body"><div class="admin-layout"><aside class="sidebar">
<h2>🎨 Admin</h2><p><?= e(setting('site_title')) ?></p>
<a href="index.php">🏠 Painel</a><a href="stories.php">📖 Histórias</a><a href="characters.php">👥 Personagens</a><a href="gallery.php">🖼️ Galeria</a><a href="settings.php">⚙️ Configurações</a><a href="../index.php" target="_blank">🌐 Ver site</a><a href="logout.php">🚪 Sair</a>
</aside><main class="admin-main">
