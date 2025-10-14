DELIMITER $$

CREATE PROCEDURE sp_login_administrador(
    IN p_nombre VARCHAR(100),
    IN p_password VARCHAR(100)
)
BEGIN
    SELECT * 
    FROM administrador 
    WHERE nombre = p_nombre 
      AND password = p_password;
END$$


CREATE PROCEDURE sp_listar_cajeros()
BEGIN
    SELECT 
        id_cajero, 
        nombre, 
        usuario, 
        CASE 
            WHEN estado = 1 THEN 'Activo' 
            ELSE 'Bloqueado' 
        END AS estado
    FROM cajeros;
END$$


CREATE PROCEDURE sp_agregar_cajero(
    IN p_nombre VARCHAR(100), 
    IN p_usuario VARCHAR(100), 
    IN p_clave VARCHAR(100)
)
BEGIN
    INSERT INTO cajeros (nombre, usuario, password, estado, fecha_creacion)
    VALUES (p_nombre, p_usuario, p_clave, 1, NOW());
END$$


CREATE PROCEDURE sp_cambiar_estado_cajero(
    IN p_id INT, 
    IN p_accion VARCHAR(20)
)
BEGIN
    IF p_accion = 'Bloquear' THEN
        UPDATE cajeros 
        SET estado = 0 
        WHERE id_cajero = p_id;
    ELSE
        UPDATE cajeros
        SET estado = 1 
        WHERE id_cajero = p_id;
    END IF;
END$$


CREATE PROCEDURE sp_resumen_transferencias()
BEGIN
    SELECT
        (SELECT COUNT(*) FROM cuentas_terceros WHERE DATE(fecha_creacion) = CURDATE()) AS cuentas_hoy,
        (SELECT COUNT(*) FROM usuarios WHERE DATE(fecha_creacion) = CURDATE()) AS usuarios_hoy,
        (SELECT COUNT(*) FROM transferencias) AS transferencias;
END$$

DELIMITER ;
