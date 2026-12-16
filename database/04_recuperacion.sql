USE gestor_tareas;

-- MariaDB 10.4 (XAMPP). No elimina las tablas ni sus datos.
ALTER TABLE recuperacion_contrasena
    ADD COLUMN IF NOT EXISTS intentos TINYINT UNSIGNED NOT NULL DEFAULT 0;

DELIMITER $$

DROP PROCEDURE IF EXISTS sp_recuperacion_crear$$
CREATE PROCEDURE sp_recuperacion_crear(
    IN p_id_usuario INT,
    IN p_token VARCHAR(255)
)
BEGIN
    DECLARE v_usuario INT DEFAULT NULL;
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        RESIGNAL;
    END;

    START TRANSACTION;
    SELECT id_usuario INTO v_usuario
    FROM usuario
    WHERE id_usuario = p_id_usuario AND activo = 1
    FOR UPDATE;

    IF v_usuario IS NULL THEN
        ROLLBACK;
        SELECT 'NO_EXISTE' AS resultado;
    ELSEIF EXISTS (
        SELECT 1 FROM recuperacion_contrasena
        WHERE id_usuario = v_usuario
          AND fecha_expiracion > DATE_ADD(NOW(), INTERVAL 14 MINUTE)
    ) THEN
        COMMIT;
        SELECT 'ESPERAR' AS resultado;
    ELSE
        UPDATE recuperacion_contrasena
        SET utilizado = 1
        WHERE id_usuario = v_usuario AND utilizado = 0;

        INSERT INTO recuperacion_contrasena
            (id_usuario, token, fecha_expiracion, utilizado, intentos)
        VALUES (v_usuario, p_token, DATE_ADD(NOW(), INTERVAL 15 MINUTE), 0, 0);

        COMMIT;
        SELECT 'OK' AS resultado;
    END IF;
END$$

DROP PROCEDURE IF EXISTS sp_recuperacion_validar$$
CREATE PROCEDURE sp_recuperacion_validar(IN p_correo VARCHAR(120))
BEGIN
    DECLARE v_usuario INT DEFAULT NULL;
    DECLARE v_recuperacion INT DEFAULT NULL;
    DECLARE v_token VARCHAR(255);
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        RESIGNAL;
    END;

    START TRANSACTION;
    SELECT id_usuario INTO v_usuario
    FROM usuario
    WHERE correo = p_correo AND activo = 1
    FOR UPDATE;

    IF v_usuario IS NOT NULL THEN
        SELECT id_recuperacion, token INTO v_recuperacion, v_token
        FROM recuperacion_contrasena
        WHERE id_usuario = v_usuario AND utilizado = 0
          AND fecha_expiracion > NOW() AND intentos < 5
        ORDER BY id_recuperacion DESC LIMIT 1
        FOR UPDATE;
    END IF;

    IF v_recuperacion IS NULL THEN
        COMMIT;
        SELECT 'INVALIDO' AS resultado;
    ELSE
        UPDATE recuperacion_contrasena
        SET intentos = intentos + 1
        WHERE id_recuperacion = v_recuperacion;
        COMMIT;
        SELECT 'OK' AS resultado, v_usuario AS id_usuario,
               v_recuperacion AS id_recuperacion, v_token AS token;
    END IF;
END$$

DROP PROCEDURE IF EXISTS sp_recuperacion_utilizar$$
CREATE PROCEDURE sp_recuperacion_utilizar(
    IN p_id_usuario INT,
    IN p_id_recuperacion INT,
    IN p_contrasena VARCHAR(255)
)
BEGIN
    DECLARE v_usuario INT DEFAULT NULL;
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        RESIGNAL;
    END;

    START TRANSACTION;
    SELECT id_usuario INTO v_usuario
    FROM usuario
    WHERE id_usuario = p_id_usuario AND activo = 1
    FOR UPDATE;

    IF v_usuario IS NULL THEN
        ROLLBACK;
        SELECT 'INVALIDO' AS resultado;
    ELSE
        UPDATE recuperacion_contrasena
        SET utilizado = 1
        WHERE id_recuperacion = p_id_recuperacion
          AND id_usuario = v_usuario AND utilizado = 0
          AND fecha_expiracion > NOW() AND intentos BETWEEN 1 AND 5;

        IF ROW_COUNT() <> 1 THEN
            ROLLBACK;
            SELECT 'INVALIDO' AS resultado;
        ELSE
            UPDATE usuario SET contrasena = p_contrasena
            WHERE id_usuario = v_usuario;

            UPDATE recuperacion_contrasena SET utilizado = 1
            WHERE id_usuario = v_usuario AND utilizado = 0;

            INSERT INTO auditoria (id_usuario, id_tarea, accion, descripcion)
            VALUES (v_usuario, NULL, 'RECUPERAR_CLAVE', 'Restableció su contraseña');

            COMMIT;
            SELECT 'OK' AS resultado;
        END IF;
    END IF;
END$$

DELIMITER ;
