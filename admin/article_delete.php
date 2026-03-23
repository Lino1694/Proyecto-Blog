<?php
session_start();
require_once '../includes/functions.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    redirect('articles.php');
}

$id = (int)$_GET['id'];
$pdo = getDBConnection();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Eliminar artículo
    $stmt = $pdo->prepare("DELETE FROM articulos WHERE id = ?");
    if ($stmt->execute([$id])) {
        redirect('articles.php');
    } else {
        $error = 'Error al eliminar el artículo.';
    }
} else {
    // Mostrar confirmación
    $stmt = $pdo->prepare("SELECT titulo FROM articulos WHERE id = ?");
    $stmt->execute([$id]);
    $article = $stmt->fetch();
    
    if (!$article) {
        redirect('articles.php');
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eliminar Artículo - Panel Admin</title>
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
            <h2>Eliminar Artículo</h2>
            <?php if (isset($error)): ?>
                <p class="error"><?php echo sanitize($error); ?></p>
            <?php else: ?>
                <p>¿Estás seguro de que quieres eliminar el artículo "<strong><?php echo sanitize($article['titulo']); ?></strong>"? Esta acción no se puede deshacer.</p>
                <form method="POST">
                    <button type="submit">Sí, Eliminar</button>
                    <a href="articles.php">Cancelar</a>
                </form>
            <?php endif; ?>
        </section>
    </main>
    
    <footer>
        <p>&copy; 2023 Mi Blog Personal</p>
    </footer>
</body>
</html>