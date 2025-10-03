@extends('layouts.app')
@section('title', 'Usuarios')

@section('content')
    <section class="users-container">
        <header class="users-header">
            <h2>Lista de Usuarios</h2>
            <div class="header-actions">
                <a href="{{ route('clientes.create') }}" class="btn secondary">Nuevo Usuario</a>
            </div>
        </header>

        <div class="toolbar">
            <form action="{{ URL('clientes') }}" method="GET" style="width:100%; display:flex; gap:12px; align-items:center;">
                <div class="search">
                    <input type="text" name="search" id="search" placeholder="Buscar usuario..." value="{{ request('search') }}">
                    <button class="btn" type="submit">Buscar</button>
                </div>
            </form>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th style="width:70px">ID</th>
                        <th>Nombre</th>
                        <th>Edad</th>
                        <th>Genero</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($clientes as $cliente)
                        <tr>
                            <td>{{ $cliente->id }}</td>
                            <td>{{ $cliente->nombre }}</td>
                            <td>{{ $cliente->edad }}</td>
                            <td>{{ $cliente->genero }}</td>
                            <td>
                                <a href="{{ route('clientes.edit', $cliente->id) }}">Editar</a>
                                <form action="{{ route('clientes.destroy', $cliente->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('¿Estás seguro de eliminar este usuario?')">Eliminar</button>
                                </form>
                                <a href="{{ route('creditos.show', $cliente->id) }}">Ver Creditos</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="paginationDiv">
            {{ $clientes->appends(request()->query())->links('pagination::bootstrap-5') }}
        </div>
    </section>
@endsection

@section('Styles')
    <style>
        :root{
            --bg:#f7fafc;
            --card:#ffffff;
            --accent:#2563eb;
            --muted:#6b7280;
            --border:#e6eef8;
            --radius:8px;
        }

        body {
            background: var(--bg);
            font-family: Inter, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
            color: #0f172a;
        }

        .paginationDiv{
            margin-top: 20px;
            display: flex;
            justify-content: center;
        }

        .users-container{
            max-width: 1100px;
            margin: 32px auto;
            padding: 20px;
            background: var(--card);
            border-radius: var(--radius);
            box-shadow: 0 6px 20px rgba(12, 24, 40, 0.06);
        }

        .users-header{
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom: 14px;
        }

        .users-header h2{
            margin:0;
            font-size:1.3rem;
            letter-spacing: -0.2px;
        }

        .header-actions .btn.secondary{
            background: transparent;
            border: 1px solid #e2e8f0;
            color: #111827;
            padding: 8px 12px;
        }

        .toolbar{
            display:flex;
            gap:12px;
            align-items:center;
            margin-bottom: 18px;
        }

        .search{
            flex:1;
            display:flex;
            gap:8px;
        }

        .search input{
            flex:1;
            padding: 10px 12px;
            border: 1px solid #e6eef8;
            border-radius: 8px;
            outline: none;
            transition: box-shadow .12s, border-color .12s;
            background: white;
        }

        .search input:focus{
            box-shadow: 0 4px 12px rgba(37,99,235,0.08);
            border-color: var(--accent);
        }

        .btn{
            padding: 10px 14px;
            border-radius: 8px;
            border: none;
            background: var(--accent);
            color: white;
            cursor: pointer;
            font-weight:600;
        }

        .btn.secondary{
            background: #eef2ff;
            color: var(--accent);
            border: 1px solid rgba(37,99,235,0.08);
        }

        .filters select{
            padding: 10px 12px;
            border-radius: 8px;
            border: 1px solid #e6eef8;
            background: #fff;
        }

        .table-wrapper{
            overflow:auto;
            border-radius: 8px;
            border: 1px solid rgba(15,23,42,0.03);
        }

        table{
            width:100%;
            border-collapse:collapse;
            min-width:720px;
        }

        thead th{
            position: sticky;
            top: 0;
            background: linear-gradient(180deg, #ffffff 0%, #fbfdff 100%);
            padding: 12px 14px;
            text-align:left;
            font-weight:700;
            color: #0f172a;
            border-bottom: 1px solid var(--border);
            font-size:0.95rem;
        }

        tbody td{
            padding: 12px 14px;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
            font-size:0.95rem;
            color: #0b1220;
        }

        tbody tr:hover{
            background: #f8fbff;
        }

        /* Responsive adjustments */
        @media (max-width: 760px) {
            .users-container{ padding: 14px; margin: 18px; }
            .toolbar{ flex-direction: column; align-items: stretch; }
            .filters{ align-self:flex-end; }
            table{ min-width:600px; font-size:0.92rem; }
            thead th:nth-child(4), tbody td:nth-child(4) { display: none; } /* hide password on small screens */
        }
    </style>
@endsection