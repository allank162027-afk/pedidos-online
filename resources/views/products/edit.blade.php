<h1>Editar Producto</h1>

<form action="{{ route('products.update', $product) }}" method="POST">

    @csrf
    @method('PUT')

    <label>Nombre</label>
    <br>
    <input
        type="text"
        name="name"
        value="{{ $product->name }}"
    >

    <br><br>

    <label>Descripción</label>
    <br>

    <textarea name="description">{{ $product->description }}</textarea>

    <br><br>

    <label>Precio</label>
    <br>

    <input
        type="number"
        step="0.01"
        name="price"
        value="{{ $product->price }}"
    >

    <br><br>

    <label>Categoría</label>
    <br>

    <select name="category_id">

        @foreach($categories as $category)

            <option
                value="{{ $category->id }}"
                {{ $product->category_id == $category->id ? 'selected' : '' }}
            >
                {{ $category->name }}
            </option>

        @endforeach

    </select>

    <br><br>

    <button type="submit">
        Actualizar
    </button>

</form>