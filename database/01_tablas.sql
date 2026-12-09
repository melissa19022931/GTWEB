CREATE DATABASE IF NOT EXISTS gestor_tareas;
USE gestor_tareas;

SET FOREIGN_KEY_CHECKS=0;

DROP TABLE IF EXISTS auditoria;
DROP TABLE IF EXISTS recuperacion_contrasena;
DROP TABLE IF EXISTS recordatorio;
DROP TABLE IF EXISTS asignacion_tarea;
DROP TABLE IF EXISTS tarea;
DROP TABLE IF EXISTS categoria;
DROP TABLE IF EXISTS usuario;
DROP TABLE IF EXISTS rol;

SET FOREIGN_KEY_CHECKS=1;

-- =========================
-- TABLA ROL
-- =========================

CREATE TABLE rol (
    id_rol INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(30) NOT NULL,
    descripcion VARCHAR(100)
);

-- =========================
-- TABLA USUARIO
-- =========================

CREATE TABLE usuario (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    id_rol INT NOT NULL,

    nombre VARCHAR(100) NOT NULL,
    correo VARCHAR(120) NOT NULL UNIQUE,
    contrasena VARCHAR(255) NOT NULL,

    activo BOOLEAN DEFAULT TRUE,
    fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_usuario_rol
        FOREIGN KEY (id_rol)
        REFERENCES rol(id_rol)
);

-- =========================
-- TABLA CATEGORIA
-- =========================

CREATE TABLE categoria (
    id_categoria INT AUTO_INCREMENT PRIMARY KEY,

    nombre VARCHAR(50) NOT NULL,
    descripcion VARCHAR(150)
);

-- =========================
-- TABLA TAREA
-- =========================

CREATE TABLE tarea (
    id_tarea INT AUTO_INCREMENT PRIMARY KEY,

    id_usuario_creador INT NOT NULL,
    id_categoria INT NOT NULL,

    titulo VARCHAR(150) NOT NULL,
    descripcion TEXT,

    fecha_creacion DATETIME DEFAULT CURRENT_TIMESTAMP,
    fecha_vencimiento DATE,
    fecha_completada DATETIME,

    estado ENUM(
        'Pendiente',
        'En progreso',
        'Completada'
    ) DEFAULT 'Pendiente',

    prioridad ENUM(
        'Alta',
        'Media',
        'Baja'
    ) DEFAULT 'Media',

    CONSTRAINT fk_tarea_usuario
        FOREIGN KEY (id_usuario_creador)
        REFERENCES usuario(id_usuario),

    CONSTRAINT fk_tarea_categoria
        FOREIGN KEY (id_categoria)
        REFERENCES categoria(id_categoria)
);

-- =========================
-- TABLA ASIGNACION TAREA
-- =========================

CREATE TABLE asignacion_tarea (
    id_asignacion INT AUTO_INCREMENT PRIMARY KEY,

    id_tarea INT NOT NULL,
    id_usuario INT NOT NULL,

    fecha_asignacion DATETIME DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_asignacion_tarea
        FOREIGN KEY (id_tarea)
        REFERENCES tarea(id_tarea),

    CONSTRAINT fk_asignacion_usuario
        FOREIGN KEY (id_usuario)
        REFERENCES usuario(id_usuario)
);

-- =========================
-- TABLA RECORDATORIO
-- =========================

CREATE TABLE recordatorio (
    id_recordatorio INT AUTO_INCREMENT PRIMARY KEY,

    id_tarea INT NOT NULL,
    id_usuario INT NOT NULL,

    fecha_hora DATETIME NOT NULL,
    mensaje VARCHAR(255),
    leido BOOLEAN NOT NULL DEFAULT FALSE,
    fecha_envio DATETIME,

    enviado BOOLEAN DEFAULT FALSE,

    CONSTRAINT fk_recordatorio_tarea
        FOREIGN KEY (id_tarea)
        REFERENCES tarea(id_tarea),

    CONSTRAINT fk_recordatorio_usuario
        FOREIGN KEY (id_usuario)
        REFERENCES usuario(id_usuario)
);

-- =========================
-- TABLA RECUPERACION CONTRASEÑA
-- =========================

CREATE TABLE recuperacion_contrasena (
    id_recuperacion INT AUTO_INCREMENT PRIMARY KEY,

    id_usuario INT NOT NULL,

    token VARCHAR(255) NOT NULL,

    fecha_expiracion DATETIME NOT NULL,

    utilizado BOOLEAN DEFAULT FALSE,

    CONSTRAINT fk_recuperacion_usuario
        FOREIGN KEY (id_usuario)
        REFERENCES usuario(id_usuario)
);

-- =========================
-- TABLA AUDITORIA
-- =========================

CREATE TABLE auditoria (
    id_auditoria INT AUTO_INCREMENT PRIMARY KEY,

    id_usuario INT NOT NULL,
    id_tarea INT,

    accion VARCHAR(50) NOT NULL,
    descripcion VARCHAR(255),

    fecha_hora DATETIME DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_auditoria_usuario
        FOREIGN KEY (id_usuario)
        REFERENCES usuario(id_usuario),

    CONSTRAINT fk_auditoria_tarea
        FOREIGN KEY (id_tarea)
        REFERENCES tarea(id_tarea)
);