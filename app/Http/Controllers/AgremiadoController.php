<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Agremiado;
use App\Models\Dependencia;
use Carbon\Carbon;

class AgremiadoController extends Controller
{
    public function index(Request $request)
    {
        $buscar = $request->buscar;

        $agremiados = Agremiado::with('dependencia')
            ->when($buscar, function ($query, $buscar) {
                $query->where(function ($q) use ($buscar) {
                    $q->where('nombre', 'like', "%$buscar%")
                        ->orWhere('apellido_paterno', 'like', "%$buscar%")
                        ->orWhere('apellido_materno', 'like', "%$buscar%")
                        ->orWhere('curp', 'like', "%$buscar%")
                        ->orWhere('numero_control', 'like', "%$buscar%");
                });
            })
            ->get();

        return view('agremiados.index', compact('agremiados'));
    }

    public function create()
    {
        $dependencias = Dependencia::all();
        return view('agremiados.create', compact('dependencias'));
    }

    public function store(Request $request)
    {
        // VALIDACIONES
        $request->validate([
            'numero_control' => 'required|max:50',
            'nombre' => 'required|max:100',
            'apellido_paterno' => 'required|max:100',
            'apellido_materno' => 'required|max:100',
            'fecha_nacimiento' => 'required|date',
            'curp' => 'required|size:18|unique:agremiados,curp',
            'rfc' => 'required|max:13',
            'expediente_juridico' => 'nullable|max:50',
            'dependencia_id' => 'required|exists:dependencias,id'
        ], [
            'curp.unique' => 'Esta CURP ya está registrada',
            'curp.size' => 'La CURP debe tener 18 caracteres'
        ]);

        // GENERAR EXPEDIENTE AUTOMÁTICO
        $año = Carbon::now()->year;
        $ultimo = Agremiado::whereYear('created_at', $año)->count() + 1;
        $numeroExpediente = $ultimo . '/' . $año;

        // GUARDAR
        Agremiado::create([
            'numero_control' => strtoupper($request->numero_control),
            'nombre' => strtoupper($request->nombre),
            'apellido_paterno' => strtoupper($request->apellido_paterno),
            'apellido_materno' => strtoupper($request->apellido_materno),
            'fecha_nacimiento' => $request->fecha_nacimiento,
            'curp' => strtoupper($request->curp),
            'rfc' => strtoupper($request->rfc),
            'expediente_juridico' => strtoupper($request->expediente_juridico),
            'numero_expediente' => $numeroExpediente,
            'dependencia_id' => $request->dependencia_id
        ]);

        return redirect('/agremiados')->with('success', 'Agremiado registrado correctamente');
    }
    public function edit($id)
    {
        $agremiado = Agremiado::findOrFail($id);
        $dependencias = Dependencia::all();

        return view('agremiados.edit', compact('agremiado', 'dependencias'));
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'numero_control' => 'required',
            'nombre' => 'required',
            'apellido_paterno' => 'required',
            'apellido_materno' => 'required',
            'fecha_nacimiento' => 'required|date',
            'curp' => 'required|size:18|unique:agremiados,curp,' . $id,
            'rfc' => 'required',
            'dependencia_id' => 'required'
        ]);

        $agremiado = Agremiado::findOrFail($id);

        $agremiado->update([
            'numero_control' => strtoupper($request->numero_control),
            'nombre' => strtoupper($request->nombre),
            'apellido_paterno' => strtoupper($request->apellido_paterno),
            'apellido_materno' => strtoupper($request->apellido_materno),
            'fecha_nacimiento' => $request->fecha_nacimiento,
            'curp' => strtoupper($request->curp),
            'rfc' => strtoupper($request->rfc),
            'expediente_juridico' => strtoupper($request->expediente_juridico),
            'dependencia_id' => $request->dependencia_id
        ]);

        return redirect('/agremiados')->with('success', 'Agremiado actualizado correctamente');
    }
    public function destroy($id)
    {
        $agremiado = Agremiado::findOrFail($id);
        $agremiado->delete();

        return redirect('/agremiados')->with('success', 'Agremiado eliminado');
    }
    public function show(Request $request, $id)
    {
        $agremiado = \App\Models\Agremiado::with('dependencia')->findOrFail($id);

        $query = $agremiado->cuotas();

        // FILTRO POR TIPO
        if ($request->tipo) {
            $query->where('tipo', $request->tipo);
        }

        // FILTRO POR FECHA
        if ($request->fecha_inicio) {
            $query->whereDate('fecha_pago', '>=', $request->fecha_inicio);
        }

        if ($request->fecha_fin) {
            $query->whereDate('fecha_pago', '<=', $request->fecha_fin);
        }

        $cuotas = $query->orderBy('fecha_pago', 'desc')->get();

        // TOTALES
        $total = $cuotas->sum('cantidad');
        $totalSindical = $cuotas->where('tipo', 'sindical')->sum('cantidad');
        $totalAbogado = $cuotas->where('tipo', 'abogado')->sum('cantidad');

        return view('agremiados.show', compact(
            'agremiado',
            'cuotas',
            'total',
            'totalSindical',
            'totalAbogado'
        ));
    }
}