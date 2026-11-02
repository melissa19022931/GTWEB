USE gestor_tareas;

INSERT INTO rol(nombre, descripcion)
VALUES
('Administrador', 'Control total del sistema'),
('Usuario', 'Usuario estándar');

INSERT INTO categoria(nombre, descripcion)
VALUES
('Académicas', 'Tareas universitarias'),
('Laborales', 'Tareas de trabajo'),
('Personales', 'Tareas personales');

INSERT INTO usuario
(id_rol,nombre,correo,contrasena,activo)
VALUES
(1,'Administrador','admin@gtweb.com','Admin123',1),
(2,'Usuario Demo','usuario@gtweb.com','Usuario123',1);