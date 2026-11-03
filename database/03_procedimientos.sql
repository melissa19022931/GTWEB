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
        tipo_accion,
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

DELIMITER ;