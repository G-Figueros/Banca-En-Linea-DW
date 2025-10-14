-- Tabla de usuarios
CREATE TABLE usuarios (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    correo VARCHAR(100) UNIQUE NULL,
    dpi VARCHAR(20) NOT NULL,
    password VARCHAR(100) NULL,
    no_cuenta VARCHAR(20) NOT NULL,
    saldo DECIMAL(10,2) DEFAULT 0.00,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de cuentas de terceros
CREATE TABLE cuentas_terceros (
    id_tercero INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    no_cuenta_tercero VARCHAR(20) NOT NULL,
    monto_maximo DECIMAL(10,2) NOT NULL,
    max_transacciones_dia INT NOT NULL,
    alias VARCHAR(50),
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario)
);

-- Tabla de transferencias
CREATE TABLE transferencias (
    id_transferencia INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    id_tercero INT NOT NULL,
    monto DECIMAL(10,2) NOT NULL,
    fecha_transferencia TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario),
    FOREIGN KEY (id_tercero) REFERENCES cuentas_terceros(id_tercero)
);

-- Tabla de cajeros
CREATE TABLE cajeros (
    id_cajero INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    usuario VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(100) NOT NULL,
    estado ENUM('ACTIVO', 'BLOQUEADO') DEFAULT 'ACTIVO',
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de adminitrador 
CREATE TABLE administrador (
    id_administrador INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    password VARCHAR(100) NOT NULL,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);