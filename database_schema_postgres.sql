-- Crear base de datos (ejecutar manualmente en PgAdmin)
-- CREATE DATABASE blog_personal;

-- Conectar a la base de datos blog_personal

-- Tabla de usuarios
CREATE TABLE usuarios (
    id SERIAL PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    rol VARCHAR(20) DEFAULT 'admin' NOT NULL
);

-- Tabla de categorías
CREATE TABLE categorias (
    id SERIAL PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT
);

-- Tabla de artículos
CREATE TABLE articulos (
    id SERIAL PRIMARY KEY,
    titulo VARCHAR(255) NOT NULL,
    contenido TEXT NOT NULL,
    imagen VARCHAR(255), -- ruta de la imagen
    fecha_publicacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    autor_id INTEGER REFERENCES usuarios(id) ON DELETE SET NULL,
    categoria_id INTEGER REFERENCES categorias(id) ON DELETE SET NULL,
    estado VARCHAR(20) DEFAULT 'publicado' NOT NULL -- 'publicado', 'borrador', etc.
);

-- Insertar usuario admin por defecto (cambiar password_hash por uno real)
INSERT INTO usuarios (username, password_hash, email, rol) VALUES ('admin', '$2y$10$example.hash.here', 'admin@example.com', 'admin');

-- Insertar categorías de ejemplo
INSERT INTO categorias (nombre, descripcion) VALUES ('Tecnología', 'Artículos sobre tecnología y desarrollo');
INSERT INTO categorias (nombre, descripcion) VALUES ('Viajes', 'Historias de viajes y aventuras');