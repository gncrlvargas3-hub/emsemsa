<?php
require_once 'auth.php';
require_login();
require_once '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? null;
    $titulo = $_POST['titulo'] ?? '';
    $subtitulo = $_POST['subtitulo'] ?? '';
    $resumen = $_POST['resumen'] ?? '';
    $contenido = $_POST['contenido'] ?? '';
    $usuario_id = $_SESSION['admin_id'];

    try {
        $pdo->beginTransaction();

        if ($id) {
            // Editar usando procedimiento almacenado
            $stmt = $pdo->prepare('CALL sp_editar_noticia(?, ?, ?, ?, ?)');
            $stmt->execute([$id, $titulo, $subtitulo, $resumen, $contenido]);
            $noticia_id = $id;
        } else {
            // Crear usando procedimiento almacenado
            $stmt = $pdo->prepare('CALL sp_crear_noticia(?, ?, ?, ?, ?, @noticia_id)');
            $stmt->execute([$titulo, $subtitulo, $resumen, $contenido, $usuario_id]);

            $res = $pdo->query('SELECT @noticia_id as id')->fetch();
            $noticia_id = $res['id'];
        }

        // Manejo de Imágenes con validación de seguridad
        $allowed_img = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        if (!empty($_FILES['imagenes']['name'][0])) {
            foreach ($_FILES['imagenes']['tmp_name'] as $key => $tmp_name) {
                $file_name = $_FILES['imagenes']['name'][$key];
                $ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

                if (in_array($ext, $allowed_img)) {
                    $new_name = time() . '_' . uniqid() . '.' . $ext;
                    $dest = '../uploads/images/' . $new_name;
                    $db_path = 'uploads/images/' . $new_name;

                    if (move_uploaded_file($tmp_name, $dest)) {
                        $stmt_m = $pdo->prepare('INSERT INTO multimedia (noticia_id, tipo, ruta_enlace) VALUES (?, "imagen", ?)');
                        $stmt_m->execute([$noticia_id, $db_path]);
                    }
                }
            }
        }

        // Manejo de Video (Carga de archivo)
        $allowed_vid = ['mp4', 'webm', 'ogg'];
        if (!empty($_FILES['video_file']['name'])) {
            $file_name = $_FILES['video_file']['name'];
            $ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

            if (in_array($ext, $allowed_vid)) {
                $new_name = time() . '_' . uniqid() . '.' . $ext;
                $dest = '../uploads/videos/' . $new_name;
                $db_path = 'uploads/videos/' . $new_name;

                if (move_uploaded_file($_FILES['video_file']['tmp_name'], $dest)) {
                    // Eliminar video previo si existe
                    $pdo->prepare('DELETE FROM multimedia WHERE noticia_id = ? AND tipo = "video"')->execute([$noticia_id]);

                    $stmt_v = $pdo->prepare('INSERT INTO multimedia (noticia_id, tipo, ruta_enlace) VALUES (?, "video", ?)');
                    $stmt_v->execute([$noticia_id, $db_path]);
                }
            }
        }

        // Manejo de Video (Enlace)
        $video_url = $_POST['video_url'] ?? '';
        if (!empty($video_url) && empty($_FILES['video_file']['name'])) {
            // Solo si no se cargó un archivo de video
            $pdo->prepare('DELETE FROM multimedia WHERE noticia_id = ? AND tipo = "video"')->execute([$noticia_id]);

            $stmt_v = $pdo->prepare('INSERT INTO multimedia (noticia_id, tipo, ruta_enlace) VALUES (?, "video", ?)');
            $stmt_v->execute([$noticia_id, $video_url]);
        }

        $pdo->commit();
        header('Location: dashboard.php?success=1');
        exit;

    } catch (Exception $e) {
        $pdo->rollBack();
        die("Error al guardar: " . $e->getMessage());
    }
}
?>
