DELIMITER //
CREATE PROCEDURE sp_login_usuario (
    IN p_correo VARCHAR(100),
    IN p_password VARCHAR(100)
)
BEGIN

    SELECT id_usuario, correo, password
    FROM usuarios
    WHERE correo = p_correo
      AND password = p_password
    LIMIT 1;
END //
DELIMITER ;

DROP PROCEDURE IF EXISTS sp_login_cajero;
DELIMITER //
CREATE PROCEDURE sp_login_cajero (
    IN p_usuario VARCHAR(50),
    IN p_password VARCHAR(100)
)
BEGIN
    SELECT id_cajero, nombre, usuario, estado
    FROM cajeros
    WHERE usuario = p_usuario
      AND password = p_password
      AND estado = 'ACTIVO'
    LIMIT 1;
END //
DELIMITER ;