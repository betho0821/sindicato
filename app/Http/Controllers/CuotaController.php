<?php

namespace App\Http\Controllers;

use App\Models\Cuota;
use Illuminate\Http\Request;

class CuotaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cuotas = \App\Models\Cuota::with('agremiado')->latest()->get();
        return view('cuotas.index', compact('cuotas'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $agremiados = \App\Models\Agremiado::all();
        return view('cuotas.create', compact('agremiados'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'tipo' => 'required',
            'cantidad' => 'required|numeric|min:1',
            'fecha_pago' => 'required|date',
            'agremiado_id' => 'required|exists:agremiados,id'
        ]);

        \App\Models\Cuota::create($request->all());

        return redirect('/cuotas')->with('success', 'Cuota registrada correctamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(Cuota $cuota)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Cuota $cuota)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Cuota $cuota)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Cuota $cuota)
    {
        //
    }
}
