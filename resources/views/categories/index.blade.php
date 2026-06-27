<h1>Listado de Categorías</h1>

<a href="/categories/create">Nueva Categoría</a>

<hr>

@foreach($categories as $category)

    <p>
        {{ $category->name }}

        <a href="{{ route('categories.edit', $category) }}">
            Editar
        </a>

        <form
            action="{{ route('categories.destroy', $category) }}"
            method="POST"
            style="display:inline"
        >
            @csrf
            @method('DELETE')

            <button type="submit">
                Eliminar
            </button>
        </form>

    </p>

@endforeach