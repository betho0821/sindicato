<?php

namespace App\Http\Controllers;

use App\Models\Dependencia;
use Illuminate\Http\Request;

class DependenciaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $dependencias = \App\Models\Dependencia::all();
        return view('dependencias.index', compact('dependencias'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dependencias.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $nombre = strtoupper($request->nombre);

        $existe = \App\Models\Dependencia::where('nombre', $nombre)->exists();

        if ($existe) {
            return back()
                ->withErrors(['nombre' => 'Esta dependencia ya fue registrada'])
                ->withInput();
        }

        \App\Models\Dependencia::create([
            'nombre' => $nombre
        ]);

        return redirect('/dependencias')->with('success', 'Dependencia registrada con éxito');
    }
    /**
     * Display the specified resource.
     */
    public function show(Dependencia $dependencia)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Dependencia $dependencia)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Dependencia $dependencia)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Dependencia $dependencia)
    {
        //
    }
}
