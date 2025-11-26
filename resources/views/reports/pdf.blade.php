<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Reporte PDF</title>

    <style>
        body { font-family: sans-serif; font-size: 12px; }
        h2 { text-align: center; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: left; }
        th { background: #eee; }
    </style>
</head>
<body>

    <h2>Reporte General - La Caja de Postres</h2>

    <h3>Entradas</h3>
    <table>
        <tr>
            <th>ID</th>
            <th>Producto</th>
            <th>Cantidad</th>
            <th>Fecha</th>
        </tr>

        @foreach($entradas as $e)
        <tr>
            <td>{{ $e->id }}</td>
            <td>{{ $e->product->name ?? 'Desconocido' }}</td>
            <td>{{ $e->ammount }}</td>
            <td>{{ $e->created_at }}</td>
        </tr>
        @endforeach
    </table>

    <h3>Salidas (Ventas)</h3>
    <table>
        <tr>
            <th>ID</th>
            <th>Producto</th>
            <th>Cantidad</th>
            <th>Fecha</th>
        </tr>

        @foreach($ventas as $v)
        <tr>
            <td>{{ $v->id }}</td>
            <td>{{ $v->product->name ?? 'Desconocido' }}</td>
            <td>{{ $v->ammount }}</td>
            <td>{{ $v->created_at }}</td>
        </tr>
        @endforeach
    </table>

</body>
</html>