<?php

namespace App\Filament\Pages;

use App\Mail\NotificacionAsistencia;
use App\Models\Alumno;
use App\Models\Asistencia;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Mail;

class Scanner extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-qr-code';

    protected static ?string $navigationLabel = 'Escáner QR';

    protected static ?string $navigationGroup = 'Control Escolar';

    protected static ?int $navigationSort = 2;

    protected static string $view = 'filament.pages.scanner';

    public ?string $matricula = '';

    public ?Alumno $ultimoAlumno = null;

    public ?string $estatusMensaje = null;

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('matricula')
                    ->label('Matrícula escaneada')
                    ->placeholder('Escanea o escribe la matrícula y presiona Enter')
                    ->autofocus()
                    ->live(onBlur: false)
                    ->extraInputAttributes(['autocomplete' => 'off']),
            ])
            ->statePath('data');
    }

    public array $data = [];

    public function registrar(): void
    {
        $matricula = trim($this->data['matricula'] ?? '');

        if ($matricula === '') {
            return;
        }

        $alumno = Alumno::query()->where('matricula', $matricula)->first();

        if (! $alumno) {
            $this->ultimoAlumno = null;
            $this->estatusMensaje = 'error';

            Notification::make()
                ->title('Matrícula no encontrada')
                ->body("No existe ningún alumno con la matrícula {$matricula}.")
                ->danger()
                ->send();

            $this->data['matricula'] = '';

            return;
        }

        $asistencia = Asistencia::query()->firstOrNew([
            'alumno_id' => $alumno->id,
            'fecha' => now()->toDateString(),
        ]);

        if (! $asistencia->exists) {
            $asistencia->hora_entrada = now()->toTimeString();
            $asistencia->estado = 'Presente';
            $asistencia->save();

            $this->notificarTutor($alumno, 'entrada');

            Notification::make()
                ->title('Entrada registrada')
                ->body("{$alumno->nombre} {$alumno->apellido_paterno} - " . now()->format('H:i'))
                ->success()
                ->send();
        } elseif (! $asistencia->hora_salida) {
            $asistencia->hora_salida = now()->toTimeString();
            $asistencia->save();

            $this->notificarTutor($alumno, 'salida');

            Notification::make()
                ->title('Salida registrada')
                ->body("{$alumno->nombre} {$alumno->apellido_paterno} - " . now()->format('H:i'))
                ->success()
                ->send();
        } else {
            Notification::make()
                ->title('Asistencia ya completa')
                ->body('Este alumno ya registró entrada y salida hoy.')
                ->warning()
                ->send();
        }

        $this->ultimoAlumno = $alumno;
        $this->estatusMensaje = 'ok';
        $this->data['matricula'] = '';
    }

    /**
     * @param  'entrada'|'salida'  $tipo
     */
    private function notificarTutor(Alumno $alumno, string $tipo): void
    {
        if (blank($alumno->correo_tutor)) {
            return;
        }

        try {
            Mail::to($alumno->correo_tutor)->send(
                new NotificacionAsistencia($alumno, $tipo, now()->format('H:i'))
            );
        } catch (\Throwable $e) {
            report($e);

            Notification::make()
                ->title('No se pudo notificar al tutor')
                ->body('El correo no se pudo enviar, pero la asistencia sí quedó registrada.')
                ->warning()
                ->send();
        }
    }
}
