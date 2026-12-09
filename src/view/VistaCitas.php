<?php

namespace view;

use models\Cita;

class VistaCitas
{
    public function mostrarCita(Cita $cita): void
    {
        echo "El numero de la cita es: " . $cita->getNumero() . "<br>"
            . "Esta cita es de tipo: " . $cita->getTipo() . "<br>"
            . "Su tarifa normal es: " . $cita->getTarifa() . "<br>"
            . "Pero por ser de tipo " . $cita->getTipo() . " queda con un valor final de " . $cita->calcularValorFinal() . ".";
    }
}