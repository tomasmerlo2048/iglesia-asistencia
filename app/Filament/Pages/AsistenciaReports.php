<?php

namespace App\Filament\Pages;

use App\Models\Asistencia;
use App\Models\AsistenciaGrupo;
use App\Models\Evento;
use App\Models\Grupo;
use Filament\Pages\Page;

class AsistenciaReports extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-chart-bar';

    protected static ?string $navigationGroup = 'Reportes';

    protected static ?string $navigationLabel = 'Reportes de Asistencia';

    protected static ?int $navigationSort = 30;

    protected static string $view = 'filament.pages.asistencia-reports';

    public static function canAccess(): bool
    {
        $user = auth()->user();

        return $user?->hasRole('admin') || $user?->hasRole('facilitador');
    }

    public static function shouldRegisterNavigation(): bool
    {
        return static::canAccess();
    }
    {
        return Asistencia::where('presente', true)->count();
    }

    public function getTotalAsistenciasGrupos()
    {
        return AsistenciaGrupo::where('presente', true)->count();
    }

    public function getAsistenciasPorEvento()
    {
        return Asistencia::selectRaw('eventos.nombre as evento, COUNT(*) as total')
            ->join('evento_fechas', 'asistencias.evento_fecha_id', '=', 'evento_fechas.id')
            ->join('eventos', 'evento_fechas.evento_id', '=', 'eventos.id')
            ->where('asistencias.presente', true)
            ->groupBy('eventos.id', 'eventos.nombre')
            ->orderBy('total', 'desc')
            ->get();
    }

    public function getAsistenciasPorGrupo()
    {
        return AsistenciaGrupo::selectRaw('grupos.nombre as grupo, COUNT(*) as total')
            ->join('grupos', 'asistencia_grupos.grupo_id', '=', 'grupos.id')
            ->where('asistencia_grupos.presente', true)
            ->groupBy('grupos.id', 'grupos.nombre')
            ->orderBy('total', 'desc')
            ->get();
    }
}