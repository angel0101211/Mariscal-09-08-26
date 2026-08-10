<?php

namespace App\Mail;

use App\Models\Alumno;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NotificacionAsistencia extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @param  'entrada'|'salida'  $tipo
     */
    public function __construct(
        public Alumno $alumno,
        public string $tipo,
        public string $hora,
    ) {}

    public function build(): self
    {
        $asunto = $this->tipo === 'entrada'
            ? "Entrada registrada: {$this->alumno->nombre} {$this->alumno->apellido_paterno}"
            : "Salida registrada: {$this->alumno->nombre} {$this->alumno->apellido_paterno}";

        return $this
            ->subject($asunto)
            ->view('emails.notificacion-asistencia');
    }
}
