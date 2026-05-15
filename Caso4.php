<?php
namespace App\Contracts;

use App\Domain\Animal;
use App\Domain\RegistroPeso;

interface IAnimalReader
{
    public function buscarPorArete(string $arete): ?Animal;
    public function listarPorRancho(int $ranchoId): array;
}

interface IAnimalWriter
{
    public function crear(array $datos): Animal;
    public function actualizar(int $id, array $datos): Animal;
    public function eliminar(int $id): void;
}

interface IRegistroPesoWriter
{
    public function agregarRegistroPeso(int $animalId, RegistroPeso $registro): void;
    public function asignarFotografia(int $registroId, string $urlFoto): void;
}

interface IEstadisticasReader
{
    public function obtenerHistorialPeso(int $animalId): array;
    public function calcularEstadisticasRancho(int $ranchoId): array;
}

namespace App\Services;

use App\Contracts\IAnimalReader;
use App\Contracts\IEstadisticasReader;
use App\Domain\Animal;

class ReportadorSoloLectura implements IAnimalReader, IEstadisticasReader
{
    public function buscarPorArete(string $arete): ?Animal { return null; }
    public function listarPorRancho(int $ranchoId): array { return []; }
    public function obtenerHistorialPeso(int $animalId): array { return []; }
    public function calcularEstadisticasRancho(int $ranchoId): array { return []; }
}
