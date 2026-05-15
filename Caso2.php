<?php
namespace App\Services;

use InvalidArgumentException;
use App\Contracts\GeneradorReporteInterface;

class ReporteService {
    // Podemos usar un array de "estrategias"
    protected $generadores = [];

    public function registrarGenerador(string $tipo, GeneradorReporteInterface $generador) {
        $this->generadores[$tipo] = $generador;
    }

    public function generar(string $tipo, int $ranchoId): array {
        if (!isset($this->generadores[$tipo])) {
            throw new InvalidArgumentException("Tipo de reporte desconocido: {$tipo}");
        }

        // El servicio ya no sabe CÓMO se genera cada reporte, solo lo ejecuta.
        return $this->generadores[$tipo]->generar($ranchoId);
    }
}