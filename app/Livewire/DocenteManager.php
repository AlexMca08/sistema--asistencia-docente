<?php

namespace App\Livewire;

use App\Models\Docente;
use App\Models\Especialidad;
use Livewire\Component;
use Livewire\WithPagination;

class DocenteManager extends Component
{
    use WithPagination;

    public $search = '';
    public $showModal = false;
    public $docenteId = null;
    
    // Propiedades del formulario
    public $codigo_docente = '';
    public $dni = '';
    public $nombres = '';
    public $apellidos = '';
    public $email = '';
    public $telefono = '';
    public $especialidad_id = '';
    public $especialidades = [];
    public $direccion = '';
    public $fecha_ingreso = '';
    public $estado = 'activo';

    protected $rules = [
        'codigo_docente' => 'required|min:3',
        'dni' => 'required|digits:8',
        'nombres' => 'required|min:2',
        'apellidos' => 'required|min:2',
        'email' => 'required|email',
        'telefono' => 'nullable|digits:9',
        'especialidad_id' => 'nullable|exists:especialidades,id',
        'direccion' => 'nullable|string',
        'fecha_ingreso' => 'nullable|date',
        'estado' => 'required|in:activo,inactivo'
    ];

    public function mount(): void
    {
        $this->especialidades = Especialidad::orderBy('nombre')->get();
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function openModal($id = null)
    {
        $this->resetForm();
        $this->docenteId = $id;
        
        if ($id) {
            $docente = Docente::with('especialidad')->findOrFail($id);
            $this->fill($docente->only([
                'codigo_docente',
                'dni',
                'nombres',
                'apellidos',
                'email',
                'telefono',
                'direccion',
                'estado'
            ]));
            $this->fecha_ingreso = optional($docente->fecha_ingreso)->format('Y-m-d');
            $this->especialidad_id = $docente->especialidad_id ? (string) $docente->especialidad_id : '';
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
        $this->reset(['codigo_docente', 'dni', 'nombres', 'apellidos', 'email', 
                     'telefono', 'especialidad_id', 'direccion', 'fecha_ingreso', 'estado']);
        $this->docenteId = null;
    }

    public function save()
    {
        $this->validate();

        try {
            $data = [
                'codigo_docente' => $this->codigo_docente,
                'dni' => $this->dni,
                'nombres' => $this->nombres,
                'apellidos' => $this->apellidos,
                'email' => $this->email,
                'telefono' => $this->telefono,
                'especialidad_id' => $this->especialidad_id ?: null,
                'direccion' => $this->direccion,
                'fecha_ingreso' => $this->fecha_ingreso ?: now()->toDateString(),
                'estado' => $this->estado
            ];

            if ($this->docenteId) {
                Docente::find($this->docenteId)->update($data);
                session()->flash('message', 'Docente actualizado exitosamente.');
            } else {
                Docente::create($data);
                session()->flash('message', 'Docente creado exitosamente.');
            }

            $this->closeModal();
        } catch (\Exception $e) {
            session()->flash('error', 'Error al guardar: ' . $e->getMessage());
        }
    }

    public function delete($id)
    {
        Docente::find($id)->delete();
        session()->flash('message', 'Docente eliminado exitosamente.');
    }



    public function render()
    {
        return view('livewire.docente-manager', [
            'docentes' => Docente::with('especialidad')
                ->buscar($this->search)
                ->orderBy('apellidos')
                ->paginate(10)
        ]);
    }
}
