<?php
class AnimalService
{
    public function __construct(
        private NotificacionAnimalService $notificador,
        private GeneradorRegistroPdfService $pdfService
    ) {}

    public function registrar(array $datos): Animal
    {
        if (empty($datos['numero_arete'])) {
            throw new \InvalidArgumentException('El arete es obligatorio.');
        }

        if ($datos['peso_inicial_kg'] <= 0) {
            throw new \InvalidArgumentException(
                'El peso inicial debe ser positivo.'
            );
        }

        $animal = Animal::create([
            'numero_arete' => $datos['numero_arete'],
            'nombre' => $datos['nombre'],
            'raza_id' => $datos['raza_id'],
            'rancho_id' => $datos['rancho_id'],
            'peso_inicial_kg' => $datos['peso_inicial_kg'],
            'fecha_nacimiento' => $datos['fecha_nacimiento'],
        ]);

        $this->notificador->enviarRegistro($animal);

        $rutaPdf = $this->pdfService->generar($animal);

        $animal->update([
            'ruta_pdf_registro' => $rutaPdf
        ]);

        return $animal;
    }
}