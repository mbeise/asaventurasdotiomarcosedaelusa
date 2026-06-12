<?php
// Configurações principais
define('APP_NAME', 'As Aventuras do Tio Marcos e da Elusa');
define('APP_URL', ''); // deixe vazio se instalar na raiz do domínio

// Login inicial do administrador
// Usuário: admin
// Senha: marcos123
// IMPORTANTE: troque a senha no primeiro acesso em um projeto real.
define('ADMIN_USER', 'admin');
define('ADMIN_PASS_HASH', '$2y$10$hcEzIqrv7lcnjtEuZBOx6u4bGP1ce.3qR0huoJTdC0J.rdrAjGfC.'); // marcos123

// Em produção (Docker), usamos caminhos absolutos para persistência.
// Em desenvolvimento local, você pode usar __DIR__ . '/../data/site.sqlite'
define('DB_PATH', getenv('DB_PATH') ?: '/var/www/html/data/site.sqlite');
define('UPLOAD_DIR', getenv('UPLOAD_DIR') ?: '/var/www/html/uploads/');
define('UPLOAD_URL', 'uploads/');
?>
