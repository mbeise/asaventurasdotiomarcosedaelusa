<?php
session_start();
require_once __DIR__ . '/../includes/functions.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = $_POST['user'] ?? '';
    $pass = $_POST['pass'] ?? '';
    if ($user === ADMIN_USER && password_verify($pass, ADMIN_PASS_HASH)) {
        $_SESSION['admin_logged'] = true;
        header('Location: index.php');
        exit;
    }
    $error = 'Usuário ou senha inválidos.';
}
?>
<!doctype html><html lang="pt-BR"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Login Admin</title><link rel="stylesheet" href="../assets/css/style.css"></head>
<body class="admin-body"><div class="login-box"><h1>🔐 Painel Administrativo</h1><p>Entre para publicar histórias e alterar o conteúdo do site.</p>
<?php if($error): ?><p style="color:#d92d20"><strong><?= e($error) ?></strong></p><?php endif; ?>
<form method="post"><label>Usuário</label><input name="user" required value="admin"><label>Senha</label><input name="pass" type="password" required placeholder="marcos123"><button>Entrar</button></form>
<p><small>Login inicial: <strong>admin</strong> / <strong>marcos123</strong></small></p></div></body></html>
