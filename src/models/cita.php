<?php

namespace models;

class Cita
{
    private int $numero;
    private int $tipo;
    private float $tarifa;
    private float $valorFinal;

    public function __construct(int $numero, int $tipo, float $tarifa)
    {
        $this->numero = $numero;
        $this->tipo = $tipo;
        $this->tarifa = $tarifa;
        $this->valorFinal = $this->calcularValorFinal();
    }

    public function getNumero(): int
    {
        return $this->numero;
    }

    public function getTipo(): string
    {
        if ($this->tipo >= 1 && $this->tipo <= 3) {
            return 'general';
        } elseif ($this->tipo === 4 || $this->tipo === 5) {
            return 'especialista';
        }

        return 'desconocido';
    }

    public function getTarifa(): float
    {
        return $this->tarifa;
    }

    public function calcularValorFinal(): float
    {
        $tipoTexto = $this->getTipo();

        if ($tipoTexto === 'especialista') {
            $this->valorFinal = $this->tarifa + ($this->tarifa * 0.50);
        } elseif ($tipoTexto === 'general') {
            $this->valorFinal = $this->tarifa - ($this->tarifa * 0.50);
        } else {
            $this->valorFinal = $this->tarifa;
        }

        return $this->valorFinal;
    }
}