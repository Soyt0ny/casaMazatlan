@extends('layouts.app')

@section('title', 'Editar Cliente')

@section('content')
    <section class="form-container">
        <header class="form-header">
            <h2>Editar Cliente</h2>
        </header>

        <form action="{{ route('clientes.update', $cliente->id) }}" method="POST" class="form-content">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label for="nombre">Nombre:</label>
                <input type="text" id="nombre" name="nombre" required value="{{ old('nombre', $cliente->nombre) }}">
                @error('nombre') <div class="error">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label for="edad">Edad:</label>
                <input type="number" id="edad" name="edad" required value="{{ old('edad', $cliente->edad) }}">
                @error('edad') <div class="error">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label for="genero">Género:</label>
                <select id="genero" name="genero" required>
                    <option value="hombre" {{ old('genero', $cliente->genero)=='hombre' ? 'selected' : '' }}>Masculino</option>
                    <option value="mujer" {{ old('genero', $cliente->genero)=='mujer' ? 'selected' : '' }}>Femenino</option>
                    <option value="otro" {{ old('genero', $cliente->genero)=='otro' ? 'selected' : '' }}>Otro</option>
                </select>
                @error('genero') <div class="error">{{ $message }}</div> @enderror
            </div>
            <div class="form-actions">
                <button type="submit" class="btn primary">Guardar</button>
                <a href="{{ route('clientes.index') }}" class="btn secondary">Cancelar</a>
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
@endsection