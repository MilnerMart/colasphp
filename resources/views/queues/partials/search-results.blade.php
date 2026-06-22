@if ($search !== '')
    <div class="panel">
        <h2>Resultados de busqueda</h2>
        @if ($results === [])
            <p class="intro">No se encontraron elementos que coincidan con "{{ $search }}".</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Posicion</th>
                        <th>Valor</th>
                        <th>Rol</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($results as $result)
                        <tr>
                            <td>{{ $result['position'] }}</td>
                            <td>{{ $result['value'] }}</td>
                            <td>
                                @if ($result['is_front'])
                                    Frente
                                @elseif ($result['is_back'])
                                    Final
                                @else
                                    Intermedio
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endif
