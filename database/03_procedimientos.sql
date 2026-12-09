USE gestor_tareas;

DELIMITER $$

-- ============================
-- AUDITORÍA
-- ============================

DROP PROCEDURE IF EXISTS sp_auditoria_registrar$$

CREATE PROCEDURE sp_auditoria_registrar(
    IN p_id_usuario INT,
    IN p_id_tarea INT,
    IN p_tipo VARCHAR(50),
    IN p_descripcion VARCHAR(255)
)
BEGIN
    INSERT INTO auditoria (
        id_usuario,
        id_tarea,
        accion,
        descripcion,
        fecha_hora
    )
    VALUES (
        p_id_usuario,
        p_id_tarea,
        p_tipo,
        p_descripcion,
        NOW()
    );
END$$

-- ============================
-- CATEGORÍAS
-- ============================

DROP PROCEDURE IF EXISTS sp_categoria_listar$$

CREATE PROCEDURE sp_categoria_listar()
BEGIN
    SELECT
        c.id_categoria,
        c.nombre,
        c.descripcion,
        (
            SELECT COUNT(*)
            FROM tarea t
            WHERE t.id_categoria = c.id_categoria
        ) AS total_tareas
    FROM categoria c
    ORDER BY c.nombre;
END$$


DROP PROCEDURE IF EXISTS sp_categoria_obtener$$

CREATE PROCEDURE sp_categoria_obtener(IN p_id INT)
BEGIN
    SELECT
        id_categoria,
        nombre,
        descripcion
    FROM categoria
    WHERE id_categoria = p_id;
END$$


DROP PROCEDURE IF EXISTS sp_categoria_crear$$

CREATE PROCEDURE sp_categoria_crear(
    IN p_nombre VARCHAR(60),
    IN p_descripcion VARCHAR(255)
)
BEGIN
    IF EXISTS (
        SELECT 1
        FROM categoria
        WHERE nombre = p_nombre
    ) THEN

        SELECT
            'DUPLICADO' AS resultado,
            0 AS id_categoria;

    ELSE

        INSERT INTO categoria (
            nombre,
            descripcion
        )
        VALUES (
            p_nombre,
            p_descripcion
        );

        SELECT
            'OK' AS resultado,
            LAST_INSERT_ID() AS id_categoria;

    END IF;
END$$


DROP PROCEDURE IF EXISTS sp_categoria_editar$$

CREATE PROCEDURE sp_categoria_editar(
    IN p_id INT,
    IN p_nombre VARCHAR(60),
    IN p_descripcion VARCHAR(255)
)
BEGIN
    IF NOT EXISTS (
        SELECT 1
        FROM categoria
        WHERE id_categoria = p_id
    ) THEN

        SELECT 'NO_EXISTE' AS resultado;

    ELSEIF EXISTS (
        SELECT 1
        FROM categoria
        WHERE nombre = p_nombre
        AND id_categoria <> p_id
    ) THEN

        SELECT 'DUPLICADO' AS resultado;

    ELSE

        UPDATE categoria
        SET
            nombre = p_nombre,
            descripcion = p_descripcion
        WHERE id_categoria = p_id;

        SELECT 'OK' AS resultado;

    END IF;
END$$


DROP PROCEDURE IF EXISTS sp_categoria_eliminar$$

CREATE PROCEDURE sp_categoria_eliminar(IN p_id INT)
BEGIN
    DECLARE v_nombre VARCHAR(60);

    SELECT nombre
    INTO v_nombre
    FROM categoria
    WHERE id_categoria = p_id;

    IF v_nombre IS NULL THEN

        SELECT 'NO_EXISTE' AS resultado;

    ELSEIF v_nombre = 'General' THEN

        SELECT 'PROTEGIDA' AS resultado;

    ELSEIF EXISTS (
        SELECT 1
        FROM tarea
        WHERE id_categoria = p_id
    ) THEN

        SELECT 'CON_TAREAS' AS resultado;

    ELSE

        DELETE FROM categoria
        WHERE id_categoria = p_id;

        SELECT 'OK' AS resultado;

    END IF;
END$$


DROP PROCEDURE IF EXISTS sp_categoria_reasignar_eliminar$$

CREATE PROCEDURE sp_categoria_reasignar_eliminar(
    IN p_id INT,
    IN p_destino INT
)
BEGIN
    DECLARE v_nombre VARCHAR(60);

    SELECT nombre
    INTO v_nombre
    FROM categoria
    WHERE id_categoria = p_id;

    IF v_nombre IS NULL THEN

        SELECT 'NO_EXISTE' AS resultado;

    ELSEIF v_nombre = 'General' THEN

        SELECT 'PROTEGIDA' AS resultado;

    ELSEIF p_destino = p_id
        OR NOT EXISTS (
            SELECT 1
            FROM categoria
            WHERE id_categoria = p_destino
        ) THEN

        SELECT 'DESTINO_INVALIDO' AS resultado;

    ELSE

        UPDATE tarea
        SET id_categoria = p_destino
        WHERE id_categoria = p_id;

        DELETE FROM categoria
        WHERE id_categoria = p_id;

        SELECT 'OK' AS resultado;

    END IF;
END$$

-- ============================
-- USUARIOS
-- ============================

DROP PROCEDURE IF EXISTS sp_usuario_por_correo$$

CREATE PROCEDURE sp_usuario_por_correo(
    IN p_correo VARCHAR(120)
)
BEGIN
    SELECT
        u.id_usuario,
        u.id_rol,
        u.nombre,
        u.correo,
        u.contrasena,
        u.activo,
        r.nombre AS rol
    FROM usuario u
    INNER JOIN rol r
        ON u.id_rol = r.id_rol
    WHERE u.correo = p_correo;
