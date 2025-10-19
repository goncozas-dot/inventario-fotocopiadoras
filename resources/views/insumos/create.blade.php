<!-- resources/views/insumos/create.blade.php -->

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear Insumo</title>
</head>
<body>
    <h1>Agregar Nuevo Insumo</h1>

    <form action="{{ route('insumos.store') }}" method="POST">
        @csrf

        <label for="nombre">Nombre:</label>
        <input type="text" name="nombre" id="nombre" required><br><br>

        <label for="unidad">Unidad:</label>
        <input type="text" name="unidad" id="unidad" required><br><br>

        <label for="categoria_id">Categoría:</label>
        <select name="categoria_id" id="categoria_id">
            @foreach($categorias as $categoria)
                <option value="{{ $categoria->id }}">{{ $categoria->nombre }}</option>
            @endforeach
        </select><br><br>

        <label for="stock">Stock inicial:</label>
        <input type="number" name="stock" id="stock" required><br><br>

        <label for="precio_compra">Precio de compra:</label>
        <input type="number" name="precio_compra" id="precio_compra" step="0.01"><br><br>

        <button type="submit">Guardar</button>
    </form>

    <br>
    <a href="{{ route('insumos.index') }}">Volver al listado</a>
</body>
</html>
