@foreach($products as $product)

    <p>

        {{ $product->name }}
        -
        {{ $product->category->name }}
        -
        ${{ $product->price }}

        <a href="{{ route('products.edit', $product) }}">
            Editar
        </a>

        <form
            action="{{ route('products.destroy', $product) }}"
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