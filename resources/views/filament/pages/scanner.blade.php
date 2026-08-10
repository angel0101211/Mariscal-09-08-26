<x-filament-panels::page>
    <div class="max-w-xl mx-auto">
        <div class="fi-section rounded-xl bg-white p-8 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10 text-center">

            <h2 class="text-xl font-bold tracking-tight text-gray-950 dark:text-white">
                PREPARATORIA DEL MARISCAL
            </h2>

            <p class="text-sm text-gray-500 dark:text-gray-400 mb-6">
                Sistema de Control de Asistencia
            </p>

            <div class="flex items-center justify-center h-40 rounded-lg border-2 border-dashed border-gray-300 dark:border-gray-700 mb-6">
                <x-heroicon-o-qr-code class="w-16 h-16 text-gray-400" />
            </div>

            <p class="text-sm text-gray-600 dark:text-gray-300 mb-4">
                Escanea la credencial (lector QR/código de barras) o escribe la matrícula manualmente.
            </p>

            <form wire:submit="registrar">
                {{ $this->form }}

                <x-filament::button type="submit" class="mt-4 w-full">
                    Registrar asistencia
                </x-filament::button>
            </form>

            @if ($ultimoAlumno)
                <div class="mt-6 rounded-lg bg-success-50 p-4 text-left dark:bg-success-500/10">
                    <p class="font-semibold text-success-700 dark:text-success-400">
                        {{ $ultimoAlumno->nombre }} {{ $ultimoAlumno->apellido_paterno }} {{ $ultimoAlumno->apellido_materno }}
                    </p>
                    <p class="text-sm text-gray-600 dark:text-gray-300">
                        Matrícula: {{ $ultimoAlumno->matricula }} · Grupo: {{ $ultimoAlumno->grupo }}
                    </p>
                </div>
            @endif

        </div>
    </div>
</x-filament-panels::page>
