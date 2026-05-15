<?php

namespace App\Domain;

class Animal
{
    /** @var RegistroPeso[] */
    protected array $registrosPeso = [];
    protected ?float $pesoInicialKg;

    public function __construct(
        protected string  $numeroArete,
        protected string  $nombre,
        protected int     $razaId,
        protected int     $ranchoId,
        protected ?string $fechaNacimiento = null,
        ?float            $pesoInicialKg = null
    ) {
        $this->pesoInicialKg = $pesoInicialKg;
    }

    public function getNumeroArete(): string
    {
        return $this->numeroArete;
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function getPesoInicialKg(): ?float
    {
        return $this->pesoInicialKg;
    }

    public function tieneRegistrosDePeso(): bool
    {
        return !empty($this->registrosPeso);
    }

    /**
     * Contrato: todo Animal acepta registros de peso sin lanzar excepciones.
     * El primer registro fija pesoInicialKg si aún era null.
     */
    public function agregarRegistroPeso(RegistroPeso $registro): void
    {
        $this->registrosPeso[] = $registro;

        if ($this->pesoInicialKg === null) {
            $this->pesoInicialKg = $registro->getPesoKg();
        }
    }

    /**
     * Contrato: float cuando hay >=2 registros; null cuando faltan datos.
     */
    public function calcularGananciaDiariaPromedio(): ?float
    {
        if (count($this->registrosPeso) < 2) {
            return null;
        }

        $primero = $this->registrosPeso[0];
        $ultimo  = $this->registrosPeso[count($this->registrosPeso) - 1];

        $dias = $primero->getFecha()->diffInDays($ultimo->getFecha());
        if ($dias === 0) {
            return null;
        }

        return ($ultimo->getPesoKg() - $primero->getPesoKg()) / $dias;
    }

    /**
     * Contrato: float dentro del rango 1.0–9.0 si hay datos suficientes;
     * null si no se puede calcular. Nunca un valor fuera de rango.
     */
    public function calcularIndiceCondicionCorporal(): ?float
    {
        if (!$this->tieneRegistrosDePeso()) {
            return null;
        }

        // ... fórmula real del ICC en función de peso, raza, edad, etc.
        $icc = 5.0;

        return max(1.0, min(9.0, $icc));
    }
}