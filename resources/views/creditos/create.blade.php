@extends('layouts.app')

@section('title', 'Crear Crédito')

@section('content')
    <section class="form-container">
        <header class="form-header">
            <h2>Crear Nuevo Crédito</h2>
        </header>

        <form action="{{ route('creditos.store') }}" method="POST" class="form-content">
            @csrf

            <div class="form-group">
                <label for="cliente_id">Cliente:</label>
                <select id="cliente_id" name="cliente_id" required>
                    <option value="">-- Selecciona un cliente --</option>
                    @foreach($clientes as $cliente)
                        <option value="{{ $cliente->id }}" {{ old('cliente_id') == $cliente->id ? 'selected' : '' }}>{{ $cliente->nombre }} (ID: {{ $cliente->id }})</option>
                    @endforeach
                </select>
                @error('cliente_id') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="monto_solicitado">Monto solicitado:</label>
                <input type="number" step="0.01" id="monto_solicitado" name="monto_solicitado" required value="{{ old('monto_solicitado') }}">
                @error('monto_solicitado') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="monto_ofrecido">Monto ofrecido (opcional):</label>
                <input type="number" step="0.01" id="monto_ofrecido" name="monto_ofrecido" value="{{ old('monto_ofrecido') }}">
                @error('monto_ofrecido') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="monto_pagado">Monto pagado (opcional):</label>
                <input type="number" step="0.01" id="monto_pagado" name="monto_pagado" value="{{ old('monto_pagado', 0) }}">
                @error('monto_pagado') <div class="error">{{ $message }}</div> @enderror
            </div>
            

            <div class="form-group">
                <label for="fecha_solicitud">Fecha de solicitud:</label>
                <input type="date" id="fecha_solicitud" name="fecha_solicitud" required value="{{ old('fecha_solicitud', date('Y-m-d')) }}">
                @error('fecha_solicitud') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn primary">Guardar</button>
                <a href="{{ route('creditos.index') }}" class="btn secondary">Cancelar</a>
            </div>
        </form>
    </section>
@endsection

@section('Styles')
    <style>
        :root{
            --bg:#f7fafc;
            --card:#ffffff;
            --accent:#2563eb;
            --muted:#6b7280;
            --border:#e5e7eb;
            --hover:#f3f4f6;
            --shadow:rgba(0, 0, 0, 0.1);
        }
        .form-container{
            max-width:600px;
            margin:20px auto;
            background:var(--card);
            padding:20px;
            border-radius:8px;
            box-shadow:0 2px 4px var(--shadow);
        }
        .form-header{
            margin-bottom:20px;
            border-bottom:1px solid var(--border);
            padding-bottom:10px;
        }
        .form-header h2{
            margin:0;
            font-size:1.5em;
            color:var(--accent);
        }
        .form-content{
            display:flex;
            flex-direction:column;
            gap:15px;
        }
        .form-group{
            display:flex;
            flex-direction:column;
        }
        .form-group label{
            margin-bottom:5px;
            font-weight:bold;
            color:var(--muted);
        }
        .form-group input,
        .form-group select{
            padding:10px;
            border:1px solid var(--border);
            border-radius:4px;
            font-size:1em;
        }
        .form-group input:focus,
        .form-group select:focus{
            border-color:var(--accent);
            outline:none;
        }
        .form-actions{
            display:flex;
            gap:10px;
            justify-content:flex-end;
        }
    </style>