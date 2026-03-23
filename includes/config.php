<?php
// Configuración de la base de datos PostgreSQL
define('DB_HOST', 'localhost'); // Cambia si es necesario
define('DB_NAME', 'blog_personal'); // Nombre de la base de datos
define('DB_USER', 'postgres'); // Tu usuario de PostgreSQL
define('DB_PASS', '1694'); // Tu contraseña de PostgreSQL
define('DB_PORT', '5432'); // Puerto por defecto de PostgreSQL

// Configuración de la aplicación
define('BASE_URL', 'http://localhost/blog/'); // Cambia según tu entorno
define('UPLOAD_DIR', 'uploads/'); // Directorio para subir imágenes
define('ARTICLES_PER_PAGE', 5); // Número de artículos por página

// Función para obtener conexión PDO
function getDBConnection() {
    try {
        $dsn = "pgsql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";port=" . DB_PORT;
        $pdo = new PDO($dsn, DB_USER, DB_PASS);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        return $pdo;
    } catch (PDOException $e) {
        die("Error de conexión: " . $e->getMessage());
    }
}
?>