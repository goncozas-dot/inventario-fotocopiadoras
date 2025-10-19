<!-- resources/views/insumos/show.blade.php -->

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalle del Insumo</title>
</head>
<body>
    <h1>Detalle del Insumo</h1>

    <p><strong>Nombre:</strong> {{ $insumo->nombre }}</p>
    <p><strong>Unidad:</strong> {{ $insumo->unidad }}</p>
    <p><strong>Categoría:</strong> {{ $insumo->categoria->nombre ?? 'Sin categoría' }}</p>
    <p><strong>Stock:</strong> {{ $insumo->stock }}</p>
    <p><strong>Precio Compra:</strong> {{ $insumo->precio_compra }}</p>

    <a href="{{ route('insumos.index') }}">← Volver al listado</a>
</body>
</html>
