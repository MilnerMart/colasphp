<?php

namespace App\Http\Controllers;

use App\Services\QueueStructure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class QueueController extends Controller
{
    private const SESSION_KEY = 'demo_queue_items';

    public function index(Request $request): View
    {
        $queue = $this->queueFromSession($request);
        $search = trim((string) $request->query('search', ''));
        $results = $search === '' ? [] : $queue->search($search);

        return view('queues.index', [
            'queue' => $queue,
            'items' => $queue->toDetailedArray(),
            'search' => $search,
            'results' => $results,
        ]);
    }

    public function create(Request $request): RedirectResponse
    {
        $request->session()->put(self::SESSION_KEY, []);

        return redirect()
            ->route('queues.index')
            ->with('status', 'Cola creada correctamente. Ahora esta vacia y lista para insertar datos.');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'value' => ['required', 'string', 'max:100'],
        ], [
            'value.required' => 'Ingresa un valor para insertarlo en la cola.',
            'value.max' => 'El valor no debe superar los 100 caracteres.',
        ]);

        $queue = $this->queueFromSession($request);
        $queue->enqueue($validated['value']);
        $this->saveQueue($request, $queue);

        return redirect()
            ->route('queues.index')
            ->with('status', "Se inserto '{$validated['value']}' al final de la cola.");
    }

    public function dequeue(Request $request): RedirectResponse
    {
        $queue = $this->queueFromSession($request);
        $removed = $queue->dequeue();
        $this->saveQueue($request, $queue);

        if ($removed === null) {
            return redirect()
                ->route('queues.index')
                ->with('status', 'La cola esta vacia. No hay elementos para eliminar.');
        }

        return redirect()
            ->route('queues.index')
            ->with('status', "Se elimino '{$removed}' del frente de la cola.");
    }

    public function clear(Request $request): RedirectResponse
    {
        $queue = $this->queueFromSession($request);
        $queue->clear();
        $this->saveQueue($request, $queue);

        return redirect()
            ->route('queues.index')
            ->with('status', 'Se eliminaron todos los elementos de la cola.');
    }

    private function queueFromSession(Request $request): QueueStructure
    {
        return new QueueStructure($request->session()->get(self::SESSION_KEY, []));
    }

    private function saveQueue(Request $request, QueueStructure $queue): void
    {
        $request->session()->put(self::SESSION_KEY, $queue->toArray());
    }
}
