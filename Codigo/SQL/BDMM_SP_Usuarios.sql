DELIMITER //

CREATE PROCEDURE sp_insert_usuario(
    IN p_nombre_completo VARCHAR(100),
    IN p_fecha_nacimiento DATE,
    IN p_foto MEDIUMBLOB,
    IN p_genero ENUM('Masculino','Femenino','Otro'),
    IN p_pais_nacimiento VARCHAR(50),
    IN p_nacionalidad VARCHAR(50),
    IN p_correo_electronico VARCHAR(100),
    IN p_contrasena VARCHAR(255)
)
BEGIN
    INSERT INTO usuarios (
        nombre_completo,
        fecha_nacimiento,
        foto,
        genero,
        pais_nacimiento,
        nacionalidad,
        correo_electronico,
        contrasena
    )
    VALUES (
        p_nombre_completo,
        p_fecha_nacimiento,
        p_foto,
        p_genero,
        p_pais_nacimiento,
        p_nacionalidad,
        p_correo_electronico,
        p_contrasena
    );
END //

DELIMITER ;

DELIMITER //

CREATE PROCEDURE sp_update_usuario(
    IN p_id_usuario INT,
    IN p_nombre_completo VARCHAR(100),
    IN p_fecha_nacimiento DATE,
    IN p_foto MEDIUMBLOB,
    IN p_genero ENUM('Masculino','Femenino','Otro'),
    IN p_pais_nacimiento VARCHAR(50),
    IN p_nacionalidad VARCHAR(50),
    IN p_correo_electronico VARCHAR(100)
)
BEGIN
    UPDATE usuarios
    SET 
        nombre_completo = p_nombre_completo,
        fecha_nacimiento = p_fecha_nacimiento,
        foto = p_foto,
        genero = p_genero,
        pais_nacimiento = p_pais_nacimiento,
        nacionalidad = p_nacionalidad,
        correo_electronico = p_correo_electronico
    WHERE id_usuario = p_id_usuario;
END //

DELIMITER ;

DELIMITER //

CREATE PROCEDURE sp_delete_usuario(
    IN p_id_usuario INT
)
BEGIN
    DELETE FROM usuarios
    WHERE id_usuario = p_id_usuario;
END //

DELIMITER ;

DELIMITER //

CREATE PROCEDURE sp_select_usuarios()
BEGIN
    SELECT 
        id_usuario,
        nombre_completo,
        fecha_nacimiento,
        genero,
        pais_nacimiento,
        nacionalidad,
        correo_electronico,
        fecha_registro
    FROM usuarios
    ORDER BY nombre_completo;
END //

DELIMITER ;
