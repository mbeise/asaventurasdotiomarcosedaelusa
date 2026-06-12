<?php
require_once __DIR__ . '/config.php';

function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        if (!is_dir(dirname(DB_PATH))) {
            mkdir(dirname(DB_PATH), 0755, true);
        }
        $pdo = new PDO('sqlite:' . DB_PATH);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        init_db($pdo);
    }
    return $pdo;
}

function init_db(PDO $pdo): void {
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS settings (
            key TEXT PRIMARY KEY,
            value TEXT
        );

        CREATE TABLE IF NOT EXISTS stories (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            title TEXT NOT NULL,
            slug TEXT NOT NULL UNIQUE,
            summary TEXT,
            content TEXT,
            cover_image TEXT,
            status TEXT NOT NULL DEFAULT 'draft',
            featured INTEGER NOT NULL DEFAULT 0,
            created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE IF NOT EXISTS characters (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            description TEXT,
            image TEXT,
            sort_order INTEGER NOT NULL DEFAULT 0
        );

        CREATE TABLE IF NOT EXISTS gallery (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            title TEXT,
            image TEXT NOT NULL,
            category TEXT,
            created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
        );
    ");

    $count = (int)$pdo->query("SELECT COUNT(*) FROM settings")->fetchColumn();
    if ($count === 0) {
        $defaults = [
            ['site_title', APP_NAME],
            ['site_subtitle', 'Histórias divertidas, momentos inesquecíveis e aventuras em família.'],
            ['hero_text', 'Cartoons, risadas e aventuras criadas para guardar as melhores lembranças.'],
            ['primary_color', '#ff8c00'],
            ['secondary_color', '#075aa5']
        ];
        $stmt = $pdo->prepare("INSERT INTO settings(key,value) VALUES(?,?)");
        foreach ($defaults as $d) $stmt->execute($d);
    }

    $countChars = (int)$pdo->query("SELECT COUNT(*) FROM characters")->fetchColumn();
    if ($countChars === 0) {
        $stmt = $pdo->prepare("INSERT INTO characters(name,description,image,sort_order) VALUES(?,?,?,?)");
        $stmt->execute(['Elusa', 'Companheira inseparável das aventuras, divertida e cheia de atitude.', 'elusa.jpeg', 1]);
        $stmt->execute(['Tio Marcos', 'O aventureiro da família, sempre pronto para uma nova confusão.', 'marcos.jpeg', 2]);
    }

    $countStories = (int)$pdo->query("SELECT COUNT(*) FROM stories")->fetchColumn();
    if ($countStories === 0) {
        $stmt = $pdo->prepare("INSERT INTO stories(title,slug,summary,content,status,featured) VALUES(?,?,?,?,?,?)");
        $stmt->execute([
            'O Passeio na Colônia',
            'o-passeio-na-colonia',
            'Uma aventura cheia de risadas no interior.',
            'Tio Marcos e Elusa saem para um passeio tranquilo, mas logo descobrem que toda aventura em família sempre guarda uma surpresa divertida.',
            'published',
            1
        ]);
    }
}
?>
