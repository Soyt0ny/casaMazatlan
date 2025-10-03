<?php

namespace App\Http\Controllers;

use App\Models\Clientes;
use App\Models\Creditos;
use Illuminate\Http\Request;

class CreditosController extends Controller
{
    public function index()
    {
        $credits = Creditos::paginate(30);
        return view('creditos.index', compact('credits'));
    }

    public function show($id)
    {
        $credits = Creditos::where('cliente_id', $id)
            ->with('cliente')
            ->paginate(30);

        return view('creditos.show', compact('credits'));
    }

    public function create()
    {
        $clientes = \App\Models\Clientes::orderBy('nombre')->get();
        return view('creditos.create', compact('clientes'));
    }


    public function store(Request $request)
    {
        $data = $request->validate([
            'cliente_id' => 'required|integer|exists:clientes,id',
            'monto_solicitado' => 'required|numeric|min:0',
            'monto_ofrecido' => 'nullable|numeric|min:0',
            'monto_pagado' => 'nullable|numeric|min:0',
            'fecha_solicitud' => 'required|date',
        ]);

        $attrs = ['cliente_id','monto_solicitado','monto_ofrecido','monto_pagado','fecha_solicitud'];
        $payload = [];
        foreach($attrs as $a){
            $payload[$a] = $request->$a;
        }

        Creditos::create($payload);

        return redirect()->route('creditos.index')->with('success', 'Crédito creado correctamente.');
    }

    public function edit($id)
    {
        $credito = Creditos::findOrFail($id);
        $clientes = Clientes::orderBy('nombre')->get();
        return view('creditos.edit', compact('credito','clientes'));
    }

    public function update(Request $request, $id)
    {
        $rules = [
            'cliente_id' => 'required|integer|exists:clientes,id',
            'monto_solicitado' => 'required|numeric|min:0',
            'monto_ofrecido' => 'nullable|numeric|min:0',
            'monto_pagado' => 'nullable|numeric|min:0',
            'fecha_solicitud' => 'required|date',
        ];
        $request->validate($rules);
    $attrs = ['cliente_id','monto_solicitado','monto_ofrecido','monto_pagado','fecha_solicitud'];
        $payload = [];
        foreach($attrs as $a){
            $payload[$a] = $request->$a;
        }
        $credito = Creditos::findOrFail($id);
        $credito->update($payload);
        return redirect()->route('creditos.index')->with('success','Crédito actualizado.');
    }

    public function destroy($id)
    {
        $credito = Creditos::findOrFail($id);
        $credito->delete();
        return redirect()->route('creditos.index')->with('success','Crédito eliminado.');
    }
}
