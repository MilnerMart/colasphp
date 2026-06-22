<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Demostracion de Colas en PHP</title>
    <style>
        :root {
            color-scheme: light;
            --bg: #f6f7fb;
            --panel: #ffffff;
            --text: #172033;
            --muted: #667085;
            --line: #d9dee8;
            --accent: #1f7a8c;
            --accent-dark: #155d6b;
            --danger: #b42318;
            --danger-bg: #fff1f0;
            --ok-bg: #eaf7f0;
            --ok-text: #17663a;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: var(--bg);
            color: var(--text);
            font-family: Arial, Helvetica, sans-serif;
        }

        main {
            width: min(1120px, calc(100% - 32px));
            margin: 0 auto;
            padding: 32px 0;
        }

        h1,
        h2,
        p {
            margin-top: 0;
        }

        h1 {
            font-size: 32px;
            margin-bottom: 8px;
        }

        h2 {
            font-size: 20px;
            margin-bottom: 16px;
        }

        .intro {
            color: var(--muted);
            max-width: 760px;
            line-height: 1.55;
            margin-bottom: 24px;
        }

        .layout {
            display: grid;
            grid-template-columns: 360px 1fr;
            gap: 20px;
            align-items: start;
        }

        .panel {
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: 8px;
            padding: 20px;
        }

        .stack {
            display: grid;
            gap: 16px;
        }

        label {
            display: block;
            font-weight: 700;
            margin-bottom: 8px;
        }

        input[type="text"] {
            width: 100%;
            height: 42px;
            border: 1px solid var(--line);
            border-radius: 6px;
            color: var(--text);
            padding: 0 12px;
            font-size: 15px;
        }

        input[type="text"]:focus {
            border-color: var(--accent);
            outline: 3px solid rgba(31, 122, 140, 0.15);
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 12px;
        }

        button,
        .button {
            min-height: 40px;
            border: 0;
            border-radius: 6px;
            background: var(--accent);
            color: #ffffff;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            font-weight: 700;
            padding: 0 14px;
            text-decoration: none;
        }

        button:hover,
        .button:hover {
            background: var(--accent-dark);
        }

        .button-secondary {
            background: #344054;
        }

        .button-secondary:hover {
            background: #1f2937;
        }

        .button-danger {
            background: var(--danger);
        }

        .button-danger:hover {
            background: #8f1c13;
        }

        .notice {
            border-radius: 6px;
            padding: 12px 14px;
            margin-bottom: 20px;
            line-height: 1.4;
        }

        .notice-ok {
            background: var(--ok-bg);
            color: var(--ok-text);
            border: 1px solid #b7e2c8;
        }

        .notice-error {
            background: var(--danger-bg);
            color: var(--danger);
            border: 1px solid #ffc9c3;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            margin-bottom: 16px;
        }

        .stat {
            border: 1px solid var(--line);
            border-radius: 8px;
            padding: 14px;
            background: #fbfcfe;
            min-width: 0;
        }

        .stat span {
            display: block;
            color: var(--muted);
            font-size: 13px;
            margin-bottom: 6px;
        }

        .stat strong {
            display: block;
            overflow-wrap: anywhere;
            font-size: 18px;
        }

        .queue {
            display: flex;
            gap: 12px;
            overflow-x: auto;
            padding: 8px 2px 18px;
            min-height: 118px;
        }

        .queue-item {
            border: 2px solid var(--line);
            border-radius: 8px;
            min-width: 150px;
            max-width: 220px;
            padding: 14px;
            background: #ffffff;
            position: relative;
        }

        .queue-item.front {
            border-color: var(--accent);
        }

        .queue-item.back {
            border-color: #7a5c00;
        }

        .queue-value {
            font-weight: 700;
            overflow-wrap: anywhere;
            margin-bottom: 10px;
        }

        .badge-row {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }

        .badge {
            border-radius: 999px;
            background: #edf2f7;
            color: #344054;
            font-size: 12px;
            font-weight: 700;
            padding: 4px 8px;
        }

        .badge-front {
            background: #dff4f8;
            color: #155d6b;
        }

        .badge-back {
            background: #fff5cc;
            color: #664d00;
        }

        .empty {
            width: 100%;
            border: 1px dashed var(--line);
            border-radius: 8px;
            color: var(--muted);
            padding: 28px;
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border-bottom: 1px solid var(--line);
            padding: 12px 8px;
            text-align: left;
            vertical-align: top;
        }

        th {
            color: var(--muted);
            font-size: 13px;
        }

        td {
            overflow-wrap: anywhere;
        }

        .code {
            background: #101828;
            border-radius: 8px;
            color: #e4e7ec;
            font-family: Consolas, Monaco, monospace;
            font-size: 13px;
            line-height: 1.6;
            overflow-x: auto;
            padding: 16px;
        }

        @media (max-width: 860px) {
            main {
                width: min(100% - 20px, 680px);
                padding: 20px 0;
            }

            .layout,
            .stats {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <main>
        <h1>Colas en PHP con Laravel</h1>
        <p class="intro">
            Una cola es una estructura FIFO: el primer elemento que entra es el primero que sale.
            Esta vista muestra creacion, insercion, busqueda y eliminacion usando una clase PHP integrada en MVC.
        </p>

        @if (session('status'))
            <div class="notice notice-ok">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="notice notice-error">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <div class="layout">
            @include('queues.partials.controls')

            <section class="stack">
                @include('queues.partials.state')
                @include('queues.partials.search-results')
                @include('queues.partials.php-reference')
            </section>
        </div>
    </main>
</body>
</html>
