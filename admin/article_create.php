<?php
session_start();
require_once '../includes/functions.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$categories = getCategories();
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $titulo = sanitize($_POST['titulo']);
    $contenido = sanitize($_POST['contenido']);
    $categoria_id = (int)$_POST['categoria_id'];
    $estado = sanitize($_POST['estado']);
    $imagen = '';
    
    // Subir imagen si se proporcionó
    if (!empty($_FILES['imagen']['name'])) {
        $upload_result = uploadImage($_FILES['imagen']);
        if (strpos($upload_result, 'uploads/') === 0) {
            $imagen = $upload_result;
        } else {
            $error = $upload_result;
        }
    }
    
    if (empty($error) && !empty($titulo) && !empty($contenido)) {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("INSERT INTO articulos (titulo, contenido, imagen, autor_id, categoria_id, estado) VALUES (?, ?, ?, ?, ?, ?)");
        if ($stmt->execute([$titulo, $contenido, $imagen, $_SESSION['user_id'], $categoria_id, $estado])) {
            $success = 'Artículo creado exitosamente.';
        } else {
            $error = 'Error al crear el artículo.';
        }
    } elseif (empty($error)) {
        $error = 'Por favor, completa todos los campos obligatorios.';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Artículo - Panel Admin</title>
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
            <h2>Crear Nuevo Artículo</h2>
            <?php if ($error): ?>
                <p class="error"><?php echo sanitize($error); ?></p>
            <?php endif; ?>
            <?php if ($success): ?>
                <p class="success"><?php echo sanitize($success); ?></p>
            <?php endif; ?>
            <form method="POST" enctype="multipart/form-data">
                <label for="titulo">Título:</label>
                <input type="text" id="titulo" name="titulo" required>
                
                <label for="contenido">Contenido:</label>
                <textarea id="contenido" name="contenido" required></textarea>
                
                <label for="categoria_id">Categoría:</label>
                <select id="categoria_id" name="categoria_id" required>
                    <option value="">Seleccionar categoría</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>"><?php echo sanitize($cat['nombre']); ?></option>
                    <?php endforeach; ?>
                </select>
                
                <label for="estado">Estado:</label>
                <select id="estado" name="estado">
                    <option value="borrador">Borrador</option>
                    <option value="publicado">Publicado</option>
                </select>
                
                <label for="imagen">Imagen destacada:</label>
                <input type="file" id="imagen" name="imagen" accept="image/*">
                
                <button type="submit">Crear Artículo</button>
            </form>
        </section>
    </main>
    
    <footer>
        <p>&copy; 2023 Mi Blog Personal</p>
    </footer>
</body>
</html>