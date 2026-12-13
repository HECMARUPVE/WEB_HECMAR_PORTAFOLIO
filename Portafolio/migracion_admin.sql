-- ===== Migracion: panel de administrador =====
-- Usalo SOLO si la tabla "usuarios" ya existia (sin id_rol ni estado).
-- Laragon > Database (phpMyAdmin) > base "portafolio" > pestaña "Importar" > este archivo.

USE portafolio;

CREATE TABLE IF NOT EXISTS roles (
    id      TINYINT UNSIGNED NOT NULL,
    nombre  VARCHAR(30)      NOT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO roles (id, nombre) VALUES
    (1, 'Administrador'),
    (2, 'Usuario estandar');

ALTER TABLE usuarios
    ADD COLUMN id_rol TINYINT UNSIGNED NOT NULL DEFAULT 2 AFTER password,
    ADD COLUMN estado TINYINT(1)       NOT NULL DEFAULT 1 AFTER id_rol,
    ADD KEY idx_usuarios_rol (id_rol),
    ADD CONSTRAINT fk_usuarios_rol FOREIGN KEY (id_rol) REFERENCES roles (id);

-- Vuelve administrador a tu cuenta (cambia el correo por el tuyo) para poder entrar a admin.php:
-- UPDATE usuarios SET id_rol = 1 WHERE correo = 'tu_correo@ejemplo.com';
