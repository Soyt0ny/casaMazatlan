<?php

namespace App\Http\Controllers;

use App\Models\Clientes;
use Illuminate\Http\Request;

class ClientesController extends Controller
{
    public function index(Request $request)
    {   
        $clientes = Clientes::when($request->search, function($query) use ($request) {
            return $query->where('nombre', 'like', "%{$request->search}%")
                        ->orWhere('edad', 'like', "%{$request->search}%")
                        ->orWhere('genero', 'like', "%{$request->search}%");
        })->paginate(30);

        return view('clientes.index', compact('clientes'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:255',
            'edad' => 'required|integer|min:0|max:150',
            'genero' => 'required|in:hombre,mujer,otro',
        ]);

        $attrs = ['nombre','edad','genero'];
        $payload = [];
        foreach($attrs as $a){
            $payload[$a] = $request->$a;
        }

        Clientes::create($payload);

        return redirect()->route('clientes.index')->with('success', 'Cliente creado correctamente.');
    }


    public function edit($id)
    {
        $cliente = Clientes::findOrFail($id);
        return view('clientes.edit', compact('cliente'));
    }

    
    public function update(Request $request, $id)
    {
        $attrs = ['nombre','edad','genero'];
        $rules = [
            'nombre' => 'required|string|max:255',
            'edad' => 'required|integer|min:0|max:150',
            'genero' => 'required|in:hombre,mujer,otro',
        ];
        $request->validate($rules);
        $payload = [];
        foreach($attrs as $a){
            $payload[$a] = $request->$a;
        }
        $cliente = Clientes::findOrFail($id);
        $cliente->update($payload);
        return redirect()->route('clientes.index')->with('success','Cliente actualizado.');
    }

    public function destroy($id)
    {
        $cliente = Clientes::findOrFail($id);
        $cliente->delete();
        return redirect()->route('clientes.index')->with('success','Cliente eliminado.');
    }
}