END$$


DROP PROCEDURE IF EXISTS sp_usuario_por_id$$

CREATE PROCEDURE sp_usuario_por_id(
    IN p_id_usuario INT
)
BEGIN
    SELECT
        u.id_usuario,
        u.id_rol,
        u.nombre,
        u.correo,
        u.contrasena,
        u.activo,
        r.nombre AS rol
    FROM usuario u
    INNER JOIN rol r
        ON u.id_rol = r.id_rol
    WHERE u.id_usuario = p_id_usuario;
END$$


DROP PROCEDURE IF EXISTS sp_usuario_crear$$

CREATE PROCEDURE sp_usuario_crear(
    IN p_nombre VARCHAR(100),
    IN p_correo VARCHAR(120),
    IN p_contrasena VARCHAR(255)
)
BEGIN
    DECLARE v_id_rol INT;

    IF EXISTS (
        SELECT 1
        FROM usuario
        WHERE correo = p_correo
    ) THEN

        SELECT
            'DUPLICADO' AS resultado,
            0 AS id_usuario;

    ELSE

        SELECT id_rol
        INTO v_id_rol
        FROM rol
        WHERE nombre = 'Usuario'
        LIMIT 1;

        INSERT INTO usuario (
            id_rol,
            nombre,
            correo,
            contrasena,
            activo,
            fecha_registro
        )
        VALUES (
            v_id_rol,
            p_nombre,
            p_correo,
            p_contrasena,
            1,
            NOW()
        );

        SELECT
            'OK' AS resultado,
            LAST_INSERT_ID() AS id_usuario;

    END IF;
END$$


DROP PROCEDURE IF EXISTS sp_usuario_actualizar_clave$$

CREATE PROCEDURE sp_usuario_actualizar_clave(
    IN p_id_usuario INT,
    IN p_contrasena VARCHAR(255)
)
BEGIN
    IF EXISTS (
        SELECT 1
        FROM usuario
        WHERE id_usuario = p_id_usuario
    ) THEN

        UPDATE usuario
        SET contrasena = p_contrasena
        WHERE id_usuario = p_id_usuario;

        SELECT 'OK' AS resultado;

    ELSE

        SELECT 'NO_EXISTE' AS resultado;

    END IF;
END$$

-- ============================
-- TAREAS
-- ============================

DROP PROCEDURE IF EXISTS sp_tarea_editar$$

CREATE PROCEDURE sp_tarea_editar(
    IN p_id           INT,
    IN p_id_usuario   INT,
    IN p_es_admin     TINYINT,
    IN p_id_categoria INT,
    IN p_titulo       VARCHAR(150),
    IN p_descripcion  TEXT,
    IN p_prioridad    VARCHAR(10),
    IN p_fecha        DATETIME
)
BEGIN
    DECLARE v_creador INT DEFAULT NULL;

    SELECT id_usuario_creador
      INTO v_creador
      FROM tarea
     WHERE id_tarea = p_id;

    IF v_creador IS NULL THEN
        SELECT 'NO_EXISTE' AS resultado;
    ELSEIF NOT (p_es_admin = 1 OR v_creador = p_id_usuario) THEN
        SELECT 'SIN_PERMISO' AS resultado;
    ELSEIF NOT EXISTS (
        SELECT 1
          FROM categoria
         WHERE id_categoria = p_id_categoria
    ) THEN
        SELECT 'CATEGORIA_INVALIDA' AS resultado;
    ELSE
        UPDATE tarea
           SET id_categoria      = p_id_categoria,
               titulo            = p_titulo,
               descripcion       = NULLIF(p_descripcion, ''),
               prioridad         = p_prioridad,
               fecha_vencimiento = p_fecha
         WHERE id_tarea = p_id;

        SELECT 'OK' AS resultado;
    END IF;
END$$

-- ============================
-- CALENDARIO
-- ============================

DROP PROCEDURE IF EXISTS sp_calendario_eventos$$

CREATE PROCEDURE sp_calendario_eventos(
    IN p_id_usuario INT,
    IN p_es_admin   TINYINT,
    IN p_desde      DATE,
    IN p_hasta      DATE
)
BEGIN
    SELECT 'tarea' AS tipo,
           t.id_tarea,
           NULL AS id_recordatorio,
           t.titulo,
           t.fecha_vencimiento AS fecha,
           t.estado,
           t.prioridad,
           NULL AS mensaje,
           (t.estado <> 'Completada' AND t.fecha_vencimiento < NOW()) AS vencida
      FROM tarea t
     WHERE t.fecha_vencimiento IS NOT NULL
       AND t.fecha_vencimiento >= p_desde
       AND t.fecha_vencimiento < DATE_ADD(p_hasta, INTERVAL 1 DAY)
       AND (p_es_admin = 1
            OR t.id_usuario_creador = p_id_usuario
            OR EXISTS (
                SELECT 1
                  FROM asignacion_tarea a
                 WHERE a.id_tarea = t.id_tarea
                   AND a.id_usuario = p_id_usuario
            ))
    UNION ALL
    SELECT 'recordatorio',
           r.id_tarea,
           r.id_recordatorio,
           t.titulo,
           r.fecha_hora,
           t.estado,
           t.prioridad,
           r.mensaje,
           (t.estado <> 'Completada'
            AND t.fecha_vencimiento IS NOT NULL
            AND t.fecha_vencimiento < NOW())
      FROM recordatorio r
      JOIN tarea t ON t.id_tarea = r.id_tarea
     WHERE r.id_usuario = p_id_usuario
       AND r.fecha_hora >= p_desde
       AND r.fecha_hora < DATE_ADD(p_hasta, INTERVAL 1 DAY)
    ORDER BY fecha;
END$$



DELIMITER ;