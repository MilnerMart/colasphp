<div class="panel">
    <h2>Estado actual</h2>

    <div class="stats">
        <div class="stat">
            <span>Total</span>
            <strong>{{ $queue->count() }}</strong>
        </div>
        <div class="stat">
            <span>Frente</span>
            <strong>{{ $queue->front() ?? 'Vacia' }}</strong>
        </div>
        <div class="stat">
            <span>Final</span>
            <strong>{{ $queue->back() ?? 'Vacia' }}</strong>
        </div>
    </div>

    <div class="queue" aria-label="Elementos de la cola">
        @forelse ($items as $item)
            <article class="queue-item {{ $item['is_front'] ? 'front' : '' }} {{ $item['is_back'] ? 'back' : '' }}">
                <div class="queue-value">{{ $item['value'] }}</div>
                <div class="badge-row">
                    <span class="badge">Posicion {{ $item['position'] }}</span>
                    @if ($item['is_front'])
                        <span class="badge badge-front">Frente</span>
                    @endif
                    @if ($item['is_back'])
                        <span class="badge badge-back">Final</span>
                    @endif
                </div>
            </article>
        @empty
            <div class="empty">La cola esta vacia.</div>
        @endforelse
    </div>
</div>
