<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Producto {{ $product->id }} - La Caja de Postres</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #6b4f3a; padding-bottom: 10px; }
        .logo { font-size: 24px; font-weight: bold; color: #6b4f3a; }
        .title { font-size: 20px; margin: 10px 0; }
        .product-info { margin: 20px 0; }
        .info-row { margin: 8px 0; }
        .label { font-weight: bold; color: #6b4f3a; }
        .value { margin-left: 10px; }
        .footer { margin-top: 40px; text-align: center; font-size: 12px; color: #666; }
        .badge { background: #f9ffb8; padding: 2px 8px; border-radius: 10px; font-size: 12px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">La Caja de Postres</div>
        <div class="title">Ficha Técnica del Producto</div>
        <div>Generado el: {{ now()->format('d/m/Y H:i') }}</div>
    </div>

    <div class="product-info">
        <div class="info-row">
            <span class="label">ID del Producto:</span>
            <span class="value">{{ $product->id }}</span>
        </div>
        <div class="info-row">
            <span class="label">Nombre:</span>
            <span class="value">{{ $product->name }}</span>
        </div>
        <div class="info-row">
            <span class="label">Precio:</span>
            <span class="value">${{ number_format($product->price, 2) }}</span>
        </div>
        <div class="info-row">
            <span class="label">Unidad de Medida:</span>
            <span class="value">{{ ucfirst($product->unit) }}</span>
        </div>
        <div class="info-row">
            <span class="label">Stock Disponible:</span>
            <span class="value">{{ $product->ammount }} {{ $product->unit }}</span>
        </div>
        <div class="info-row">
            <span class="label">Fecha de Creación:</span>
            <span class="value">{{ $product->created_at->format('d/m/Y H:i') }}</span>
        </div>
        <div class="info-row">
            <span class="label">Última Actualización:</span>
            <span class="value">{{ $product->updated_at->format('d/m/Y H:i') }}</span>
        </div>
        @if($product->notes)
        <div class="info-row">
            <span class="label">Notas:</span>
            <div class="value" style="margin-top: 10px;">{{ $product->notes }}</div>
        </div>
        @endif
    </div>

    <div class="footer">
        <p>Sistema de Gestión - La Caja de Postres</p>
        <p>Documento generado automáticamente</p>
    </div>
</body>
</html>