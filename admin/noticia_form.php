<?php
require_once 'auth.php';
require_login();
require_once '../includes/db.php';

$noticia = null;
$multimedia = [];
$id = $_GET['id'] ?? null;

if ($id) {
    $stmt = $pdo->prepare('SELECT * FROM noticias WHERE id = ?');
    $stmt->execute([$id]);
    $noticia = $stmt->fetch();

    if ($noticia) {
        $stmt_m = $pdo->prepare('SELECT * FROM multimedia WHERE noticia_id = ?');
        $stmt_m->execute([$id]);
        $multimedia = $stmt_m->fetchAll();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $id ? 'Editar' : 'Nueva'; ?> Noticia - Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .form-container { max-width: 800px; margin: 40px auto; padding: 20px; background: white; border-radius: 8px; }
        .media-preview { display: flex; gap: 10px; flex-wrap: wrap; margin-top: 10px; }
        .media-item { width: 100px; height: 100px; border: 1px solid #ddd; position: relative; }
        .media-item img { width: 100%; height: 100%; object-fit: cover; }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <div class="logo-left">EMSEMSA Admin</div>
            <nav>
                <ul>
                    <li><a href="dashboard.php">Volver</a></li>
                </ul>
            </nav>
            <div class="logo-right">2026</div>
        </div>
    </header>

    <div class="form-container">
        <h2><?php echo $id ? 'Editar Noticia' : 'Crear Nueva Noticia'; ?></h2>
        <form action="save_noticia.php" method="POST" enctype="multipart/form-data">
            <?php if ($id): ?>
                <input type="hidden" name="id" value="<?php echo $id; ?>">
            <?php endif; ?>

            <div class="form-group">
                <label for="titulo">Título</label>
                <input type="text" id="titulo" name="titulo" value="<?php echo htmlspecialchars($noticia['titulo'] ?? ''); ?>" required>
            </div>

            <div class="form-group">
                <label for="subtitulo">Subtítulo</label>
                <input type="text" id="subtitulo" name="subtitulo" value="<?php echo htmlspecialchars($noticia['subtitulo'] ?? ''); ?>">
            </div>

            <div class="form-group">
                <label for="resumen">Resumen (para portada)</label>
                <textarea id="resumen" name="resumen" rows="3"><?php echo htmlspecialchars($noticia['resumen'] ?? ''); ?></textarea>
            </div>

            <div class="form-group">
                <label for="contenido">Contenido / Cuerpo de la noticia</label>
                <textarea id="contenido" name="contenido" rows="10" required><?php echo htmlspecialchars($noticia['contenido'] ?? ''); ?></textarea>
                <small>Puedes usar HTML para viñetas y formato.</small>
            </div>

            <div class="form-group">
                <label for="imagenes">Adjuntar Imágenes</label>
                <input type="file" id="imagenes" name="imagenes[]" multiple accept="image/*">
                <?php if ($id && !empty($multimedia)): ?>
                    <div class="media-preview">
                        <?php foreach ($multimedia as $m): ?>
                            <?php if ($m['tipo'] == 'imagen'): ?>
                                <div class="media-item">
                                    <img src="../<?php echo $m['ruta_enlace']; ?>" alt="Preview">
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="video_file">Cargar Archivo de Video</label>
                <input type="file" id="video_file" name="video_file" accept="video/*">
                <?php if ($id): ?>
                    <?php foreach ($multimedia as $m): ?>
                        <?php if ($m['tipo'] == 'video' && strpos($m['ruta_enlace'], 'uploads/videos/') === 0): ?>
                            <p style="font-size: 12px;">Video actual: <?php echo $m['ruta_enlace']; ?></p>
                        <?php endif; ?>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="video_url">Enlace de Video (YouTube)</label>
                <input type="url" id="video_url" name="video_url" placeholder="https://www.youtube.com/watch?v=..." value="<?php
                    foreach($multimedia as $m) if($m['tipo'] == 'video' && strpos($m['ruta_enlace'], 'http') === 0) { echo $m['ruta_enlace']; break; }
                ?>">
            </div>

            <button type="submit" class="btn">Guardar Noticia</button>
        </form>
    </div>
</body>
</html>
