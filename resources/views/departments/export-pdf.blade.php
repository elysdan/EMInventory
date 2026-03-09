<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>{{ $department->name }} - Empleados y Equipos</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #1a202c;
        }

        h1 {
            font-size: 18px;
            color: #15549A;
            margin-bottom: 4px;
        }

        .subtitle {
            font-size: 12px;
            color: #718096;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th {
            background-color: #15549A;
            color: white;
            padding: 8px 12px;
            text-align: left;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        td {
            padding: 8px 12px;
            border-bottom: 1px solid #e2e8f0;
            vertical-align: top;
        }

        tr:nth-child(even) {
            background-color: #f7fafc;
        }

        .equipment-item {
            margin-bottom: 4px;
            padding: 2px 0;
        }

        .equipment-item:not(:last-child) {
            border-bottom: 1px dotted #cbd5e0;
            padding-bottom: 4px;
        }

        .category-badge {
            display: inline-block;
            background-color: #ebf4ff;
            color: #15549A;
            padding: 1px 6px;
            border-radius: 3px;
            font-size: 9px;
            font-weight: bold;
        }

        .no-equipment {
            color: #a0aec0;
            font-style: italic;
        }

        .footer {
            margin-top: 20px;
            text-align: center;
            font-size: 9px;
            color: #a0aec0;
        }
    </style>
</head>

<body>
    <h1>Departamento: {{ $department->name }}</h1>
    <div class="subtitle">Reporte de Empleados y Equipos Asignados</div>

    <table>
        <thead>
            <tr>
                <th style="width: 25%;">Empleado</th>
                <th style="width: 75%;">Equipos Asignados</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($rows as $row)
                <tr>
                    <td><strong>{{ $row['employee'] }}</strong></td>
                    <td>{{ $row['equipment'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Generado el {{ now()->format('d/m/Y H:i') }} — Inventario Tech
    </div>
</body>

</html>
