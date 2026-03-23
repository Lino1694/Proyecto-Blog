<?php
session_start();
require_once 'includes/functions.php';

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';

$articles = getArticles($page, $search);
$total_articles = countArticles($search);
$total_pages = ceil($total_articles / ARTICLES_PER_PAGE);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog Personal</title>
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
        <section>
            <form method="GET" action="index.php">
                <input type="text" name="search" placeholder="Buscar artículos..." value="<?php echo sanitize($search); ?>">
                <button type="submit">Buscar</button>
            </form>
        </section>
        
        <section>
            <?php if (empty($articles)): ?>
                <p>No se encontraron artículos.</p>
            <?php else: ?>
                <?php foreach ($articles as $article): ?>
                    <article>
                        <?php if ($article['imagen']): ?>
                            <img src="<?php echo sanitize($article['imagen']); ?>" alt="Imagen destacada">
                        <?php endif; ?>
                        <h2><a href="article.php?id=<?php echo $article['id']; ?>"><?php echo sanitize($article['titulo']); ?></a></h2>
                        <p>Por <?php echo sanitize($article['autor']); ?> en <?php echo sanitize($article['categoria']); ?> - <?php echo date('d/m/Y', strtotime($article['fecha_publicacion'])); ?></p>
                        <p><?php echo substr(sanitize($article['contenido']), 0, 200) . '...'; ?></p>
                        <a href="article.php?id=<?php echo $article['id']; ?>">Leer más</a>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
        </section>
        
        <section class="pagination">
            <?php if ($page > 1): ?>
                <a href="?page=<?php echo $page - 1; ?>&search=<?php echo urlencode($search); ?>">&laquo; Anterior</a>
            <?php endif; ?>
            
            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <a href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>" <?php if ($i == $page) echo 'class="active"'; ?>><?php echo $i; ?></a>
            <?php endfor; ?>
            
            <?php if ($page < $total_pages): ?>
                <a href="?page=<?php echo $page + 1; ?>&search=<?php echo urlencode($search); ?>">Siguiente &raquo;</a>
            <?php endif; ?>
        </section>
    </main>
    
    <footer>
        <p>&copy; 2023 Mi Blog Personal</p>
    </footer>
</body>
</html>