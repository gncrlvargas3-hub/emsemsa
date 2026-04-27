<?php
require_once 'auth.php';
require_login();
require_once '../includes/db.php';

$stmt = $pdo->query('SELECT * FROM noticias ORDER BY fecha_publicacion DESC');
$noticias = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - EMSEMSA</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .admin-container { max-width: 1000px; margin: 40px auto; padding: 20px; background: white; border-radius: 8px; }
        .admin-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; border-bottom: 2px solid var(--turquoise); padding-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid var(--gray-light); }
        th { background-color: var(--gray-light); }
        .actions { display: flex; gap: 10px; }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <div class="logo-left">EMSEMSA Admin</div>
            <nav>
                <ul>
                    <li><a href="dashboard.php">Noticias</a></li>
                    <li><a href="?logout=1">Cerrar Sesión</a></li>
                </ul>
            </nav>
            <div class="logo-right">2026</div>
        </div>
    </header>

    <div class="admin-container">
        <div class="admin-header">
            <h2>Gestión de Noticias</h2>
            <a href="noticia_form.php" class="btn">Nueva Noticia</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Título</th>
                    <th>Fecha</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($noticias as $n): ?>
                <tr>
                    <td><?php echo $n['id']; ?></td>
                    <td><?php echo htmlspecialchars($n['titulo']); ?></td>
                    <td><?php echo date('d/m/Y', strtotime($n['fecha_publicacion'])); ?></td>
                    <td class="actions">
                        <a href="noticia_form.php?id=<?php echo $n['id']; ?>" class="btn" style="background-color: var(--gray-medium);">Editar</a>
                        <a href="delete_noticia.php?id=<?php echo $n['id']; ?>" class="btn btn-delete" onclick="return confirm('¿Está seguro de eliminar esta noticia?')">Eliminar</a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($noticias)): ?>
                <tr>
                    <td colspan="4" style="text-align:center;">No hay noticias publicadas.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
