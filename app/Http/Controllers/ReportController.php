<?php

namespace App\Http\Controllers;

use App\Models\Channel;
use App\Models\Product;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        // --- 1. TUS DATOS DE GRÁFICOS (conserva los que ya tienes) ---
        $diasFormateados = [];
        $totalesPorDia   = [];
        for ($i = 6; $i >= 0; $i--) {
            $fecha = Carbon::today()->subDays($i);
            $diasFormateados[] = $fecha->format('d/m');
            $totalesPorDia[]   = (int) Sale::whereDate('sale_date', $fecha)->sum('quantity');
        }

        $porCanal = Sale::join('channels', 'sales.channel_id', '=', 'channels.id')
            ->whereYear('sale_date', now()->year)
            ->whereMonth('sale_date', now()->month)
            ->select('channels.name', DB::raw('SUM(sales.quantity) as total'))
            ->groupBy('channels.name')
            ->get();

        $nombresCanales  = $porCanal->pluck('name');
        $totalesPorCanal = $porCanal->pluck('total');

        // --- 2. CONSULTA DEL HISTORIAL CON FILTROS Y ORDENAMIENTO ---
        $query = Sale::with(['channel', 'product'])
            ->join('channels', 'sales.channel_id', '=', 'channels.id')
            ->join('products', 'sales.product_id', '=', 'products.id')
            ->select('sales.*');

        // Búsqueda por texto (producto, tamaño o ruta)
        if ($request->filled('buscar')) {
            $texto = trim($request->buscar);
            $query->where(function ($q) use ($texto) {
                $q->where('products.name', 'like', "%{$texto}%")
                  ->orWhere('products.size', 'like', "%{$texto}%")
                  ->orWhere('channels.name', 'like', "%{$texto}%");
            });
        }

        // Filtro por ruta / canal
        if ($request->filled('channel_id')) {
            $query->where('sales.channel_id', $request->channel_id);
        }

        // Filtro por fecha (desde / hasta)
        if ($request->filled('fecha_desde')) {
            $query->whereDate('sales.sale_date', '>=', $request->fecha_desde);
        }
        if ($request->filled('fecha_hasta')) {
            $query->whereDate('sales.sale_date', '<=', $request->fecha_hasta);
        }

        // Ordenamiento
        $orden = $request->input('orden', 'fecha_desc');
        switch ($orden) {
            case 'fecha_asc':
                $query->orderBy('sales.sale_date', 'asc')->orderBy('sales.id', 'asc');
                break;
            case 'cantidad_desc':
                $query->orderBy('sales.quantity', 'desc')->orderBy('sales.sale_date', 'desc');
                break;
            case 'cantidad_asc':
                $query->orderBy('sales.quantity', 'asc')->orderBy('sales.sale_date', 'desc');
                break;
            case 'ruta_asc':
                $query->orderBy('channels.name', 'asc')->orderBy('sales.sale_date', 'desc');
                break;
            case 'ruta_desc':
                $query->orderBy('channels.name', 'desc')->orderBy('sales.sale_date', 'desc');
                break;
            case 'fecha_desc':
            default:
                $query->orderBy('sales.sale_date', 'desc')->orderBy('sales.id', 'desc');
                break;
        }

        $allSales = $query->paginate(15)->withQueryString();

        // Listas para los selects de filtro y modal de edición
        $channels = Channel::orderBy('name')->get();
        $products = Product::orderBy('name')->get();

        return view('reports.index', compact(
            'diasFormateados',
            'totalesPorDia',
            'nombresCanales',
            'totalesPorCanal',
            'allSales',
            'channels',
            'products'
        ));
    }
}