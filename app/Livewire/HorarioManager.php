<?php

namespace App\Livewire;

use App\Models\Horario;
use App\Models\Docente;
use App\Models\Curso;
use Livewire\Component;
use Livewire\WithPagination;

class HorarioManager extends Component
{
    use WithPagination;

    public $search = '';
    public $showModal = false;
    public $horarioId = null;
    
    // Propiedades del formulario
    public $docente_id = '';
    public $curso_id = '';
    public $dia_semana = '';
    public $hora_entrada = '';
    public $hora_salida = '';
    public $aula = '';
    public $turno = 'mañana';
    public $estado = 'activo';
    
    public $docentes = [];
    public $cursos = [];

    protected $rules = [
        'docente_id' => 'required|exists:docentes,id',
        'curso_id' => 'required|exists:cursos,id',
        'dia_semana' => 'required|in:lunes,martes,miercoles,jueves,viernes,sabado',
        'hora_entrada' => 'required',
        'hora_salida' => 'required|after:hora_entrada',
        'aula' => 'nullable|string|max:50',
        'turno' => 'required|in:mañana,tarde,noche',
        'estado' => 'required|in:activo,inactivo'
    ];

    public function mount(): void
    {
        $this->docentes = Docente::activo()->orderBy('apellidos')->get();
        $this->cursos = Curso::activo()->orderBy('nombre')->get();
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function openModal($id = null)
    {
        $this->resetForm();
        $this->horarioId = $id;
        
        if ($id) {
            $horario = Horario::findOrFail($id);
            $this->fill($horario->only([
                'docente_id',
                'curso_id',
                'dia_semana',
                'hora_entrada',
                'hora_salida',
                'aula',
                'turno',
                'estado'
            ]));
        }
        
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetForm();
    }

    public function resetForm()
    {
        $this->reset(['docente_id', 'curso_id', 'dia_semana', 'hora_entrada', 
                     'hora_salida', 'aula', 'turno', 'estado']);
        $this->horarioId = null;
    }

    public function save()
    {
        $this->validate();

        try {
            $data = [
                'docente_id' => $this->docente_id,
                'curso_id' => $this->curso_id,
                'dia_semana' => $this->dia_semana,
                'hora_entrada' => $this->hora_entrada,
                'hora_salida' => $this->hora_salida,
                'aula' => $this->aula,
                'turno' => $this->turno,
                'estado' => $this->estado
            ];

            if ($this->horarioId) {
                Horario::find($this->horarioId)->update($data);
                session()->flash('message', 'Horario actualizado exitosamente.');
            } else {
                Horario::create($data);
                session()->flash('message', 'Horario creado exitosamente.');
            }

            $this->closeModal();
        } catch (\Exception $e) {
            session()->flash('error', 'Error al guardar: ' . $e->getMessage());
        }
    }

    public function delete($id)
    {
        Horario::find($id)->delete();
        session()->flash('message', 'Horario eliminado exitosamente.');
    }

    public function render()
    {
        return view('livewire.horario-manager', [
            'horarios' => Horario::with(['docente', 'curso'])
                ->when($this->search, function ($query) {
                    $query->whereHas('docente', function ($q) {
                        $q->where('nombres', 'LIKE', "%{$this->search}%")
                          ->orWhere('apellidos', 'LIKE', "%{$this->search}%");
                    })->orWhereHas('curso', function ($q) {
                        $q->where('nombre', 'LIKE', "%{$this->search}%");
                    })->orWhere('dia_semana', 'LIKE', "%{$this->search}%")
                      ->orWhere('aula', 'LIKE', "%{$this->search}%");
                })
                ->orderBy('dia_semana')
                ->orderBy('hora_entrada')
                ->paginate(10)
        ]);
    }
}
