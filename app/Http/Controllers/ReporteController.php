<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ReporteController extends Controller
{
    public function ventasPdf(Request $request)
    {
        $fechaInicio = $request->input('fecha_inicio');
        $fechaFin    = $request->input('fecha_fin');

        $query = DB::table('sales as s')
            ->join('users as u', 's.user_id', '=', 'u.id')
            ->join('channels as c', 's.channel_id', '=', 'c.id')
            ->join('products as p', 's.product_id', '=', 'p.id')
            ->join('packagings as pk', 'p.packaging_id', '=', 'pk.id')
            ->leftJoin('channel_product as cp', function ($join) {
                $join->on('cp.channel_id', '=', 's.channel_id')
                     ->on('cp.product_id', '=', 's.product_id');
            })
            ->select(
                's.id',
                's.sale_date',
                's.quantity',
                'u.name as vendedor',
                'c.name as canal',
                'p.name as producto',
                'p.size as tamano',
                'pk.name as empaque',
                DB::raw('COALESCE(cp.price, 0) as precio_unitario'),
                DB::raw('(s.quantity * COALESCE(cp.price, 0)) as subtotal')
            )
            ->orderByDesc('s.sale_date')
            ->orderByDesc('s.id');

        if ($fechaInicio) {
            $query->whereDate('s.sale_date', '>=', $fechaInicio);
        }
        if ($fechaFin) {
            $query->whereDate('s.sale_date', '<=', $fechaFin);
        }

        $ventas = $query->get();

        $totalUnidades = $ventas->sum('quantity');
        $totalIngresos = $ventas->sum('subtotal');
        $generadoEn    = Carbon::now()->format('d/m/Y H:i');

        $pdf = Pdf::loadView('reports.ventas_pdf', compact(
            'ventas',
            'totalUnidades',
            'totalIngresos',
            'fechaInicio',
            'fechaFin',
            'generadoEn'
        ))->setPaper('letter', 'portrait');

        return $pdf->stream('reporte-ventas.pdf');
    }
}