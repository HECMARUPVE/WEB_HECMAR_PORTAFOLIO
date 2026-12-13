-- ===== Base de datos del portafolio =====
-- Como usarlo: Laragon > Database (phpMyAdmin) > pestaña "Importar" > elegir este archivo > Continuar.
-- Si ya tenias la base creada antes del panel de administrador, importa "migracion_admin.sql".

CREATE DATABASE IF NOT EXISTS portafolio
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE portafolio;

-- Roles: 1 = administrador, 2 = usuario estandar
CREATE TABLE IF NOT EXISTS roles (
    id      TINYINT UNSIGNED NOT NULL,
    nombre  VARCHAR(30)      NOT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO roles (id, nombre) VALUES
    (1, 'Administrador'),
    (2, 'Usuario estandar');

CREATE TABLE IF NOT EXISTS usuarios (
    id         INT UNSIGNED     NOT NULL AUTO_INCREMENT,
    nombre     VARCHAR(100)     NOT NULL,
    correo     VARCHAR(150)     NOT NULL,
    password   VARCHAR(255)     NOT NULL,          -- hash bcrypt de password_hash()
    id_rol     TINYINT UNSIGNED NOT NULL DEFAULT 2, -- 1 administrador, 2 estandar
    estado     TINYINT(1)       NOT NULL DEFAULT 1, -- 1 activo, 0 desactivado
    creado_en  TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uk_usuarios_correo (correo),          -- correo unico
    KEY idx_usuarios_rol (id_rol),
    CONSTRAINT fk_usuarios_rol FOREIGN KEY (id_rol) REFERENCES roles (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Para volver administrador a tu cuenta (cambia el correo por el tuyo):
-- UPDATE usuarios SET id_rol = 1 WHERE correo = 'tu_correo@ejemplo.com';
