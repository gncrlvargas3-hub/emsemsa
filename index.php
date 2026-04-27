<?php
require_once 'includes/db.php';
include 'includes/header.php';

// Obtener noticias con su imagen destacada (la primera que se encuentre)
$query = "SELECT n.*, (SELECT ruta_enlace FROM multimedia WHERE noticia_id = n.id AND tipo = 'imagen' LIMIT 1) as imagen
          FROM noticias n
          ORDER BY n.fecha_publicacion DESC";
$stmt = $pdo->query($query);
$noticias = $stmt->fetchAll();
?>

<div class="featured-news">
    <div class="container">
        <h2 style="margin-bottom: 20px; border-left: 5px solid var(--turquoise); padding-left: 15px;">Últimas Noticias</h2>

        <div class="news-grid">
            <?php foreach ($noticias as $n): ?>
            <article class="news-card">
                <a href="noticia.php?id=<?php echo $n['id']; ?>">
                    <?php if ($n['imagen']): ?>
                        <img src="<?php echo $n['imagen']; ?>" alt="<?php echo htmlspecialchars($n['titulo']); ?>">
                    <?php else: ?>
                        <div style="width:100%; height:200px; background:var(--gray-medium); display:flex; align-items:center; justify-content:center; color:white;">Sin imagen</div>
                    <?php endif; ?>
                    <div class="news-card-content">
                        <h3><?php echo htmlspecialchars($n['titulo']); ?></h3>
                        <p><?php echo htmlspecialchars($n['resumen']); ?></p>
                        <span style="font-size:12px; color:var(--turquoise); margin-top:10px; display:block;">
                            <?php echo date('d M, Y', strtotime($n['fecha_publicacion'])); ?>
                        </span>
                    </div>
                </a>
            </article>
            <?php endforeach; ?>

            <?php if (empty($noticias)): ?>
                <p>Próximamente más noticias.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
