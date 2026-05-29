CREATE DATABASE IF NOT EXISTS gestion_proyectos;
USE gestion_proyectos;
-- Tabla de usuarios
CREATE TABLE usuarios (
id INT AUTO_INCREMENT PRIMARY KEY,
nombre VARCHAR(100) NOT NULL,
email VARCHAR(150) UNIQUE NOT NULL,
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
-- Tabla de proyectos
CREATE TABLE proyectos (
id INT AUTO_INCREMENT PRIMARY KEY,
nombre VARCHAR(150) NOT NULL,
descripcion TEXT,
usuario_id INT NOT NULL,
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
);
-- Tabla de tareas
CREATE TABLE tareas (
id INT AUTO_INCREMENT PRIMARY KEY,
titulo VARCHAR(200) NOT NULL,
estado ENUM('pendiente','en_progreso','completada') DEFAULT 'pendiente',
proyecto_id INT NOT NULL,
usuario_id INT NOT NULL,
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
FOREIGN KEY (proyecto_id) REFERENCES proyectos(id),
FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
);
-- Tabla de comentarios
CREATE TABLE comentarios (
id INT AUTO_INCREMENT PRIMARY KEY,
contenido TEXT NOT NULL,
tarea_id INT NOT NULL,
usuario_id INT NOT NULL,
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
FOREIGN KEY (tarea_id) REFERENCES tareas(id),
FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
);
-- Datos de prueba
INSERT INTO usuarios (nombre, email) VALUES
('Ana Lopez', 'ana@mail.com'),
('Carlos Ruiz', 'carlos@mail.com'),
('Maria Torres', 'maria@mail.com');
INSERT INTO proyectos (nombre, descripcion, usuario_id) VALUES
('App Movil', 'Desarrollo de app para clientes', 1),
('Rediseno Web', 'Actualizar la web corporativa', 2),
('API REST', 'Construccion de backend para servicios', 1);

INSERT INTO tareas (titulo, estado, proyecto_id, usuario_id) VALUES
('Disenar mockups', 'completada', 1, 3),
('Configurar entorno', 'completada', 1, 2),
('Desarrollar login', 'en_progreso', 1, 2),
('Crear wireframes', 'pendiente', 2, 3),
('Definir endpoints', 'en_progreso', 3, 1),
('Documentar API', 'pendiente', 3, 2);
INSERT INTO comentarios (contenido, tarea_id, usuario_id) VALUES
('Mockups aprobados por el cliente', 1, 1),
('Falta agregar la pantalla de perfil', 1, 3),
('Use Laravel Herd para el entorno', 2, 2),
('Revisar flujo de autenticacion', 3, 1);