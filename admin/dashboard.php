<?php
session_start();
require_once '../includes/functions.php';

if (!isLoggedIn()) {
    redirect('login.php');
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Panel Admin</title>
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
            <h2>Bienvenido al Panel de Administración</h2>
            <p>Desde aquí puedes gestionar tus artículos, categorías y configuraciones del blog.</p>
            
            <div class="dashboard-links">
                <a href="articles.php">Ver Artículos</a>
                <a href="article_create.php">Crear Nuevo Artículo</a>
            </div>
        </section>
    </main>
    
    <footer>
        <p>&copy; 2023 Mi Blog Personal</p>
    </footer>
</body>
</html>