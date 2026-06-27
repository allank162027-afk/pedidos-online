<h1>Editar Categoría</h1>

<form action="{{ route('categories.update', $category) }}" method="POST">

    @csrf
    @method('PUT')

    <input
        type="text"
        name="name"
        value="{{ $category->name }}"
    >

    <br><br>

    <textarea name="description">{{ $category->description }}</textarea>

    <br><br>

    <button type="submit">
        Actualizar
    </button>

</form>