<?php
require_once 'includes/db.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM noticias WHERE id = ?');
$stmt->execute([$id]);
$noticia = $stmt->fetch();

if (!$noticia) {
    header('Location: index.php');
    exit;
}

$stmt_m = $pdo->prepare('SELECT * FROM multimedia WHERE noticia_id = ?');
$stmt_m->execute([$id]);
$multimedia = $stmt_m->fetchAll();

include 'includes/header.php';
?>

<div class="container">
    <article class="news-detail">
        <h1><?php echo htmlspecialchars($noticia['titulo']); ?></h1>
        <?php if ($noticia['subtitulo']): ?>
            <p class="subtitle"><?php echo htmlspecialchars($noticia['subtitulo']); ?></p>
        <?php endif; ?>

        <div class="meta">
            Publicado el <?php echo date('d/m/Y H:i', strtotime($noticia['fecha_publicacion'])); ?>
        </div>

        <div class="main-media">
            <?php
            $has_video = false;
            foreach ($multimedia as $m):
                if ($m['tipo'] == 'imagen'):
            ?>
                <img src="<?php echo $m['ruta_enlace']; ?>" alt="Imagen de noticia">
            <?php
                elseif ($m['tipo'] == 'video'):
                    $has_video = $m['ruta_enlace'];
                endif;
            endforeach;
            ?>
        </div>

        <div class="content">
            <?php echo nl2br($noticia['contenido']); ?>
        </div>

        <?php if ($has_video): ?>
            <div class="video-container" style="margin-top:40px; border-top: 1px solid var(--gray-light); padding-top:20px;">
                <h3>Video relacionado</h3>
                <?php if (strpos($has_video, 'youtube.com') !== false || strpos($has_video, 'youtu.be') !== false):
                    // Conversión simple de URL a Embed
                    $video_id = '';
                    if (preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $has_video, $match)) {
                        $video_id = $match[1];
                    }
                ?>
                    <div style="position: relative; padding-bottom: 56.25%; height: 0; overflow: hidden; max-width: 100%; height: auto;">
                        <iframe src="https://www.youtube.com/embed/<?php echo $video_id; ?>" frameborder="0" allowfullscreen style="position: absolute; top: 0; left: 0; width: 100%; height: 100%;"></iframe>
                    </div>
                <?php elseif (strpos($has_video, 'uploads/videos/') === 0): ?>
                    <video controls style="width: 100%; max-height: 500px;">
                        <source src="<?php echo $has_video; ?>" type="video/mp4">
                        Tu navegador no soporta la reproducción de videos.
                    </video>
                <?php else: ?>
                    <a href="<?php echo $has_video; ?>" target="_blank" class="btn" style="background-color: var(--gray-medium);">Ver video externo</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <div style="margin-top: 50px;">
            <a href="index.php" class="btn">Volver a Noticias</a>
        </div>
    </article>
</div>

<?php include 'includes/footer.php'; ?>
