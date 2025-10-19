<!-- resources/views/insumos/edit.blade.php -->

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Insumo</title>
</head>
<body>
    <h1>Editar Insumo: {{ $insumo->nombre }}</h1>

    <form action="{{ route('insumos.update', $insumo->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="nombre">Nombre:</label>
        <input type="text" name="nombre" id="nombre" value="{{ $insumo->nombre }}" required><br><br>

        <label for="unidad">Unidad:</label>
        <input type="text" name="unidad" id="unidad" value="{{ $insumo->unidad }}" required><br><br>

        <label for="categoria_id">Categoría:</label>
        <select name="categoria_id" id="categoria_id">
            @foreach($categorias as $categoria)
                <option value="{{ $categoria->id }}" {{ $insumo->categoria_id == $categoria->id ? 'selected' : '' }}>
                    {{ $categoria->nombre }}
                </option>
            @endforeach
        </select><br><br>

        <label for="stock">Stock:</label>
        <input type="number" name="stock" id="stock" value="{{ $insumo->stock }}" required><br><br>

        <label for="precio_compra">Precio de compra:</label>
        <input type="number" name="precio_compra" id="precio_compra" value="{{ $insumo->precio_compra }}" step="0.01"><br><br>

        <button type="submit">Actualizar</button>
    </form>

    <br>
    <a href="{{ route('insumos.index') }}">Volver al listado</a>
</body>
</html>
