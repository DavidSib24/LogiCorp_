<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Monthly Report</title>

    <style>
        /* Configuración de página y márgenes */
        @page {
            margin: 1.5cm 1.5cm 2cm 1.5cm;
        }

        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 11px;
            line-height: 1.5;
            color: #334155; /* Gris pizarra oscuro, más suave que el negro puro */
            margin: 0;
            padding: 0;
        }

        /* Encabezado Corporativo */
        .header-container {
            width: 100%;
            border-bottom: 2px solid #e2e8f0;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }

        .header-left {
            float: left;
            width: 60%;
        }

        .header-right {
            float: right;
            width: 40%;
            text-align: right;
        }

        .company-name {
            font-size: 18px;
            font-weight: bold;
            color: #0f766e; /* Esmeralda Corporativo coincidente con tu web */
            margin: 0;
        }

        .report-subtitle {
            font-size: 11px;
            color: #64748b;
            margin-top: 3px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .meta-text {
            font-size: 11px;
            color: #475569;
            margin: 0;
        }

        .meta-date {
            font-weight: bold;
            color: #0f766e;
        }

        /* Limpiador de floats para evitar que la tabla colapse con el header */
        .clearfix {
            clear: both;
        }

        /* Tabla Estilizada */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th {
            background-color: #0f766e; /* Fondo esmeralda corporativo */
            color: #ffffff;
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 10px 12px;
            border: none;
        }

        td {
            padding: 9px 12px;
            border-bottom: 1px solid #f1f5f9;
            color: #334155;
        }

        /* Filas intercaladas (Zebra) */
        tbody tr:nth-child(even) {
            background-color: #f8fafc;
        }

        /* Alineaciones y utilidades */
        .text-left { text-align: left; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        
        .fw-bold { font-weight: bold; }
        .text-muted { color: #64748b; }

        /* Cuadro de Resumen / Totales */
        .totals-box {
            margin-top: 30px;
            width: 40%; /* Ocupa menos espacio lateral */
            float: right; /* Alineado a la derecha del reporte */
            border-radius: 8px;
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
        }

        .totals-title {
            background-color: #115e59; /* Un tono esmeralda un poco más oscuro */
            color: #ffffff;
            font-size: 11px;
            font-weight: bold;
            padding: 8px 12px;
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .totals-body {
            padding: 10px 12px;
        }

        .totals-row {
            margin: 6px 0;
            font-size: 11px;
        }

        .totals-value {
            float: right;
            font-weight: bold;
            color: #0f766e;
        }

        /* Pie de página estático de DomPDF */
        .footer {
            position: fixed;
            bottom: -0.5cm;
            left: 0;
            right: 0;
            font-size: 9px;
            text-align: center;
            color: #94a3b8;
            border-top: 1px solid #e2e8f0;
            padding-top: 8px;
        }

        .page-break {
            page-break-after: always;
        }
    </style>
</head>

<body>

<!-- HEADER -->
<div class="header-container">
    <div class="header-left">
        <div class="company-name">LogiCorp</div>
        <div class="report-subtitle">Monthly Sales Report</div>
    </div>
    <div class="header-right">
        <p class="meta-text">Executive Business Document</p>
        <p class="meta-text">Generated: <span class="meta-date">{{ $date }}</span></p>
    </div>
    <div class="clearfix"></div>
</div>

<!-- TABLE -->
<table>
    <thead>
        <tr>
            <th class="text-center" width="15%">#ID</th>
            <th class="text-left" width="45%">Product Description</th>
            <th class="text-center" width="20%">Units Sold</th>
            <th class="text-right" width="20%">Total Income</th>
        </tr>
    </thead>
    <tbody>
        @foreach($data as $row)
        <tr>
            <td class="text-center text-muted" style="font-size: 10px;">#{{ $row->product_id }}</td>
            <td class="text-left fw-bold">{{ $row->product_name }}</td>
            <td class="text-center">{{ $row->total_units }} u.</td>
            <td class="text-right fw-bold">${{ number_format($row->total_income, 2) }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<!-- TOTALS -->
<div class="totals-box">
    <div class="totals-title">Summary Totals</div>
    <div class="totals-body">
        <div class="totals-row">
            <span class="text-muted">Total Units:</span>
            <span class="totals-value">{{ $totals->units }}</span>
            <div class="clearfix"></div>
        </div>
        <div class="totals-row" style="border-top: 1px dashed #e2e8f0; padding-top: 6px; margin-top: 6px;">
            <span class="text-muted">Total Net Income:</span>
            <span class="totals-value" style="font-size: 12px;">${{ number_format($totals->income, 2) }}</span>
            <div class="clearfix"></div>
        </div>
    </div>
</div>
<div class="clearfix"></div>

<!-- FOOTER -->
<div class="footer">
    LogiCorp Confidential Business Report — Generated automatically by ERP System. All rights reserved.
</div>

</body>
</html>