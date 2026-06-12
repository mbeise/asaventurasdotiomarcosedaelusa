<?php
require_once __DIR__ . '/db.php';

function e($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function setting(string $key, string $default = ''): string {
    $stmt = db()->prepare("SELECT value FROM settings WHERE key = ?");
    $stmt->execute([$key]);
    $value = $stmt->fetchColumn();
    return $value !== false ? $value : $default;
}

function save_setting(string $key, string $value): void {
    $stmt = db()->prepare("INSERT INTO settings(key,value) VALUES(?,?)
        ON CONFLICT(key) DO UPDATE SET value = excluded.value");
    $stmt->execute([$key, $value]);
}

function slugify(string $text): string {
    $text = iconv('UTF-8', 'ASCII//TRANSLIT', $text);
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);
    $text = trim($text, '-');
    $text = strtolower($text);
    $text = preg_replace('~[^-a-z0-9]+~', '', $text);
    return $text ?: 'historia';
}

function unique_slug(string $title, ?int $ignoreId = null): string {
    $base = slugify($title);
    $slug = $base;
    $i = 2;
    while (true) {
        if ($ignoreId) {
            $stmt = db()->prepare("SELECT COUNT(*) FROM stories WHERE slug = ? AND id <> ?");
            $stmt->execute([$slug, $ignoreId]);
        } else {
            $stmt = db()->prepare("SELECT COUNT(*) FROM stories WHERE slug = ?");
            $stmt->execute([$slug]);
        }
        if ((int)$stmt->fetchColumn() === 0) return $slug;
        $slug = $base . '-' . $i++;
    }
}

function upload_image(string $field): ?string {
    if (empty($_FILES[$field]['name'])) return null;
    if ($_FILES[$field]['error'] !== UPLOAD_ERR_OK) return null;

    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];
    $tmp = $_FILES[$field]['tmp_name'];
    $mime = mime_content_type($tmp);

    if (!isset($allowed[$mime])) {
        throw new RuntimeException('Formato de imagem não permitido. Use JPG, PNG, WEBP ou GIF.');
    }

    if ($_FILES[$field]['size'] > 5 * 1024 * 1024) {
        throw new RuntimeException('Imagem muito grande. O limite é 5 MB.');
    }

    if (!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR, 0755, true);

    $name = date('YmdHis') . '-' . bin2hex(random_bytes(4)) . '.' . $allowed[$mime];
    $dest = UPLOAD_DIR . $name;

    if (!move_uploaded_file($tmp, $dest)) {
        throw new RuntimeException('Não foi possível enviar a imagem.');
    }

    return $name;
}

function image_url(?string $file): string {
    if (!$file) return '';
    return UPLOAD_URL . rawurlencode($file);
}

function admin_logged(): bool {
    return !empty($_SESSION['admin_logged']);
}

function require_admin(): void {
    if (!admin_logged()) {
        header('Location: login.php');
        exit;
    }
}
?>
