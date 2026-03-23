<?php
require_once 'config.php';

// Función para sanitizar entrada (protección contra XSS)
function sanitize($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

// Función para verificar si el usuario está logueado
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Función para redirigir
function redirect($url) {
    header("Location: $url");
    exit();
}

// Función para subir imagen
function uploadImage($file) {
    $target_dir = UPLOAD_DIR;
    $target_file = $target_dir . basename($file["name"]);
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    
    // Verificar si es una imagen real
    $check = getimagesize($file["tmp_name"]);
    if ($check === false) {
        return "El archivo no es una imagen.";
    }
    
    // Verificar tamaño (ej. máximo 5MB)
    if ($file["size"] > 5000000) {
        return "El archivo es demasiado grande.";
    }
    
    // Permitir ciertos formatos
    if (!in_array($imageFileType, ["jpg", "png", "jpeg", "gif"])) {
        return "Solo se permiten archivos JPG, JPEG, PNG y GIF.";
    }
    
    // Mover archivo
    if (move_uploaded_file($file["tmp_name"], $target_file)) {
        return $target_file; // Retornar ruta
    } else {
        return "Error al subir el archivo.";
    }
}

// Función para obtener artículos con paginación
function getArticles($page = 1, $search = '') {
    $pdo = getDBConnection();
    $offset = ($page - 1) * ARTICLES_PER_PAGE;
    
    $sql = "SELECT a.*, u.username as autor, c.nombre as categoria 
            FROM articulos a 
            LEFT JOIN usuarios u ON a.autor_id = u.id 
            LEFT JOIN categorias c ON a.categoria_id = c.id 
            WHERE a.estado = 'publicado'";
    
    $params = [];
    if (!empty($search)) {
        $sql .= " AND (a.titulo ILIKE ? OR a.contenido ILIKE ?)";
        $params[] = "%$search%";
        $params[] = "%$search%";
    }
    
    $sql .= " ORDER BY a.fecha_publicacion DESC LIMIT ? OFFSET ?";
    $params[] = ARTICLES_PER_PAGE;
    $params[] = $offset;
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

// Función para contar artículos
function countArticles($search = '') {
    $pdo = getDBConnection();
    $sql = "SELECT COUNT(*) as total FROM articulos WHERE estado = 'publicado'";
    $params = [];
    if (!empty($search)) {
        $sql .= " AND (titulo ILIKE ? OR contenido ILIKE ?)";
        $params[] = "%$search%";
        $params[] = "%$search%";
    }
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $result = $stmt->fetch();
    return $result['total'];
}

// Función para obtener un artículo por ID
function getArticleById($id) {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("SELECT a.*, u.username as autor, c.nombre as categoria 
                           FROM articulos a 
                           LEFT JOIN usuarios u ON a.autor_id = u.id 
                           LEFT JOIN categorias c ON a.categoria_id = c.id 
                           WHERE a.id = ? AND a.estado = 'publicado'");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

// Función para obtener todas las categorías
function getCategories() {
    $pdo = getDBConnection();
    $stmt = $pdo->query("SELECT * FROM categorias ORDER BY nombre");
    return $stmt->fetchAll();
}
?>