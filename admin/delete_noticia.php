<?php
require_once 'auth.php';
require_login();
require_once '../includes/db.php';

$id = $_GET['id'] ?? null;

if ($id) {
    try {
        // Primero obtener las imágenes para borrarlas del servidor
        $stmt_m = $pdo->prepare('SELECT ruta_enlace FROM multimedia WHERE noticia_id = ? AND tipo = "imagen"');
        $stmt_m->execute([$id]);
        $imgs = $stmt_m->fetchAll();

        foreach ($imgs as $img) {
            if (file_exists('../' . $img['ruta_enlace'])) {
                unlink('../' . $img['ruta_enlace']);
            }
        }

        // Eliminar usando procedimiento almacenado
        $stmt = $pdo->prepare('CALL sp_eliminar_noticia(?)');
        $stmt->execute([$id]);

        header('Location: dashboard.php?deleted=1');
        exit;
    } catch (Exception $e) {
        die("Error al eliminar: " . $e->getMessage());
    }
} else {
    header('Location: dashboard.php');
}
?>
