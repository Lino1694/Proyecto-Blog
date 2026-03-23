<?php
session_start();
require_once 'includes/functions.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    redirect('index.php');
}

$id = (int)$_GET['id'];
$article = getArticleById($id);

if (!$article) {
    redirect('index.php');
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo sanitize($article['titulo']); ?> - Blog Personal</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header>
        <h1>Mi Blog Personal</h1>
        <nav>
            <a href="index.php">Inicio</a>
            <?php if (isLoggedIn()): ?>
                <a href="admin/dashboard.php">Panel Admin</a>
                <a href="admin/logout.php">Cerrar Sesión</a>
            <?php else: ?>
                <a href="admin/login.php">Login</a>
            <?php endif; ?>
        </nav>
    </header>
    
    <main>
        <article>
            <?php if ($article['imagen']): ?>
                <img src="<?php echo sanitize($article['imagen']); ?>" alt="Imagen destacada">
            <?php endif; ?>
            <h1><?php echo sanitize($article['titulo']); ?></h1>
            <p>Por <?php echo sanitize($article['autor']); ?> en <?php echo sanitize($article['categoria']); ?> - <?php echo date('d/m/Y H:i', strtotime($article['fecha_publicacion'])); ?></p>
            <div><?php echo nl2br(sanitize($article['contenido'])); ?></div>
        </article>
    </main>
    
    <footer>
        <p>&copy; 2023 Mi Blog Personal</p>
    </footer>
</body>
</html>