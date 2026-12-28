<?php
require_once __DIR__ . '/src/config.php';
require_once RACINE . '/src/db.php';

if (!is_dir(dirname(DB_FILE))) {
    mkdir(dirname(DB_FILE), 0777, true);
}

$pdo = connecter();
$pdo->exec(file_get_contents(__DIR__ . '/schema.sql'));

$nb = $pdo->query('SELECT COUNT(*) FROM prets')->fetchColumn();
echo "Base créée : $nb équipements\n";
