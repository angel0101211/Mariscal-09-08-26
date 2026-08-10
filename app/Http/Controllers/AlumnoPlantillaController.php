<?php

namespace App\Http\Controllers;

use OpenSpout\Common\Entity\Row;
use OpenSpout\Writer\XLSX\Writer;

class AlumnoPlantillaController extends Controller
{
    /**
     * Genera y descarga la plantilla de ejemplo para la importación de alumnos.
     */
    public function __invoke()
    {
        $rutaTemporal = tempnam(sys_get_temp_dir(), 'plantilla_alumnos') . '.xlsx';

        $writer = new Writer();
        $writer->openToFile($rutaTemporal);

        $writer->addRow(Row::fromValues([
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
        ]));

        // Fila de ejemplo, para que quede claro el formato esperado.
        $writer->addRow(Row::fromValues([
            'MAR-0001',
            'Juan',
            'Pérez',
            'López',
            'juan.perez@example.com',
            '9611234567',
            '1°A',
            1,
            'Matutino',
            'tutor.juan@example.com',
        ]));

        $writer->close();

        return response()
            ->download($rutaTemporal, 'plantilla_alumnos.xlsx')
            ->deleteFileAfterSend();
    }
}
