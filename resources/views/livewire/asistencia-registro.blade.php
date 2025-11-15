<div class="p-6">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Registro de Asistencia</h1>
        <p class="text-gray-600">Registrar asistencia de docentes</p>
    </div>

    @if (session()->has('message'))
        <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
            {{ session('message') }}
        </div>
    @endif

    @if (session()->has('error'))
        <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
            {{ session('error') }}
        </div>
    @endif

    <!-- Formulario de registro -->
    <div class="bg-white rounded-lg shadow p-6 mb-8">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Nuevo Registro</h3>
        
        <form wire:submit="registrarAsistencia">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Fecha</label>
                    <input wire:model.live="fecha" type="date" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    @error('fecha') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Docente</label>
                    <select wire:model.live="docenteId" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Seleccionar docente...</option>
                        @foreach($docentes as $docente)
                            <option value="{{ $docente->id }}">{{ $docente->nombre_completo }} ({{ $docente->codigo_docente }})</option>
                        @endforeach
                    </select>
                    @error('docenteId') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Horario (Opcional)</label>
                    <select wire:model="horarioId" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Sin horario específico</option>
                        @foreach($horarios as $horario)
                            <option value="{{ $horario->id }}">
                                {{ ucfirst($horario->dia_semana) }} - {{ $horario->horario_formateado }} ({{ $horario->curso?->nombre ?? 'Sin curso' }})
                            </option>
                        @endforeach
                    </select>
                    @error('horarioId') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Estado</label>
                    <select wire:model="estado" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="presente">Presente</option>
                        <option value="ausente">Ausente</option>
                        <option value="tardanza">Tardanza</option>
                        <option value="justificado">Justificado</option>
                    </select>
                    @error('estado') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Hora Entrada</label>
                    <input wire:model="hora_entrada" type="time" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    @error('hora_entrada') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Hora Salida</label>
                    <input wire:model="hora_salida" type="time" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    @error('hora_salida') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <div class="flex items-end">
                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md">
                        Registrar Asistencia
                    </button>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Observaciones</label>
                <textarea wire:model="observaciones" rows="2" placeholder="Observaciones adicionales..." 
                          class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500"></textarea>
                @error('observaciones') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>
        </form>
    </div>

    <!-- Asistencias del día -->
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
            <h3 class="text-lg font-semibold text-gray-900">
                Asistencias del {{ \Carbon\Carbon::parse($fecha)->format('d/m/Y') }}
            </h3>
            <span class="text-sm bg-blue-100 text-blue-800 px-2 py-1 rounded-full">
                {{ count($asistenciasHoy) }} registros
            </span>
        </div>
        
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Docente</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Horario</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Entrada</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Salida</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estado</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($asistenciasHoy as $asistencia)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ $asistencia->docente->nombre_completo }}</div>
                                <div class="text-sm text-gray-500">{{ $asistencia->docente->codigo_docente }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                @if($asistencia->horario)
                                    <div>{{ ucfirst($asistencia->horario->dia_semana) }}</div>
                                    <div class="text-xs text-gray-500">{{ $asistencia->horario->horario_formateado }}</div>
                                    <div class="text-xs text-gray-400">{{ $asistencia->horario->curso?->nombre ?? 'Sin curso' }}</div>
                                @else
                                    <span class="text-gray-400">Sin horario</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($asistencia->hora_entrada)
                                    <span class="text-sm text-gray-900">{{ $asistencia->hora_entrada->format('H:i') }}</span>
                                @else
                                    <button wire:click="marcarEntrada({{ $asistencia->id }})" 
                                            class="text-xs bg-green-100 text-green-800 px-2 py-1 rounded hover:bg-green-200">
                                        Marcar Entrada
                                    </button>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($asistencia->hora_salida)
                                    <span class="text-sm text-gray-900">{{ $asistencia->hora_salida->format('H:i') }}</span>
                                @elseif($asistencia->hora_entrada)
                                    <button wire:click="marcarSalida({{ $asistencia->id }})" 
                                            class="text-xs bg-orange-100 text-orange-800 px-2 py-1 rounded hover:bg-orange-200">
                                        Marcar Salida
                                    </button>
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                    @if($asistencia->estado == 'presente') bg-green-100 text-green-800
                                    @elseif($asistencia->estado == 'ausente') bg-red-100 text-red-800
                                    @elseif($asistencia->estado == 'tardanza') bg-yellow-100 text-yellow-800
                                    @else bg-blue-100 text-blue-800 @endif">
                                    {{ ucfirst($asistencia->estado) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                @if($asistencia->observaciones)
                                    <span class="cursor-help" title="{{ $asistencia->observaciones }}">
                                        <svg class="w-4 h-4 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-3a1 1 0 00-.867.5 1 1 0 11-1.731-1A3 3 0 0113 8a3.001 3.001 0 01-2 2.83V11a1 1 0 11-2 0v-1a1 1 0 011-1 1 1 0 100-2zm0 8a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"></path>
                                        </svg>
                                    </span>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-4 text-center text-gray-500">No hay registros para esta fecha</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
