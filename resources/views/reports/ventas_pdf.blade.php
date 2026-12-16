
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Ventas</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #1f2937;
            margin: 20px;
        }
        .header {
            border-bottom: 2px solid #1e3a8a;
            padding-bottom: 10px;
            margin-bottom: 16px;
        }
        .header h1 {
            margin: 0;
            font-size: 18px;
            color: #1e3a8a;
        }
        .meta {
            margin-top: 6px;
            font-size: 10px;
            color: #4b5563;
        }
        .resumen {
            width: 100%;
            margin-bottom: 14px;
            border-collapse: collapse;
        }
        .resumen td {
            background: #f3f4f6;
            border: 1px solid #d1d5db;
            padding: 8px 10px;
            font-weight: bold;
        }
        table.datos {
            width: 100%;
            border-collapse: collapse;
        }
        table.datos th {
            background-color: #1e3a8a;
            color: #ffffff;
            text-align: left;
            padding: 7px 6px;
            font-size: 10px;
        }
        table.datos td {
            border-bottom: 1px solid #e5e7eb;
            padding: 6px;
            font-size: 10px;
        }
        table.datos tr:nth-child(even) {
            background-color: #f9fafb;
        }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .footer {
            margin-top: 18px;
            font-size: 9px;
            color: #6b7280;
            text-align: right;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>REPORTE GENERAL DE VENTAS</h1>
        <div class="meta">
            <strong>Generado el:</strong> {{ $generadoEn }} &nbsp;|&nbsp;
            <strong>Período:</strong>
            {{ $fechaInicio ? \Carbon\Carbon::parse($fechaInicio)->format('d/m/Y') : 'Inicio' }}
            al
            {{ $fechaFin ? \Carbon\Carbon::parse($fechaFin)->format('d/m/Y') : 'Actualidad' }}
        </div>
    </div>

    <table class="resumen">
        <tr>
            <td>Total de Registros: {{ $ventas->count() }}</td>
            <td>Unidades Vendidas: {{ number_format($totalUnidades) }}</td>
            <td class="text-right">Total Recaudado: Bs {{ number_format($totalIngresos, 2) }}</td>
        </tr>
    </table>

    <table class="datos">
        <thead>
            <tr>
                <th>#</th>
                <th>Fecha</th>
                <th>Canal</th>
                <th>Producto</th>
                <th>Empaque / Tam.</th>
                <th class="text-center">Cant.</th>
                <th class="text-right">P. Unit.</th>
                <th class="text-right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($ventas as $v)
                <tr>
                    <td>{{ $v->id }}</td>
                    <td>{{ \Carbon\Carbon::parse($v->sale_date)->format('d/m/Y') }}</td>
                    <td>{{ $v->canal }}</td>
                    <td>{{ $v->producto }}</td>
                    <td>{{ $v->empaque }} ({{ $v->tamano }})</td>
                    <td class="text-center">{{ $v->quantity }}</td>
                    <td class="text-right">Bs {{ number_format($v->precio_unitario, 2) }}</td>
                    <td class="text-right">Bs {{ number_format($v->subtotal, 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">No hay ventas registradas en este rango.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Sistema Control de Ventas — Documento generado automáticamente
    </div>

</body>
</html>