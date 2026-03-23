<?php
session_start();
require_once '../includes/functions.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$pdo = getDBConnection();
$stmt = $pdo->query("SELECT a.*, c.nombre as categoria FROM articulos a LEFT JOIN categorias c ON a.categoria_id = c.id ORDER BY a.fecha_publicacion DESC");
$articles = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Artículos - Panel Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header>
        <h1>Panel de Administración</h1>
        <nav>
            <a href="dashboard.php">Dashboard</a>
            <a href="articles.php">Artículos</a>
            <a href="../index.php">Ver Blog</a>
            <a href="logout.php">Cerrar Sesión</a>
        </nav>
    </header>
    
    <main>
        <section>
            <h2>Gestionar Artículos</h2>
            <a href="article_create.php">Crear Nuevo Artículo</a>
            
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Título</th>
                        <th>Categoría</th>
                        <th>Estado</th>
                        <th>Fecha</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($articles as $article): ?>
                        <tr>
                            <td><?php echo $article['id']; ?></td>
                            <td><?php echo sanitize($article['titulo']); ?></td>
                            <td><?php echo sanitize($article['categoria']); ?></td>
                            <td><?php echo sanitize($article['estado']); ?></td>
                            <td><?php echo date('d/m/Y', strtotime($article['fecha_publicacion'])); ?></td>
                            <td>
                                <a href="article_edit.php?id=<?php echo $article['id']; ?>">Editar</a>
                                <a href="article_delete.php?id=<?php echo $article['id']; ?>" onclick="return confirm('¿Estás seguro de eliminar este artículo?')">Eliminar</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>
    </main>
    
    <footer>
        <p>&copy; 2023 Mi Blog Personal</p>
    </footer>
</body>
</html>