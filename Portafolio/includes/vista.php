<?php
// ===== Ayudante para mostrar vistas =====
// Las vistas (carpeta vistas/) solo tienen HTML: reciben sus datos en un arreglo.
// Ejemplo:  vista('perfil', ['cuenta' => $usuario]);

function vista(string $nombre, array $datos = []): void
{
    // solo nombres simples (letras, numeros, guion): nunca una ruta escrita por el usuario
    if (!preg_match('/^[a-z0-9_-]+$/', $nombre)) {
        throw new InvalidArgumentException('Nombre de vista no valido.');
    }
    extract($datos, EXTR_SKIP);
    require __DIR__ . '/../vistas/' . $nombre . '.php';
}
