<h1>Nuevo Producto</h1>

<form action="{{ route('products.store') }}" method="POST">

    @csrf

    <label>Nombre</label>
    <br>
    <input type="text" name="name">
    <br><br>

    <label>Descripción</label>
    <br>
    <textarea name="description"></textarea>
    <br><br>

    <label>Precio</label>
    <br>
    <input type="number" step="0.01" name="price">
    <br><br>

    <label>Categoría</label>
    <br>

    <select name="category_id">

        @foreach($categories as $category)

            <option value="{{ $category->id }}">
                {{ $category->name }}
            </option>

        @endforeach

    </select>

    <br><br>

    <button type="submit">
        Guardar
    </button>

</form>