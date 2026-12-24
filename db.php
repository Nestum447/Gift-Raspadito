<?php
try {
    $pdo = new PDO('sqlite:' . __DIR__ . '/raspadito.sqlite');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $pdo->exec("CREATE TABLE IF NOT EXISTS premios (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        texto TEXT NOT NULL,
        descubierto INTEGER NOT NULL DEFAULT 0,
        fecha_descubierto TEXT
    )");

    $total = $pdo->query("SELECT COUNT(*) FROM premios")->fetchColumn();
    if ($total == 0) {
        $ejemplos = [
            'Vale por una pizza',
            'Vale por pupusas',
            'Un café o postre sorpresa',
            'Una Gallina',
            'Una Hamburguesa'
        ];
        $stmt = $pdo->prepare("INSERT INTO premios (texto) VALUES (?)");
        foreach ($ejemplos as $item) {
            $stmt->execute([$item]);
        }
    }
} catch (PDOException $e) {
    die("Error de base de datos: " . $e->getMessage());
}
?>
