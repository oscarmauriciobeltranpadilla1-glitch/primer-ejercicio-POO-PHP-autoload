<?php

namespace controller;

use models\Cita;
use view\VistaCitas;

class ControladorCitas
{
    private VistaCitas $vista;

    public function __construct(VistaCitas $vista)
    {
        $this->vista = $vista;
    }

    public function crearYMostrarCita(): void
    {
        $cita = new Cita(101, 4, 50000);
        $this->vista->mostrarCita($cita);
    }
}