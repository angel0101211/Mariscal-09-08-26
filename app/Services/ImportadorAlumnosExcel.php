<?php

namespace App\Services;

use App\Models\Alumno;
use OpenSpout\Reader\XLSX\Reader;

class ImportadorAlumnosExcel
{
    /**
     * Columnas esperadas, en este orden, tal como se generan en la plantilla.
     */
    private const COLUMNAS = [
        'matricula',
        'nombre',
        'apellido_paterno',
        'apellido_materno',
        'correo',
        'telefono',
        'grupo',
        'semestre',
        'turno',
        'correo_tutor',
    ];

    private const TURNOS_VALIDOS = ['Matutino', 'Vespertino'];

    public int $creados = 0;

    public int $actualizados = 0;

    /**
     * @var array<int, string>
     */
    public array $errores = [];

    /**
     * Procesa el archivo Excel y hace upsert de cada alumno usando la
     * "matricula" únicamente como llave de búsqueda. El identificador
     * interno (id autoincremental) nunca se toca ni se importa: si la
     * matrícula ya existe, se actualiza ese mismo registro; si no
     * existe, se crea uno nuevo con un id nuevo generado por el sistema.
     */
    public function procesar(string $rutaAbsoluta): void
    {
        $reader = new Reader();
        $reader->open($rutaAbsoluta);

        $numeroFila = 0;

        foreach ($reader->getSheetIterator() as $hoja) {
            foreach ($hoja->getRowIterator() as $fila) {
                $numeroFila++;

                // La primera fila es el encabezado, se ignora.
                if ($numeroFila === 1) {
                    continue;
                }

                $valores = $fila->toArray();

                if ($this->filaVacia($valores)) {
                    continue;
                }

                $this->procesarFila($numeroFila, $valores);
            }
        }

        $reader->close();
    }

    private function filaVacia(array $valores): bool
    {
        foreach ($valores as $valor) {
            if (trim((string) $valor) !== '') {
                return false;
            }
        }

        return true;
    }

    private function procesarFila(int $numeroFila, array $valores): void
    {
        $datos = [];

        foreach (self::COLUMNAS as $indice => $columna) {
            $datos[$columna] = isset($valores[$indice]) ? trim((string) $valores[$indice]) : '';
        }

        $matricula = $datos['matricula'];

        if ($matricula === '') {
            $this->errores[] = "Fila {$numeroFila}: falta la matrícula.";

            return;
        }

        if ($datos['nombre'] === '' || $datos['apellido_paterno'] === '') {
            $this->errores[] = "Fila {$numeroFila} ({$matricula}): faltan nombre o apellido paterno.";

            return;
        }

        $semestre = (int) $datos['semestre'];

        if ($semestre < 1 || $semestre > 6) {
            $this->errores[] = "Fila {$numeroFila} ({$matricula}): el semestre debe ser un número entre 1 y 6.";

            return;
        }

        $turno = ucfirst(strtolower($datos['turno']));

        if (! in_array($turno, self::TURNOS_VALIDOS, true)) {
            $this->errores[] = "Fila {$numeroFila} ({$matricula}): el turno debe ser Matutino o Vespertino.";

            return;
        }

        $existente = Alumno::query()->where('matricula', $matricula)->exists();

        Alumno::query()->updateOrCreate(
            ['matricula' => $matricula],
            [
                'nombre' => $datos['nombre'],
                'apellido_paterno' => $datos['apellido_paterno'],
                'apellido_materno' => $datos['apellido_materno'],
                'correo' => $datos['correo'] !== '' ? $datos['correo'] : null,
                'correo_tutor' => $datos['correo_tutor'] !== '' ? $datos['correo_tutor'] : null,
                'telefono' => $datos['telefono'] !== '' ? $datos['telefono'] : null,
                'grupo' => $datos['grupo'],
                'semestre' => $semestre,
                'turno' => $turno,
                'estado' => true,
            ]
        );

        $existente ? $this->actualizados++ : $this->creados++;
    }
}
