<h1>Nueva Categoría</h1>

<form action="{{ route('categories.store') }}" method="POST">
    @csrf

    <input
        type="text"
        name="name"
        placeholder="Nombre de la categoría"
    >

    <br><br>

    <textarea
        name="description"
        placeholder="Descripción"
    ></textarea>

    <br><br>

    <button type="submit">
        Guardar
    </button>
</form>