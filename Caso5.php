<?php
namespace App\DTO;

class EstimacionRequest
{
    public function __construct(
        public readonly array  $urlsFotos,
        public readonly string $razaNombre,
        public readonly int    $edadMeses,
    ) {}
}

class EstimacionResultado
{
    public function __construct(
        public readonly float  $pesoEstimadoKg,
        public readonly float  $confianza,
        public readonly string $metodo,
    ) {}
}

namespace App\Contracts;

use App\DTO\EstimacionRequest;
use App\DTO\EstimacionResultado;

interface EstimadorPesoMLInterface
{
    public function estimar(EstimacionRequest $request): EstimacionResultado;
}

namespace App\Infrastructure;

use App\Contracts\EstimadorPesoMLInterface;
use App\DTO\EstimacionRequest;
use App\DTO\EstimacionResultado;
use Illuminate\Support\Facades\Http;

class YoloV8HttpEstimador implements EstimadorPesoMLInterface
{
    public function __construct(
        private readonly string $baseUrl,
        private readonly int    $timeoutSegundos = 30,
    ) {}

    public function estimar(EstimacionRequest $request): EstimacionResultado
    {
        $respuesta = Http::timeout($this->timeoutSegundos)
            ->post($this->baseUrl . '/estimate', [
                'image_urls' => $request->urlsFotos,
                'breed'      => $request->razaNombre,
                'age_months' => $request->edadMeses,
            ]);

        if (!$respuesta->successful()) {
            throw new \RuntimeException('El servicio de estimación ML no respondió correctamente.');
        }

        $datos = $respuesta->json();

        return new EstimacionResultado(
            pesoEstimadoKg: (float) $datos['estimated_weight_kg'],
            confianza:      (float) $datos['confidence'],
            metodo:         'yolov8',
        );
    }
}

namespace App\Services;

use App\Contracts\EstimadorPesoMLInterface;
use App\DTO\EstimacionRequest;
use App\Models\Animal;
use App\Models\RegistroPeso;

class EstimadorPesoService
{
    public function __construct(
        private readonly EstimadorPesoMLInterface $estimadorML
    ) {}

    public function estimar(int $animalId, array $urlsFotos): RegistroPeso
    {
        if (empty($urlsFotos)) {
            throw new \InvalidArgumentException('Se requiere al menos una fotografía.');
        }

        if (count($urlsFotos) > 5) {
            throw new \InvalidArgumentException('Máximo 5 fotografías por sesión.');
        }

        $animal = Animal::findOrFail($animalId);

        $resultado = $this->estimadorML->estimar(new EstimacionRequest(
            urlsFotos:  $urlsFotos,
            razaNombre: $animal->raza->nombre,
            edadMeses:  $animal->calcularEdadEnMeses(),
        ));

        return RegistroPeso::create([
            'animal_id'            => $animalId,
            'peso_kg'              => $resultado->pesoEstimadoKg,
            'confianza_porcentaje' => $resultado->confianza * 100,
            'metodo_estimacion'    => $resultado->metodo,
            'fecha'                => now(),
        ]);
    }
}
