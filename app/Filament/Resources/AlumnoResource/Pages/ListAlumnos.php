<?php

namespace App\Filament\Resources\AlumnoResource\Pages;

use App\Filament\Resources\AlumnoResource;
use App\Services\ImportadorAlumnosExcel;
use Filament\Actions;
use Filament\Forms\Components\FileUpload;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Support\Facades\Storage;

class ListAlumnos extends ListRecords
{
    protected static string $resource = AlumnoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('plantilla')
                ->label('Descargar plantilla Excel')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('gray')
                ->url(route('alumnos.plantilla'))
                ->openUrlInNewTab(),

            Actions\Action::make('importar')
                ->label('Importar desde Excel')
                ->icon('heroicon-o-arrow-up-tray')
                ->form([
                    FileUpload::make('archivo')
                        ->label('Archivo Excel (.xlsx)')
                        ->helperText('Usa la plantilla de ejemplo para respetar el orden de las columnas. Soporta 900+ alumnos.')
                        ->disk('local')
                        ->directory('importaciones-temporales')
                        ->visibility('private')
                        ->acceptedFileTypes([
                            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                        ])
                        ->required(),
                ])
                ->action(function (array $data): void {
                    set_time_limit(120);

                    $rutaRelativa = $data['archivo'];
                    $rutaAbsoluta = Storage::disk('local')->path($rutaRelativa);

                    $importador = new ImportadorAlumnosExcel();
                    $importador->procesar($rutaAbsoluta);

                    Storage::disk('local')->delete($rutaRelativa);

                    $resumen = "Creados: {$importador->creados} · Actualizados: {$importador->actualizados}";

                    if (empty($importador->errores)) {
                        Notification::make()
                            ->title('Importación completada')
                            ->body($resumen)
                            ->success()
                            ->send();

                        return;
                    }

                    $detalleErrores = implode("\n", array_slice($importador->errores, 0, 10));

                    if (count($importador->errores) > 10) {
                        $detalleErrores .= "\n… y " . (count($importador->errores) - 10) . ' más.';
                    }

                    Notification::make()
                        ->title('Importación completada con algunos errores')
                        ->body("{$resumen} · Con errores: " . count($importador->errores) . "\n\n{$detalleErrores}")
                        ->warning()
                        ->persistent()
                        ->send();
                }),

            Actions\CreateAction::make(),
        ];
    }
}
