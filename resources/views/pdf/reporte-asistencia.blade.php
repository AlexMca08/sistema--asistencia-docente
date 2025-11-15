<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Reporte de Asistencia</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #1f2937; }
        h1 { font-size: 20px; margin-bottom: 4px; }
        .subtitle { font-size: 12px; color: #4b5563; margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { border: 1px solid #d1d5db; padding: 6px 8px; text-align: left; }
        th { background-color: #e5e7eb; font-weight: 600; font-size: 11px; }
        tbody tr:nth-child(even) { background-color: #f9fafb; }
        .badge { display: inline-block; padding: 2px 6px; border-radius: 12px; font-size: 10px; color: #fff; }
        .badge-presente { background-color: #16a34a; }
        .badge-ausente { background-color: #dc2626; }
        .badge-tardanza { background-color: #d97706; }
        .badge-otro { background-color: #2563eb; }
        .meta { margin: 0; font-size: 11px; }
        .grid { display: flex; justify-content: space-between; gap: 16px; }
        .card { border: 1px solid #d1d5db; border-radius: 6px; padding: 12px; flex: 1; }
        .card-title { font-size: 11px; color: #6b7280; margin-bottom: 6px; text-transform: uppercase; }
        .card-value { font-size: 18px; font-weight: 700; color: #111827; }
    </style>
</head>
<body>
    <h1>Reporte de Asistencia</h1>
    <p class="subtitle">Generado el {{ now()->format('d/m/Y H:i') }}</p>

    <p class="meta"><strong>Rango:</strong> {{ \\Carbon\\Carbon::parse($filtros['fecha_inicio'])->format('d/m/Y') }} - {{ \\Carbon\\Carbon::parse($filtros['fecha_fin'])->format('d/m/Y') }}</p>
    @if($filtros['docente'])
        <p class="meta"><strong>Docente:</strong> {{ $filtros['docente'] }}</p>
    @endif
    @if($filtros['estado'])
        <p class="meta"><strong>Estado:</strong> {{ ucfirst($filtros['estado']) }}</p>
    @endif

    <div class="grid">
        <div class="card">
            <div class="card-title">Presentes</div>
            <div class="card-value">{{ $estadisticas['presentes'] }}</div>
        </div>
        <div class="card">
            <div class="card-title">Ausentes</div>
            <div class="card-value">{{ $estadisticas['ausentes'] }}</div>
        </div>
        <div class="card">
            <div class="card-title">Tardanzas</div>
            <div class="card-value">{{ $estadisticas['tardanzas'] }}</div>
        </div>
        <div class="card">
            <div class="card-title">% Asistencia</div>
            <div class="card-value">{{ $estadisticas['porcentaje'] }}%</div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Fecha</th>
                <th>Docente</th>
                <th>Código</th>
                <th>Horario</th>
                <th>Entrada</th>
                <th>Salida</th>
                <th>Horas</th>
                <th>Estado</th>
                <th>Observaciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($asistencias as $asistencia)
                <tr>
                    <td>{{ optional($asistencia->fecha)->format('d/m/Y') }}</td>
                    <td>{{ $asistencia->docente?->nombre_completo }}</td>
                    <td>{{ $asistencia->docente?->codigo_docente }}</td>
                    <td>
                        @if($asistencia->horario)
                            {{ ucfirst($asistencia->horario->dia_semana) }}<br>
                            <small>{{ $asistencia->horario->horario_formateado }}</small>
                        @else
                            Sin horario
                        @endif
                    </td>
                    <td>{{ optional($asistencia->hora_entrada)->format('H:i') }}</td>
                    <td>{{ optional($asistencia->hora_salida)->format('H:i') }}</td>
                    <td>
                        @if($asistencia->horas_trabajadas !== null)
                            {{ number_format($asistencia->horas_trabajadas, 1, ',', '.') }} h
                        @endif
                    </td>
                    <td>
                        @php
                            $estado = $asistencia->estado;
                            $clase = match ($estado) {
                                'presente' => 'badge badge-presente',
                                'ausente' => 'badge badge-ausente',
                                'tardanza' => 'badge badge-tardanza',
                                default => 'badge badge-otro'
                            };
                        @endphp
                        <span class="{{ $clase }}">{{ ucfirst($estado) }}</span>
                    </td>
                    <td>{{ $asistencia->observaciones }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" style="text-align:center;">No hay registros para los filtros seleccionados.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
