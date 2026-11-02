CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_listar_categorias`()
BEGIN
    SELECT *
    FROM categoria;
END

CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_insertar_categoria`(
    IN p_nombre VARCHAR(50),
    IN p_descripcion VARCHAR(150)
)
BEGIN
    INSERT INTO categoria
    (
        nombre,
        descripcion
    )
    VALUES
    (
        p_nombre,
        p_descripcion
    );
END

CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_eliminar_categoria`(
    IN p_id_categoria INT
)
BEGIN
    DELETE FROM categoria
    WHERE id_categoria = p_id_categoria;
END

CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_actualizar_categoria`(
    IN p_id_categoria INT,
    IN p_nombre VARCHAR(50),
    IN p_descripcion VARCHAR(150)
)
BEGIN
    UPDATE categoria
    SET
        nombre = p_nombre,
        descripcion = p_descripcion
    WHERE id_categoria = p_id_categoria;
END

CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_buscar_categoria`(
    IN p_id_categoria INT
)
BEGIN
    SELECT *
    FROM categoria
    WHERE id_categoria = p_id_categoria;
END