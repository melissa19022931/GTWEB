Gestor de Tareas WEB
Proyecto desarrollado para el curso de Desarrollo Web de la Universidad Fidélitas.

Gestor de Tareas WEB es una aplicación orientada a la administración y seguimiento de tareas, permitiendo a los usuarios crear, organizar, asignar y monitorear actividades mediante una interfaz web moderna y responsiva.


Equipo
    Melissa Murillo Mejías
    Christian Molina Robles
    Samantha Rodriguez Huang


Descripción General
El sistema permite gestionar tareas mediante categorías, prioridades y estados, facilitando el control de actividades personales y colaborativas.

La aplicación fue desarrollada utilizando el patrón de arquitectura MVC (Modelo Vista Controlador), permitiendo una estructura organizada, mantenible y escalable.

Módulos del Proyecto:

1. Usuarios y Seguridad
Requerimientos: RF-01 al RF-05

Incluye:

Registro de usuarios
Inicio de sesión
Cierre de sesión
Recuperación de contraseña
Cambio de contraseña
Gestión de sesiones
Gestión de roles
Envío de correos mediante SMTP
Relacionados con:

RF-13 Recordatorios
RF-18 Reportes
RF-19 Historial

2. Gestión de Tareas
Requerimientos: RF-06 al RF-10, RF-12 y RF-15

Incluye:

CRUD de tareas
Gestión de prioridades
Gestión de estados
Filtros dinámicos mediante AJAX
Administración de tareas asignadas
Gestión de responsables
Relacionados con:

RF-14 Recordatorios por correo
RF-20 Administración de usuarios

3. Base Común y Categorías
Requerimiento: RF-11

Incluye:

Diseño de la arquitectura MVC.
Configuración inicial del proyecto.
Creación de la base de datos.
Scripts SQL.
Datos semilla.
Tabla de auditoría.
CRUD completo de categorías.
Integración de Bootstrap.
Estándar de programación del proyecto.
Relacionados con:

RF-16 Colaboración
RF-17 Calendario


Tecnologías Utilizadas
    Backend
    PHP 8
    MySQL
    PDO
    Frontend
    HTML5
    CSS3
    Bootstrap 5
    JavaScript
    AJAX

Herramientas
    XAMPP
    Visual Studio Code
    Git
    GitHub

Estructura del Proyecto

GTWEB/
│
├── index.php
│
├── app/
│   ├── config/
│   │   ├── config.php
│   │   └── database.php
│   │
│   ├── controller/
│   │   ├── AuthController.php
│   │   ├── HomeController.php
│   │   ├── TareaController.php
│   │   └── CategoriaController.php
│   │
│   ├── model/
│   │   ├── Usuario.php
│   │   ├── Tarea.php
│   │   ├── Categoria.php
│   │   └── Auditoria.php
│   │
│   ├── helper/
│   │   ├── Sesion.php
│   │   └── Validador.php
│   │
│   └── views/
│       ├── auth/
│       │   ├── login.php
│       │   ├── register.php
│       │   └── forgot-password.php
│       │   └── recover.php
│       │
│       ├── home/
│       ├── tareas/
│       ├── categorias/
│       ├── error/
│       │
│       ├── layout/
│           ├── header.php
│           ├── footer.php
│           ├── navbar.php
│           └── sidebar.php
│
├── assets/
│   ├── css/
│   │   ├── bootstrap.min.css
│   │   └── style.css
│   │
│   ├── js/
│   │   ├── bootstrap.bundle.min.js
│   │   ├── main.js
│   │   └── validaciones.js
│   │
│   ├── images/
│   │   ├── avatar/
│   │   ├── brand/
│   │   ├── favicon/
│   │   ├── png/
│   │   └── svg/
│   │
│   └── vendors/
│
├── database/
│   ├── 01_tablas.sql
│   ├── 02_datos.sql
│   └── 03_procedimientos.sql
│
├── README.md
├── .gitignore
└── .gitattributes

Modelo de Datos

Tablas Principales

    Tabla           	                    Descripción
Usuario	                    Información de los usuarios del sistema
Rol	                        Roles y permisos
Categoria	                Clasificación de tareas
Tarea	                    Registro principal de tareas
Asignacion_Tarea	        Relación entre usuarios y tareas
Recordatorio	            Recordatorios asociados a tareas
Recuperacion_Contrasena	    Gestión de restablecimiento de contraseña
Auditoria	                Registro de acciones realizadas en el sistema

Funcionalidades Principales:

Usuarios
    Registro
    Inicio de sesión
    Recuperación de contraseña
    Gestión de perfiles
Categorías
    Crear categoría
    Listar categorías
    Actualizar categoría
    Eliminar categoría
Tareas
    Crear tarea
    Asignar responsable
    Definir prioridad
    Actualizar estado
    Consultar tareas
    Eliminar tareas
Auditoría
    Registro de acciones realizadas
    Control de cambios
    Historial de actividades


Base de Datos
El proyecto incluye los siguientes scripts:

01_tablas.sql
Contiene:

Creación de tablas
Relaciones
Llaves primarias
Llaves foráneas
02_datos.sql
Contiene:

Roles iniciales
Categorías predeterminadas
Datos de prueba
03_procedimientos.sql
Contiene:

Procedimientos almacenados

Consultas reutilizables
Operaciones de mantenimiento
Instalación
1. Clonar el repositorio
git clone <URL_REPOSITORIO>
2. Colocar el proyecto en XAMPP
xampp/htdocs/GTWEB
3. Crear la base de datos
CREATE DATABASE gestor_tareas;
4. Ejecutar scripts
database/01_tablas.sql
database/02_datos.sql
database/03_procedimientos.sql
5. Configurar conexión
Archivo:

Copiar los archivos de ejemplo y completar con los datos propios:

- app/config/database.example.php → copiar como app/config/database.php
- app/config/correo.example.php → copiar como app/config/correo.php

app/config/database.php
Ejemplo:

$host = "localhost";
$user = "root";
$password = "";
$database = "gestor_tareas";
6. Ejecutar la aplicación
http://localhost/GTWEB
Estado Actual

Implementado:

Arquitectura MVC.
Integración de Bootstrap.
Base de datos MySQL.
CRUD de categorías.
Sistema de vistas.
Estructura de controladores.
Modelos de acceso a datos.
Auditoría básica.

Pendiente:

Colaboración entre usuarios.
Calendario de actividades.
Recordatorios automáticos.
Reportes avanzados.


Licencia
Proyecto académico desarrollado exclusivamente para fines educativos dentro del curso de Desarrollo Web de la Universidad Fidélitas.