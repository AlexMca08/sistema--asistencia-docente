<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistema de Asistencia</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50">
    <div class="min-h-screen">
        <!-- Header mejorado -->
        <header class="bg-gradient-to-r from-blue-600 to-blue-800 shadow-lg">
            <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8 flex justify-between items-center">
                <div>
                    <h1 class="text-3xl font-bold text-white">Sistema de Asistencia Docente</h1>
                    <p class="text-blue-100 mt-1">CETPRO "Nuestra Señora del Carmen"</p>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="text-right">
                        <p class="text-white font-medium">{{ auth()->user()->name }}</p>
                        <p class="text-blue-200 text-sm">
                            @if(auth()->user()->rol === 'administrador')
                                <i class="fas fa-user-shield"></i> Administrador
                            @elseif(auth()->user()->rol === 'coordinador')
                                <i class="fas fa-user-tie"></i> Coordinador
                            @else
                                <i class="fas fa-user"></i> Secretaria
                            @endif
                        </p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-4 rounded-lg transition duration-300 flex items-center">
                            <i class="fas fa-sign-out-alt mr-2"></i> Cerrar Sesión
                        </button>
                    </form>
                </div>
            </div>
        </header>

        <!-- Estadísticas principales -->
        @php
            $hoy = \Carbon\Carbon::today();
            $totalDocentes = \App\Models\Docente::where('estado', 'activo')->count();
            $asistenciasHoy = \App\Models\Asistencia::whereDate('fecha', $hoy)->where('estado', 'presente')->count();
            $ausentesHoy = \App\Models\Asistencia::whereDate('fecha', $hoy)->where('estado', 'ausente')->count();
            $tardanzasHoy = \App\Models\Asistencia::whereDate('fecha', $hoy)->where('estado', 'tardanza')->count();
            $porcentajeAsistencia = $totalDocentes > 0 ? round(($asistenciasHoy / $totalDocentes) * 100, 1) : 0;
        @endphp

        <main class="py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                
                <!-- Tarjetas de estadísticas -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <!-- Total Docentes -->
                    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-500 transition-all duration-300 transform hover:scale-105 hover:shadow-xl cursor-pointer">
                        <div class="flex items-center">
                            <div class="flex-1">
                                <p class="text-sm font-medium text-gray-600">Total Docentes</p>
                                <p class="text-3xl font-bold text-gray-900">{{ $totalDocentes }}</p>
                            </div>
                            <div class="p-3 bg-blue-100 rounded-full transition-transform duration-300 hover:rotate-12">
                                <i class="fas fa-users text-blue-600 text-xl"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Presentes Hoy -->
                    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-500 transition-all duration-300 transform hover:scale-105 hover:shadow-xl cursor-pointer">
                        <div class="flex items-center">
                            <div class="flex-1">
                                <p class="text-sm font-medium text-gray-600">Presentes Hoy</p>
                                <p class="text-3xl font-bold text-gray-900">{{ $asistenciasHoy }}</p>
                                <p class="text-sm text-green-600">{{ $porcentajeAsistencia }}% del total</p>
                            </div>
                            <div class="p-3 bg-green-100 rounded-full transition-transform duration-300 hover:rotate-12">
                                <i class="fas fa-check-circle text-green-600 text-xl"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Ausentes Hoy -->
                    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-red-500 transition-all duration-300 transform hover:scale-105 hover:shadow-xl cursor-pointer">
                        <div class="flex items-center">
                            <div class="flex-1">
                                <p class="text-sm font-medium text-gray-600">Ausentes Hoy</p>
                                <p class="text-3xl font-bold text-gray-900">{{ $ausentesHoy }}</p>
                            </div>
                            <div class="p-3 bg-red-100 rounded-full transition-transform duration-300 hover:rotate-12">
                                <i class="fas fa-times-circle text-red-600 text-xl"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Tardanzas Hoy -->
                    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-yellow-500 transition-all duration-300 transform hover:scale-105 hover:shadow-xl cursor-pointer">
                        <div class="flex items-center">
                            <div class="flex-1">
                                <p class="text-sm font-medium text-gray-600">Tardanzas Hoy</p>
                                <p class="text-3xl font-bold text-gray-900">{{ $tardanzasHoy }}</p>
                            </div>
                            <div class="p-3 bg-yellow-100 rounded-full transition-transform duration-300 hover:rotate-12">
                                <i class="fas fa-clock text-yellow-600 text-xl"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Panel principal -->
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <div class="px-6 py-4 bg-gray-50 border-b">
                        <h2 class="text-2xl font-bold text-gray-900">
                            <i class="fas fa-tachometer-alt mr-2"></i>Panel de Control
                        </h2>
                        <p class="text-gray-600 mt-1">Bienvenido, {{ auth()->user()->name }} - Fecha: {{ $hoy->format('d/m/Y') }}</p>
                    </div>
                    
                    <div class="p-6"
                        
                        <!-- Accesos Rápidos Mejorados -->
                        <div class="mb-8">
                            <h3 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
                                <i class="fas fa-bolt mr-2 text-yellow-500"></i> Accesos Rápidos
                            </h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                                @if(auth()->user()->rol === 'administrador' || auth()->user()->rol === 'coordinador')
                                    <a href="/docentes" class="group bg-gradient-to-br from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white rounded-xl p-6 transition-all duration-300 transform hover:scale-105 shadow-lg hover:shadow-xl">
                                        <div class="flex items-center justify-between mb-3">
                                            <i class="fas fa-users text-3xl"></i>
                                            <i class="fas fa-arrow-right text-lg opacity-0 group-hover:opacity-100 transition-opacity"></i>
                                        </div>
                                        <h4 class="text-lg font-bold">Gestión de Docentes</h4>
                                        <p class="text-blue-100 text-sm">Crear, editar y administrar docentes</p>
                                    </a>
                                    
                                    <a href="/horarios" class="group bg-gradient-to-br from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white rounded-xl p-6 transition-all duration-300 transform hover:scale-105 shadow-lg hover:shadow-xl">
                                        <div class="flex items-center justify-between mb-3">
                                            <i class="fas fa-calendar-alt text-3xl"></i>
                                            <i class="fas fa-arrow-right text-lg opacity-0 group-hover:opacity-100 transition-opacity"></i>
                                        </div>
                                        <h4 class="text-lg font-bold">Gestión de Horarios</h4>
                                        <p class="text-green-100 text-sm">Programar y asignar horarios</p>
                                    </a>
                                @endif
                                
                                <a href="/asistencia" class="group bg-gradient-to-br from-purple-500 to-purple-600 hover:from-purple-600 hover:to-purple-700 text-white rounded-xl p-6 transition-all duration-300 transform hover:scale-105 shadow-lg hover:shadow-xl">
                                    <div class="flex items-center justify-between mb-3">
                                        <i class="fas fa-clipboard-check text-3xl"></i>
                                        <i class="fas fa-arrow-right text-lg opacity-0 group-hover:opacity-100 transition-opacity"></i>
                                    </div>
                                    <h4 class="text-lg font-bold">Registro de Asistencia</h4>
                                    <p class="text-purple-100 text-sm">Marcar entrada y salida</p>
                                </a>
                                
                                <a href="/reportes" class="group bg-gradient-to-br from-orange-500 to-orange-600 hover:from-orange-600 hover:to-orange-700 text-white rounded-xl p-6 transition-all duration-300 transform hover:scale-105 shadow-lg hover:shadow-xl">
                                    <div class="flex items-center justify-between mb-3">
                                        <i class="fas fa-chart-bar text-3xl"></i>
                                        <i class="fas fa-arrow-right text-lg opacity-0 group-hover:opacity-100 transition-opacity"></i>
                                    </div>
                                    <h4 class="text-lg font-bold">Reportes</h4>
                                    <p class="text-orange-100 text-sm">Generar reportes y estadísticas</p>
                                </a>
                                
                                @if(auth()->user()->rol === 'administrador')
                                    <a href="/profile" class="group bg-gradient-to-br from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white rounded-xl p-6 transition-all duration-300 transform hover:scale-105 shadow-lg hover:shadow-xl">
                                        <div class="flex items-center justify-between mb-3">
                                            <i class="fas fa-cogs text-3xl"></i>
                                            <i class="fas fa-arrow-right text-lg opacity-0 group-hover:opacity-100 transition-opacity"></i>
                                        </div>
                                        <h4 class="text-lg font-bold">Configuración</h4>
                                        <p class="text-red-100 text-sm">Ajustes del sistema</p>
                                    </a>
                                @endif
                            </div>
                        </div>
                        
                        <!-- Información Adicional y Actividad Reciente -->
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                            <!-- Información del Sistema -->
                            <div class="bg-gradient-to-br from-gray-50 to-gray-100 rounded-xl p-6 border">
                                <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                                    <i class="fas fa-info-circle mr-2 text-blue-500"></i> Información del Sistema
                                </h3>
                                <div class="space-y-3">
                                    <div class="flex items-center justify-between">
                                        <span class="text-gray-600">Rol actual:</span>
                                        @if(auth()->user()->rol === 'administrador')
                                            <span class="px-3 py-1 bg-red-100 text-red-700 rounded-full text-sm font-medium">
                                                <i class="fas fa-user-shield mr-1"></i> Administrador
                                            </span>
                                        @elseif(auth()->user()->rol === 'coordinador')
                                            <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-sm font-medium">
                                                <i class="fas fa-user-tie mr-1"></i> Coordinador
                                            </span>
                                        @else
                                            <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-sm font-medium">
                                                <i class="fas fa-user mr-1"></i> Secretaria
                                            </span>
                                        @endif
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <span class="text-gray-600">Última conexión:</span>
                                        <span class="text-gray-900 font-medium">{{ now()->format('d/m/Y H:i:s') }}</span>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <span class="text-gray-600">Estado del sistema:</span>
                                        <span class="px-2 py-1 bg-green-100 text-green-700 rounded text-sm">
                                            <i class="fas fa-circle text-green-500 mr-1"></i> Operativo
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- Actividad Reciente -->
                            <div class="bg-white rounded-xl p-6 border">
                                <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                                    <i class="fas fa-history mr-2 text-green-500"></i> Actividad Reciente
                                </h3>
                                @php
                                    $asistenciasRecientes = \App\Models\Asistencia::with('docente')
                                        ->latest()
                                        ->take(5)
                                        ->get();
                                @endphp
                                
                                @if($asistenciasRecientes->count() > 0)
                                    <div class="space-y-3">
                                        @foreach($asistenciasRecientes as $asistencia)
                                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                            <div class="flex items-center">
                                                @if($asistencia->estado === 'presente')
                                                    <i class="fas fa-check-circle text-green-500 mr-3"></i>
                                                @elseif($asistencia->estado === 'ausente')
                                                    <i class="fas fa-times-circle text-red-500 mr-3"></i>
                                                @else
                                                    <i class="fas fa-clock text-yellow-500 mr-3"></i>
                                                @endif
                                                <div>
                                                    <p class="text-sm font-medium text-gray-900">{{ $asistencia->docente->nombres ?? 'Docente' }}</p>
                                                    <p class="text-xs text-gray-500">{{ ucfirst($asistencia->estado) }}</p>
                                                </div>
                                            </div>
                                            <span class="text-xs text-gray-400">
                                                {{ \Carbon\Carbon::parse($asistencia->fecha)->format('d/m') }}
                                            </span>
                                        </div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="text-center py-8 text-gray-500">
                                        <i class="fas fa-clipboard text-4xl mb-3"></i>
                                        <p>No hay registros de asistencia aún</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
        
        <!-- Footer -->
        <footer class="bg-white border-t">
            <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center">
                    <p class="text-gray-500 text-sm">© 2025 CETPRO "Nuestra Señora del Carmen" - Sistema de Asistencia Docente</p>
                    <p class="text-gray-400 text-xs">Versión 1.0</p>
                </div>
            </div>
        </footer>
    </div>
</body>
</html>