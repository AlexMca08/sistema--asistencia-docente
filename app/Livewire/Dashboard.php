<?php

namespace App\Livewire;

use App\Models\Docente;
use App\Models\Asistencia;
use Livewire\Component;
use Carbon\Carbon;

class Dashboard extends Component
{
    public $totalDocentes;
    public $asistenciasHoy;
    public $ausentesHoy;
    public $tardanzasHoy;
    public $porcentajeAsistencia;

    public function mount()
    {
        $this->calcularEstadisticas();
    }

    public function calcularEstadisticas()
    {
        $hoy = Carbon::today();
        
        $this->totalDocentes = Docente::where('estado', 'activo')->count();
        
        $this->asistenciasHoy = Asistencia::whereDate('fecha', $hoy)
            ->where('estado', 'presente')
            ->count();
            
        $this->ausentesHoy = Asistencia::whereDate('fecha', $hoy)
            ->where('estado', 'ausente')
            ->count();
            
        $this->tardanzasHoy = Asistencia::whereDate('fecha', $hoy)
            ->where('estado', 'tardanza')
            ->count();
            
        $totalRegistrosHoy = Asistencia::whereDate('fecha', $hoy)->count();
        
        $this->porcentajeAsistencia = $totalRegistrosHoy > 0 
            ? round(($this->asistenciasHoy / $totalRegistrosHoy) * 100, 1)
            : 0;
    }

    public function render()
    {
        return view('livewire.dashboard', [
            'asistenciasRecientes' => Asistencia::with('docente')
                ->latest()
                ->take(5)
                ->get()
        ]);
    }
}
