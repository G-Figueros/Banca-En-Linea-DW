DROP PROCEDURE IF EXISTS sp_registrar_usuario;
DELIMITER //
CREATE PROCEDURE sp_registrar_usuario (
    IN p_no_cuenta VARCHAR(20),
    IN p_correo VARCHAR(100),
    IN p_dpi VARCHAR(20),
    IN p_password VARCHAR(100)
)
BEGIN
    DECLARE v_existe INT DEFAULT 0;
    DECLARE v_dpi_correcto INT DEFAULT 0;
    DECLARE v_ya_tiene_usuario INT DEFAULT 0;


    SELECT COUNT(*) INTO v_existe
    FROM usuarios
    WHERE no_cuenta = p_no_cuenta;

    IF v_existe = 0 THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'La cuenta bancaria no existe. Debe ser creada por un cajero antes del registro.';
    END IF;


    SELECT COUNT(*) INTO v_dpi_correcto
    FROM usuarios
    WHERE no_cuenta = p_no_cuenta AND dpi = p_dpi;

    IF v_dpi_correcto = 0 THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'El DPI no coincide con el registrado en la cuenta.';
    END IF;


    SELECT COUNT(*) INTO v_ya_tiene_usuario
    FROM usuarios
    WHERE no_cuenta = p_no_cuenta AND (correo IS NOT NULL AND correo <> '');

    IF v_ya_tiene_usuario > 0 THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Ya existe un usuario registrado para esta cuenta.';
    END IF;


    UPDATE usuarios
    SET correo = p_correo,
        password = p_password
    WHERE no_cuenta = p_no_cuenta AND dpi = p_dpi;

END //
DELIMITER ;
