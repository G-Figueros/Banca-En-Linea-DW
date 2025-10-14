DELIMITER //
CREATE PROCEDURE sp_agregar_cuenta_tercero (
    IN p_id_usuario INT,
    IN p_no_cuenta_tercero VARCHAR(20),
    IN p_monto_maximo DECIMAL(10,2),
    IN p_max_transacciones_dia INT,
    IN p_alias VARCHAR(50)
)
BEGIN
    DECLARE cuenta_existente INT;

    SELECT COUNT(*) INTO cuenta_existente
    FROM usuarios WHERE no_cuenta = p_no_cuenta_tercero;

    IF cuenta_existente = 0 THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'La cuenta de tercero no existe.';
    ELSE
        INSERT INTO cuentas_terceros (id_usuario, no_cuenta_tercero, monto_maximo, max_transacciones_dia, alias)
        VALUES (p_id_usuario, p_no_cuenta_tercero, p_monto_maximo, p_max_transacciones_dia, p_alias);
    END IF;
END //
DELIMITER ;

DELIMITER //
CREATE PROCEDURE sp_transferir_tercero (
    IN p_id_usuario INT,
    IN p_id_tercero INT,
    IN p_monto DECIMAL(10,2)
)
BEGIN
    DECLARE v_monto_maximo DECIMAL(10,2);
    DECLARE v_max_transacciones INT;
    DECLARE v_transacciones_hoy INT;
    DECLARE v_saldo DECIMAL(10,2);

    SELECT monto_maximo, max_transacciones_dia
    INTO v_monto_maximo, v_max_transacciones
    FROM cuentas_terceros
    WHERE id_tercero = p_id_tercero;

    IF p_monto > v_monto_maximo THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'El monto excede el máximo permitido.';
    END IF;

    SELECT COUNT(*) INTO v_transacciones_hoy
    FROM transferencias
    WHERE id_tercero = p_id_tercero
    AND DATE(fecha_transferencia) = CURDATE();

    IF v_transacciones_hoy >= v_max_transacciones THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Se alcanzó el máximo de transacciones diarias.';
    END IF;

    SELECT saldo INTO v_saldo
    FROM usuarios WHERE id_usuario = p_id_usuario;

    IF v_saldo < p_monto THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Saldo insuficiente.';
    END IF;

    START TRANSACTION;
        UPDATE usuarios SET saldo = saldo - p_monto WHERE id_usuario = p_id_usuario;
        UPDATE usuarios u
        JOIN cuentas_terceros c ON c.no_cuenta_tercero = u.no_cuenta
        SET u.saldo = u.saldo + p_monto
        WHERE c.id_tercero = p_id_tercero;
        INSERT INTO transferencias (id_usuario, id_tercero, monto)
        VALUES (p_id_usuario, p_id_tercero, p_monto);
    COMMIT;
END //
DELIMITER ;

DELIMITER //
CREATE PROCEDURE sp_estado_cuenta (
    IN p_id_usuario INT
)
BEGIN
    SELECT 
        t.id_transferencia,
        c.alias AS cuenta_tercero,
        t.monto,
        t.fecha_transferencia
    FROM transferencias t
    JOIN cuentas_terceros c ON t.id_tercero = c.id_tercero
    WHERE t.id_usuario = p_id_usuario
    ORDER BY t.fecha_transferencia DESC;
END //
DELIMITER ;

DELIMITER //
CREATE PROCEDURE sp_listar_cuentas_terceros (
    IN p_id_usuario INT
)
BEGIN
    SELECT 
        id_tercero,
        alias,
        no_cuenta_tercero,
        monto_maximo,
        max_transacciones_dia
    FROM cuentas_terceros
    WHERE id_usuario = p_id_usuario
    ORDER BY alias ASC;
END //
DELIMITER ;

DROP PROCEDURE IF EXISTS sp_estado_cuenta;
DELIMITER //
CREATE PROCEDURE sp_estado_cuenta (
    IN p_id_usuario INT
)
BEGIN
    SELECT 
        t.id_transferencia,
        c.alias AS cuenta_tercero,
        c.no_cuenta_tercero AS no_cuenta_tercero,
        t.monto,
        t.fecha_transferencia
    FROM transferencias t
    INNER JOIN cuentas_terceros c ON t.id_tercero = c.id_tercero
    WHERE t.id_usuario = p_id_usuario
    ORDER BY t.fecha_transferencia DESC;
END //
DELIMITER ;




