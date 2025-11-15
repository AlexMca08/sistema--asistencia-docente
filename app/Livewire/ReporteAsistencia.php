<?php

namespace App\Livewire;

use App\Models\Docente;
use App\Models\Asistencia;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Livewire\Component;
use Livewire\WithPagination;

class ReporteAsistencia extends Component
{
    use WithPagination;

    public $fechaInicio;
    public $fechaFin;
    public $docenteId = '';
    public $estadoFiltro = '';
    
    public $docentes = [];
    public $estadisticas = [
        'presentes' => 0,
        'ausentes' => 0,
        'tardanzas' => 0,
        'porcentaje' => 0
    ];

    public function mount()
    {
        $this->fechaInicio = Carbon::now()->startOfMonth()->format('Y-m-d');
        $this->fechaFin = Carbon::now()->format('Y-m-d');
        $this->cargarDocentes();
        $this->calcularEstadisticas();
    }

    public function cargarDocentes()
    {
        $this->docentes = Docente::activo()
            ->orderBy('apellidos')
            ->get();
    }

    public function updatedFechaInicio()
    {
        $this->resetPage();
        $this->calcularEstadisticas();
    }

    public function updatedFechaFin()
    {
        $this->resetPage();
        $this->calcularEstadisticas();
    }

    public function updatedDocenteId()
    {
        $this->resetPage();
        $this->calcularEstadisticas();
    }

    public function updatedEstadoFiltro()
    {
        $this->resetPage();
        $this->calcularEstadisticas();
    }

    public function calcularEstadisticas()
    {
        $query = $this->filteredQuery();

        $this->estadisticas['presentes'] = (clone $query)->where('estado', 'presente')->count();
        $this->estadisticas['ausentes'] = (clone $query)->where('estado', 'ausente')->count();
        $this->estadisticas['tardanzas'] = (clone $query)->where('estado', 'tardanza')->count();

        $total = $query->count();
        $this->estadisticas['porcentaje'] = $total > 0 
            ? round(($this->estadisticas['presentes'] / $total) * 100, 1)
            : 0;
    }

    public function exportarExcel()
    {
        $asistencias = $this->allFilteredAsistencias();
        $nombreArchivo = sprintf('reporte-asistencias-%s.csv', now()->format('Ymd_His'));

        return response()->streamDownload(function () use ($asistencias) {
            $handle = fopen('php://output', 'w');

            if ($handle === false) {
                return;
            }

            // BOM para que Excel reconozca UTF-8
            fprintf($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'Fecha',
                'Docente',
                'Código',
                'Horario',
                'Hora Entrada',
                'Hora Salida',
                'Horas Trabajadas',
                'Estado',
                'Observaciones'
            ]);

            foreach ($asistencias as $asistencia) {
                fputcsv($handle, [
                    optional($asistencia->fecha)->format('d/m/Y'),
                    $asistencia->docente?->nombre_completo,
                    $asistencia->docente?->codigo_docente,
                    $asistencia->horario
                        ? sprintf('%s %s', ucfirst($asistencia->horario->dia_semana), $asistencia->horario->horario_formateado)
                        : 'Sin horario',
                    optional($asistencia->hora_entrada)->format('H:i'),
                    optional($asistencia->hora_salida)->format('H:i'),
                    $asistencia->horas_trabajadas !== null ? number_format($asistencia->horas_trabajadas, 1, '.', '') : '',
                    ucfirst($asistencia->estado),
                    $asistencia->observaciones ?? ''
                ]);
            }

            fclose($handle);
        }, $nombreArchivo, [
            'Content-Type' => 'text/csv; charset=UTF-8'
        ]);
    }

    public function exportarPDF()
    {
        $asistencias = $this->allFilteredAsistencias();
        $nombreArchivo = sprintf('reporte-asistencias-%s.pdf', now()->format('Ymd_His'));

        $pdf = Pdf::loadView('pdf.reporte-asistencia', [
            'asistencias' => $asistencias,
            'estadisticas' => $this->estadisticas,
            'filtros' => [
                'fecha_inicio' => $this->fechaInicio,
                'fecha_fin' => $this->fechaFin,
                'docente' => $this->docentes->firstWhere('id', (int) $this->docenteId)?->nombre_completo,
                'estado' => $this->estadoFiltro
            ]
        ])->setPaper('a4', 'landscape');

        return response()->streamDownload(static fn () => print $pdf->output(), $nombreArchivo, [
            'Content-Type' => 'application/pdf'
        ]);
    }

    public function render()
    {
        $asistencias = $this->filteredQuery()
            ->with(['docente', 'horario'])
            ->orderBy('fecha', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('livewire.reporte-asistencia', [
            'asistencias' => $asistencias
        ]);
    }

    protected function filteredQuery(): Builder
    {
        // Convertir las fechas para incluir el rango completo del día
        $fechaInicioCompleta = Carbon::parse($this->fechaInicio)->startOfDay();
        $fechaFinCompleta = Carbon::parse($this->fechaFin)->endOfDay();
        
        return Asistencia::query()
            ->whereBetween('fecha', [$fechaInicioCompleta, $fechaFinCompleta])
            ->when($this->docenteId, fn (Builder $query) => $query->where('docente_id', $this->docenteId))
            ->when($this->estadoFiltro, fn (Builder $query) => $query->where('estado', $this->estadoFiltro));
    }

    protected function allFilteredAsistencias(): Collection
    {
        return $this->filteredQuery()
            ->with(['docente', 'horario'])
            ->orderBy('fecha')
            ->orderBy('hora_entrada')
            ->get();
    }
}
