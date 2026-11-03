USE gestor_tareas;

INSERT INTO rol(nombre, descripcion)
VALUES
('Administrador', 'Control total del sistema'),
('Usuario', 'Usuario estándar');

INSERT INTO categoria(nombre, descripcion)
VALUES
('Académicas', 'Tareas universitarias'),
('Laborales', 'Tareas de trabajo'),
('Personales', 'Tareas personales'),
('General', 'Categoría por defecto');

INSERT INTO usuario
(id_rol,nombre,correo,contrasena,activo)
VALUES
(1,'Administrador','admin@gtweb.com','$2b$12$ov7WIaTo7n.ihQ.N370nnu/c4sbbzqsVJtPb.B8QaTjvI1HTzAUcu',1),
(2,'Usuario Demo','usuario@gtweb.com','$2b$12$tXym6mxmzpla5PWjLk70j.XlpKYbRIOVZjQrzmEnzMeJ3st9YiaCW',1);
