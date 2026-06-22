<section class="panel stack" aria-labelledby="controls-title">
    <div>
        <h2 id="controls-title">Operaciones</h2>
        <form action="{{ route('queues.create') }}" method="POST">
            @csrf
            <button type="submit" class="button-secondary">Crear / reiniciar cola</button>
        </form>
    </div>

    <form action="{{ route('queues.store') }}" method="POST">
        @csrf
        <label for="value">Insertar valor</label>
        <input type="text" id="value" name="value" value="{{ old('value') }}" maxlength="100" placeholder="Ejemplo: Cliente 1">
        <div class="actions">
            <button type="submit">Encolar</button>
        </div>
    </form>

    <form action="{{ route('queues.index') }}" method="GET">
        <label for="search">Buscar en cola</label>
        <input type="text" id="search" name="search" value="{{ $search }}" placeholder="Valor a buscar">
        <div class="actions">
            <button type="submit">Buscar</button>
            <a class="button button-secondary" href="{{ route('queues.index') }}">Limpiar busqueda</a>
        </div>
    </form>

    <form action="{{ route('queues.dequeue') }}" method="POST">
        @csrf
        @method('DELETE')
        <button type="submit" class="button-danger">Eliminar frente</button>
    </form>

    <form action="{{ route('queues.clear') }}" method="POST">
        @csrf
        @method('DELETE')
        <button type="submit" class="button-danger">Vaciar cola</button>
    </form>
</section>
