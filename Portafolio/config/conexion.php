<?php
// ===== Conexion a MySQL con PDO =====
// Datos por defecto de Laragon: usuario "root" sin contraseña.
// La base de datos se crea importando "database.sql" en phpMyAdmin.

const DB_HOST = 'localhost';
const DB_NAME = 'portafolio';
const DB_USER = 'root';
const DB_PASS = '';

function conexion(): PDO
{
    static $pdo = null;   // se reutiliza la misma conexion en toda la peticion

    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,  // los errores lanzan excepciones
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,                   // sentencias preparadas reales
        ]);
    }

    return $pdo;
}
