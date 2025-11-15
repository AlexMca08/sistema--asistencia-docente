<?php

namespace App\Livewire;

use App\Models\Docente;
use App\Models\Asistencia;
use App\Models\Horario;
use Livewire\Component;
use Carbon\Carbon;

class AsistenciaRegistro extends Component
{
    public $fecha;
    public $docenteId = '';
    public $horarioId = '';
    public $estado = 'presente';
    public $hora_entrada = '';
    public $hora_salida = '';
    public $observaciones = '';
    
    public $docentes = [];
    public $horarios = [];
    public $asistenciasHoy = [];

    public function mount()
    {
        $this->fecha = Carbon::today()->format('Y-m-d');
        $this->cargarDocentes();
        $this->cargarAsistenciasHoy();
    }

    public function cargarDocentes()
    {
        $this->docentes = Docente::activo()
            ->orderBy('apellidos')
            ->get();
    }

    public function updatedDocenteId()
    {
        if ($this->docenteId) {
            $this->horarios = Horario::with('curso')
                ->where('docente_id', $this->docenteId)
                ->activo()
                ->get();
        } else {
            $this->horarios = [];
        }
        $this->horarioId = '';
    }

    public function updatedFecha()
    {
        $this->cargarAsistenciasHoy();
    }

    public function cargarAsistenciasHoy()
    {
    $this->asistenciasHoy = Asistencia::with(['docente', 'horario.curso'])
            ->whereDate('fecha', $this->fecha)
            ->latest()
            ->get();
    }

    public function registrarAsistencia()
    {
        $this->validate([
            'fecha' => 'required|date',
            'docenteId' => 'required|exists:docentes,id',
            'estado' => 'required|in:presente,ausente,tardanza,justificado',
            'hora_entrada' => 'nullable|date_format:H:i',
            'hora_salida' => 'nullable|date_format:H:i|after:hora_entrada',
            'observaciones' => 'nullable|string|max:500'
        ]);

        // Verificar si ya existe registro para este docente en esta fecha
        $existeRegistro = Asistencia::where('docente_id', $this->docenteId)
            ->whereDate('fecha', $this->fecha)
            ->exists();

        if ($existeRegistro) {
            session()->flash('error', 'Ya existe un registro de asistencia para este docente en la fecha seleccionada.');
            return;
        }

        Asistencia::create([
            'docente_id' => $this->docenteId,
            'horario_id' => $this->horarioId ?: null,
            'fecha' => $this->fecha,
            'hora_entrada' => $this->hora_entrada ?: null,
            'hora_salida' => $this->hora_salida ?: null,
            'estado' => $this->estado,
            'observaciones' => $this->observaciones,
            'ip_registro' => request()->ip(),
            'registrado_por' => auth()->id()
        ]);

        session()->flash('message', 'Asistencia registrada exitosamente.');
        
        // Limpiar formulario
        $this->reset(['docenteId', 'horarioId', 'estado', 'hora_entrada', 'hora_salida', 'observaciones']);
        $this->estado = 'presente';
        $this->cargarAsistenciasHoy();
    }

    public function marcarEntrada($asistenciaId)
    {
        $asistencia = Asistencia::find($asistenciaId);
        $asistencia->update([
            'hora_entrada' => Carbon::now()->format('H:i:s'),
            'estado' => 'presente'
        ]);
        
        $this->cargarAsistenciasHoy();
        session()->flash('message', 'Hora de entrada registrada.');
    }

    public function marcarSalida($asistenciaId)
    {
        $asistencia = Asistencia::find($asistenciaId);
        $asistencia->update([
            'hora_salida' => Carbon::now()->format('H:i:s')
        ]);
        
        $this->cargarAsistenciasHoy();
        session()->flash('message', 'Hora de salida registrada.');
    }

    public function render()
    {
        return view('livewire.asistencia-registro');
    }
}
