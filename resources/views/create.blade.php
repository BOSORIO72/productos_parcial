<!DOCTYPE html>
<html>
<head>
    <title>Nuevo Producto</title>
</head>
<body>
    <h1>Crear Producto</h1>
    <form action="{{ route('productos.store') }}" method="POST">
        @csrf
        <input type="text" name="codigo" placeholder="Código" required><br>
        <input type="text" name="nombre" placeholder="Nombre" required><br>
        <input type="text" name="categoria" placeholder="Categoría" required><br>
        <input type="number" name="precio" placeholder="Precio" required><br>
        <input type="number" name="stock" placeholder="Stock" required><br>
        <button type="submit">Guardar Producto</button>
    </form>
</body>
</html>