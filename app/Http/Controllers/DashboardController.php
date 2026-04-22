<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Agremiado;
use App\Models\Cuota;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalAgremiados = Agremiado::count();

        $totalCuotas = Cuota::sum('cantidad');

        $totalSindical = Cuota::where('tipo', 'sindical')->sum('cantidad');
        $totalAbogado = Cuota::where('tipo', 'abogado')->sum('cantidad');

        $ultimasCuotas = Cuota::with('agremiado')
            ->latest()
            ->take(5)
            ->get();

        // 👇 GRÁFICA
        $cuotasPorMes = Cuota::select(
            DB::raw('MONTH(fecha_pago) as mes'),
            DB::raw('SUM(CASE WHEN tipo = "sindical" THEN cantidad ELSE 0 END) as sindical'),
            DB::raw('SUM(CASE WHEN tipo = "abogado" THEN cantidad ELSE 0 END) as abogado')
        )
            ->groupBy('mes')
            ->orderBy('mes')
            ->get();

        return view('dashboard', compact(
            'totalAgremiados',
            'totalCuotas',
            'totalSindical',
            'totalAbogado',
            'ultimasCuotas',
            'cuotasPorMes'
        ));
    }
}