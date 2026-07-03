CREATE DATABASE IF NOT EXISTS tecnosoluciones_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE tecnosoluciones_db;

CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS clientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ruc_dni VARCHAR(20) NOT NULL UNIQUE,
    razon_social VARCHAR(150) NOT NULL,
    telefono VARCHAR(20),
    email VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS proyectos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cliente_id INT NOT NULL,
    nombre_proyecto VARCHAR(150) NOT NULL,
    descripcion TEXT,
    fecha_inicio DATE NOT NULL,
    estado ENUM('Pendiente', 'En Desarrollo', 'Finalizado') DEFAULT 'Pendiente',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (cliente_id) REFERENCES clientes(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

INSERT INTO usuarios (nombre, email, password_hash) VALUES 
('Administrador', 'admin@tecnosoluciones.com', '$2y$10$mC7MubwZ6W69R8Eun3fTxeO0Kj8XlGz/CzeF3C5XqgVf6uY.Zt6m2');

INSERT INTO clientes (ruc_dni, razon_social, telefono, email) VALUES 
('10203040501', 'Empresa Tech S.A.C.', '999888777', 'contacto@tech.com'),
('20304050607', 'Soluciones Rápidas EIRL', '987654321', 'ventas@soluciones.com'),
('30405060708', 'Logística Global S.A.', '955444333', 'info@logistica.com'),
('40506070809', 'Estudio Creativo Visual', '944333222', 'hola@estudiocreativo.com'),
('50607080910', 'Constructora Norteño', '933222111', 'proyectos@norteno.com');

INSERT INTO proyectos (cliente_id, nombre_proyecto, descripcion, fecha_inicio, estado) VALUES 
(1, 'Desarrollo Web E-commerce', 'Creación de tienda virtual con pasarela de pagos.', '2026-06-01', 'En Desarrollo'),
(1, 'App Móvil iOS', 'Aplicación de gestión de inventarios para iPhone.', '2026-01-15', 'Finalizado'),
(2, 'Migración de Servidores', 'Traslado de base de datos a la nube AWS.', '2026-05-10', 'Pendiente'),
(3, 'Sistema de Facturación', 'Automatización de emisión de facturas electrónicas.', '2026-02-20', 'Finalizado'),
(4, 'Rediseño de Marca', 'Creación de identidad visual y manual de usuario.', '2026-06-05', 'Pendiente'),
(5, 'Edificio Residencial', 'Implementación de red de cámaras de seguridad.', '2026-04-12', 'En Desarrollo');