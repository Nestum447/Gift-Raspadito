<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nuevo_premio'])) {
    $texto = trim($_POST['nuevo_premio']);
    if ($texto !== '') {
        $stmt = $pdo->prepare("INSERT INTO premios (texto) VALUES (?)");
        $stmt->execute([$texto]);
    }
}

if (isset($_GET['descubrir'])) {
    $id = (int)$_GET['descubrir'];
    $stmt = $pdo->prepare("UPDATE premios SET descubierto = 1, fecha_descubierto = ? WHERE id = ?");
    $stmt->execute([date('d/m H:i'), $id]);
    http_response_code(200);
    exit;
}

if (isset($_GET['eliminar'])) {
    $id = (int)$_GET['eliminar'];
    $stmt = $pdo->prepare("DELETE FROM premios WHERE id = ?");
    $stmt->execute([$id]);
}

if (isset($_GET['reiniciar_todos'])) {
    $pdo->exec("UPDATE premios SET descubierto = 0, fecha_descubierto = NULL");
}

header("Location: index.php");
exit;
?>
