<?php

use controller\ControladorCitas;
use view\VistaCitas;

spl_autoload_register(function (string $class) {
    $path = str_replace('\\', '/', $class) . '.php';
    $path = __DIR__ . '/src/' . $path;
    require_once $path;
});

$vista = new VistaCitas();
$controller = new ControladorCitas($vista);
$controller->crearYMostrarCita();