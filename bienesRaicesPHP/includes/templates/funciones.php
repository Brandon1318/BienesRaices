<?php

// Cargar constantes y rutas
require_once __DIR__ . '/app.php';

/**
 * Incluye una plantilla por nombre usando la ruta absoluta definida en app.php
 *
 * @param string $nombre Nombre del template (sin .php)
 * @param bool $inicio Flag opcional para la plantilla header
 */
function incluirTemplate(string $nombre, bool $inicio = false){
    include TEMPLATES_URL . "/{$nombre}.php";
}


function estaAutenticado(): bool {
    session_start();

    $auth = $_SESSION['login'];
    if($auth) {
        return true;
    } 
    return false;

}