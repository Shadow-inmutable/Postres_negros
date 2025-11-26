<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Movimiento #{{ $movement->id }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #444; padding: 6px; text-align: left; }
        h2 { text-align: center; }
    </style>
</head>

<body>

    <h2>Reporte de Movimiento</h2>

    <p><strong>ID:</strong> {{ $movement->id }}</p>
    <p><strong>Tipo:</strong> {{ $movement->type }}</p>
    <p><strong>Cantidad:</strong> {{ $movement->ammount }}</p>
    <p><strong>Punto de Venta:</strong> {{ $movement->sale_point }}</p>
    <p><strong>Nota:</strong> {{ $movement->note }}</p>
    <p><strong>Producto:</strong> {{ $movement->product->name }}</p>
    <p><strong>Fecha:</strong> {{ $movement->created_at }}</p>

</body>
</html>