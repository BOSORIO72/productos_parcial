<h1>Inventario de Productos</h1>

<a href="{{ route('productos.create') }}">Registrar Nuevo Producto</a>
<br><br>

@if($productos->count())
    <table border="1" cellpadding="8">
        <thead>
            <tr>
                <th>Código</th>
                <th>Nombre</th>
                <th>Categoría</th>
                <th>Precio</th>
                <th>Stock</th>
            </tr>
        </thead>
        <tbody>
            @foreach($productos as $producto)
                <tr>
                    <td>{{ $producto->codigo }}</td>
                    <td>{{ $producto->nombre }}</td>
                    <td>{{ $producto->categoria }}</td>
                    <td>${{ $producto->precio }}</td>
                    <td>{{ $producto->stock }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@else
    <p>No hay productos registrados.</p>
@endif