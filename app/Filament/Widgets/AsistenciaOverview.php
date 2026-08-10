<?php

namespace App\Filament\Widgets;

use App\Models\Alumno;
use App\Models\Asistencia;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AsistenciaOverview extends BaseWidget
{
    protected function getStats(): array
    {
        $totalAlumnos = Alumno::query()->where('estado', true)->count();

        $presentesHoy = Asistencia::query()
            ->whereDate('fecha', now()->toDateString())
            ->whereIn('estado', ['Presente', 'Retardo'])
            ->count();

        $faltasHoy = max($totalAlumnos - $presentesHoy, 0);

        $porcentaje = $totalAlumnos > 0
            ? round(($presentesHoy / $totalAlumnos) * 100)
            : 0;

        return [
            Stat::make('Alumnos activos', $totalAlumnos)
                ->icon('heroicon-o-user-group')
                ->color('primary'),

            Stat::make('Presentes hoy', $presentesHoy)
                ->icon('heroicon-o-check-circle')
                ->color('success'),

            Stat::make('Faltas hoy', $faltasHoy)
                ->icon('heroicon-o-x-circle')
                ->color('danger'),

            Stat::make('% de asistencia', "{$porcentaje}%")
                ->icon('heroicon-o-chart-bar')
                ->color('warning'),
        ];
    }
}
