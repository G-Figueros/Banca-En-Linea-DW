USE banca_db;

DROP PROCEDURE IF EXISTS sp_crear_cuenta;
DELIMITER //
CREATE PROCEDURE sp_crear_cuenta (
    IN p_nombre_cuenta VARCHAR(100),
    IN p_no_cuenta VARCHAR(20),
    IN p_dpi VARCHAR(20),
    IN p_monto_inicial DECIMAL(10,2)
)
BEGIN
    DECLARE v_existente INT DEFAULT 0;

    SELECT COUNT(*) INTO v_existente
    FROM usuarios
    WHERE no_cuenta = p_no_cuenta;

    IF v_existente > 0 THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Ya existe una cuenta con ese número.';
    ELSE
        INSERT INTO usuarios (correo, dpi, password, no_cuenta, saldo, fecha_creacion)
        VALUES (NULL, p_dpi, NULL, p_no_cuenta, p_monto_inicial, NOW());
    END IF;
END //
DELIMITER ;

DROP PROCEDURE IF EXISTS sp_deposito;
DELIMITER //
CREATE PROCEDURE sp_deposito (
    IN p_no_cuenta VARCHAR(20),
    IN p_monto DECIMAL(10,2)
)
BEGIN
    DECLARE v_existe INT DEFAULT 0;

    SELECT COUNT(*) INTO v_existe
    FROM usuarios
    WHERE no_cuenta = p_no_cuenta;

    IF v_existe = 0 THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'La cuenta indicada no existe.';
    ELSE
        UPDATE usuarios
        SET saldo = saldo + p_monto
        WHERE no_cuenta = p_no_cuenta;
    END IF;
END //
DELIMITER ;

DROP PROCEDURE IF EXISTS sp_retiro;
DELIMITER //
CREATE PROCEDURE sp_retiro (
    IN p_no_cuenta VARCHAR(20),
    IN p_monto DECIMAL(10,2)
)
BEGIN
    DECLARE v_saldo DECIMAL(10,2);
    DECLARE v_existe INT DEFAULT 0;

    SELECT COUNT(*) INTO v_existe
    FROM usuarios
    WHERE no_cuenta = p_no_cuenta;

    IF v_existe = 0 THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'La cuenta indicada no existe.';
    ELSE
        SELECT saldo INTO v_saldo
        FROM usuarios WHERE no_cuenta = p_no_cuenta;

        IF v_saldo < p_monto THEN
            SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Saldo insuficiente para realizar el retiro.';
        ELSE
            UPDATE usuarios
            SET saldo = saldo - p_monto
            WHERE no_cuenta = p_no_cuenta;
        END IF;
    END IF;
END //
DELIMITER ;
