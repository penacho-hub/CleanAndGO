-- Crear base de datos
CREATE DATABASE IF NOT EXISTS cleanandgo_db;
USE cleanandgo_db;

-- Tabla de usuarios
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    telefono VARCHAR(20),
    direccion TEXT,
    rol ENUM('admin', 'empleado', 'cliente') DEFAULT 'cliente',
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de pedidos
CREATE TABLE pedidos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_cliente INT,
    nombre_cliente VARCHAR(100),
    telefono_cliente VARCHAR(20),
    direccion_cliente TEXT,
    tipo_servicio ENUM('lavado', 'lavado_planchado', 'solo_planchado'),
    fecha_recoleccion DATE,
    estado ENUM('pendiente', 'recolectado', 'en_proceso', 'listo', 'entregado') DEFAULT 'pendiente',
    fecha_pedido TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_cliente) REFERENCES usuarios(id) ON DELETE SET NULL
);

-- Tabla de recolecciones
CREATE TABLE recolecciones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_cliente INT,
    nombre_cliente VARCHAR(100),
    telefono_cliente VARCHAR(20),
    direccion_cliente TEXT,
    hora_preferida TIME,
    instrucciones TEXT,
    estado ENUM('pendiente', 'asignado', 'completado') DEFAULT 'pendiente',
    id_empleado_asignado INT NULL,
    fecha_solicitud TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_cliente) REFERENCES usuarios(id) ON DELETE SET NULL,
    FOREIGN KEY (id_empleado_asignado) REFERENCES usuarios(id) ON DELETE SET NULL
);

-- Tabla de contactos
CREATE TABLE contactos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    correo VARCHAR(100) NOT NULL,
    mensaje TEXT NOT NULL,
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insertar usuario administrador por defecto
INSERT INTO usuarios (nombre, email, password, rol) VALUES 
('Administrador', 'admin@cleanandgo.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');
-- Contraseña: password

-- Insertar usuario empleado por defecto
INSERT INTO usuarios (nombre, email, password, rol) VALUES 
('Empleado Demo', 'empleado@cleanandgo.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'empleado');
-- Contraseña: password