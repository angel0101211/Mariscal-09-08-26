<!DOCTYPE html>
<html>
<body style="font-family: Arial, sans-serif; color: #1f2937; background:#f9fafb; padding: 24px;">
    <div style="max-width: 480px; margin: 0 auto; background: #ffffff; border-radius: 8px; padding: 24px; border: 1px solid #e5e7eb;">
        <h2 style="margin-top: 0; color: #111827;">Preparatoria del Mariscal</h2>

        <p>Hola,</p>

        @if ($tipo === 'entrada')
            <p>
                Le informamos que <strong>{{ $alumno->nombre }} {{ $alumno->apellido_paterno }} {{ $alumno->apellido_materno }}</strong>
                (matrícula {{ $alumno->matricula }}, grupo {{ $alumno->grupo }}) registró su <strong>entrada</strong> a la institución a las {{ $hora }}.
            </p>
        @else
            <p>
                Le informamos que <strong>{{ $alumno->nombre }} {{ $alumno->apellido_paterno }} {{ $alumno->apellido_materno }}</strong>
                (matrícula {{ $alumno->matricula }}, grupo {{ $alumno->grupo }}) registró su <strong>salida</strong> de la institución a las {{ $hora }}.
            </p>
        @endif

        <p style="color: #6b7280; font-size: 13px; margin-top: 32px;">
            Este es un mensaje automático del sistema de control de asistencia, por favor no responda a este correo.
        </p>
    </div>
</body>
</html>
