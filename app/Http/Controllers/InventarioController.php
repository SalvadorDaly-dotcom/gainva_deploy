<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Inventario;
use App\Models\Insumos;
use App\Models\Almacen;
use App\Models\Karness; // Categorías (relación con Insumos)
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class InventarioController extends Controller
{

    public function update(){

    }
    /**
     * Display a listing of the resource (Original para la vista 'inventario.index').
     * 
     * 
     */
    public function updateInventario(Request $request, $idInventario) 
    { 
    
        try {
        
        $Inventario = Inventario::where('idInsumo', $idInventario)->first();
        
        $request -> validate([
            'cant_atencion' => 'sometimes|numeric|min:0',
            'tipo_cantidad' => 'sometimes|in:d,s',
        ]);

        $Inventario->update($request->all());

        return response()->json(['message' => 'Inventario actualizado correctamente.'], 200);

            //code...
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error al actualizar el inventario' . $e->getMessage()], 500);
            

        }

       
    }




    public function index()
    {
        try {

            
            $fecha_actual = Carbon::now();
            $year_actual = $fecha_actual->year;
            $month_actual = $fecha_actual->month;

            // 1. Agrupar y sumar cant_stock por idInsumo
            $stockPorInsumo = Almacen::select('idInsumo', DB::raw('SUM(cant_stock) as total_stock'))
                ->whereYear('fecha_guardado', $year_actual)
                ->whereMonth('fecha_guardado', $month_actual)
                ->groupBy('idInsumo')
                ->pluck('total_stock', 'idInsumo');

            // 2. Obtener todos los insumos del inventario (con nombre si hay relación)
            $data = Inventario::with('insumos')->get()->map(function ($item) use ($stockPorInsumo) {
                return [
                    'idInsumo'       => $item->idInsumo,
                    'Nombre'         => $item->insumos->Nombre ?? 'Sin nombre',
                    'cant_atencion'  =>  $item->cant_atencion,
                    'stock'  => $stockPorInsumo[$item->idInsumo] ?? 0,
                    'tipo_cantidad'  => $item->tipo_cantidad,
                ];
            });


        } catch (\Exception $e) {
            // Manejo de errores (por ejemplo, registro en logs)
            $data = [];
            return response()->json(['error' => 'Error al obtener los inventarios'], 500);
        }

        return view('inventario.index', compact('data'));
    }

    /**
     * NUEVO MÉTODO: Carga la vista 'dashboard' y pasa las prioridades de Kardex.
     */
    public function dashboardIndex() 
    {
        // Listado de categorías para el filtro del dashboard
        $categorias = Karness::all();

        return view('dashboard', compact('categorias'));
    }

    /**
     * NUEVO MÉTODO: Obtiene los datos de Duración de Insumos (Stock / Consumo Diario),
     * aplicando el filtro de Prioridad (Kardex).
     * ESTE ES EL MÉTODO AJAX QUE LLAMA EL GRÁFICO.
     * * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getDuracionData(Request $request)
    {
        // 1. Captura el ID de filtro de categoría (Karness)
        $kardexId = $request->get('kardex_id');
        $fecha_actual = Carbon::now();
        
        // Subconsulta para sumar el stock actual por insumo (desde 'almacen')
        // Se filtra por mes y año actual para obtener el stock relevante.
        $stockSummary = Almacen::query()
            ->select('idInsumo', DB::raw('SUM(cant_stock) as total_stock'))
            ->whereYear('fecha_guardado', $fecha_actual->year)
            ->whereMonth('fecha_guardado', $fecha_actual->month)
            ->groupBy('idInsumo');
            
        // 2. Consulta principal: Cálculo de Duración y Filtro
        $data = DB::table('inventario')
            ->select(
                // Corregido: El nombre de la columna es 'Nombre' según el método index.
                'insumos.Nombre as name',
                // Fórmula: Stock Total / Consumo Diario. Usamos COALESCE para manejar insumos sin stock (NULL se convierte en 0).
                DB::raw('FLOOR(COALESCE(stock_summary.total_stock, 0) / inventario.cant_atencion) as value')
            )
            // Une 'inventario' con 'insumos' para obtener nombre y el filtro idKardex
            ->join('insumos', 'inventario.idInsumo', '=', 'insumos.idInsumo')
            // Cambiado a LEFT JOIN para incluir insumos con 0 stock en el mes actual.
            ->leftJoinSub($stockSummary, 'stock_summary', function ($join) {
                $join->on('inventario.idInsumo', '=', 'stock_summary.idInsumo');
            })
            // Condiciones para asegurar que el cálculo sea válido (solo consumo diario > 0)
            ->where('inventario.tipo_cantidad', 'd') 
            ->where('inventario.cant_atencion', '>', 0)
            
            // 3. Aplica el filtro de Prioridad (Alto, Medio, Bajo)
            ->when($kardexId, function ($query) use ($kardexId) {
                return $query->where('insumos.idKarness', $kardexId);
            })
            ->orderBy('value', 'asc') // Muestra los insumos más críticos (menos días) primero
            ->get();

        return response()->json($data);
    }

    /**
     * Datos de los insumos más usados (por consumo diario), opcionalmente filtrados por categoría (Karness).
     * Devuelve como máximo los top 8 para el gráfico de dona.
     * Parmetros: ?karness_id=ID (opcional)
     */
    public function insumosDashboard(Request $request)
    {
        $karnessId = $request->query('karness_id');
        $zona = $request->query('zona');

        $data = DB::table('almacen')
            ->join('insumos', 'almacen.idInsumo', '=', 'insumos.idInsumo')
            ->when($karnessId, function ($q) use ($karnessId) {
                return $q->where('insumos.idKarness', $karnessId);
            })
            ->when($zona, function ($q) use ($zona) {
                return $q->where('almacen.zona', $zona);
            })
            ->groupBy('insumos.Nombre')
            ->select(
                'insumos.Nombre as nombre',
                DB::raw('SUM(almacen.cant_stock) as stock')
            )
            ->havingRaw('SUM(almacen.cant_stock) > 0')
            ->orderByDesc('stock')
            ->get();

        return response()->json($data);
    }

    /**
     * Resumen KPI: totales y cobertura estimada.
     */
    public function kpiDashboard()
    {
        $fechaActual = Carbon::now();
        $zona = request()->query('zona');
        $karnessId = request()->query('karness_id');

        // Total insumos: contar todos los insumos excepto los que tienen stock = 0
        $totalInsumos = DB::table('insumos')
            ->when($karnessId, fn($q) => $q->where('insumos.idKarness', $karnessId))
            ->whereNotExists(function ($query) use ($zona) {
                $query->select(DB::raw(1))
                    ->from('almacen')
                    ->whereColumn('almacen.idInsumo', 'insumos.idInsumo')
                    ->when($zona, fn($q) => $q->where('almacen.zona', $zona))
                    ->groupBy('almacen.idInsumo')
                    ->havingRaw('SUM(almacen.cant_stock) = 0');
            })
            ->count();

        // Total categorías: total de categorías definidas en karness (sin filtros)
        $totalCategorias = DB::table('karness')->count();

        // Stock total del mes actual (reporte operativo)
        $stockTotal = DB::table('almacen')
            ->when($zona, fn($q) => $q->where('zona', $zona))
            ->whereYear('fecha_guardado', $fechaActual->year)
            ->whereMonth('fecha_guardado', $fechaActual->month)
            ->sum('cant_stock');

        $consumoDiario = DB::table('inventario')
            ->where('tipo_cantidad', 'd')
            ->avg('cant_atencion');

        $consumoDiarioTotal = DB::table('inventario')
            ->where('tipo_cantidad', 'd')
            ->sum('cant_atencion');

        $coberturaDias = $consumoDiarioTotal > 0
            ? (int) floor($stockTotal / $consumoDiarioTotal)
            : 0;

        return response()->json([
            'totalInsumos' => $totalInsumos,
            'totalCategorias' => $totalCategorias,
            'stockTotal' => (int) $stockTotal,
            'consumoDiarioPromedio' => (float) round($consumoDiario ?? 0, 2),
            'coberturaDias' => $coberturaDias,
        ]);
    }

    /**
     * Alertas: insumos con cobertura < 3 días o stock = 0.
     */
    public function alertasDashboard()
    {
        $fechaActual = Carbon::now();

        $stockSummary = DB::table('almacen')
            ->select('idInsumo', DB::raw('SUM(cant_stock) as total_stock'))
            ->whereYear('fecha_guardado', $fechaActual->year)
            ->whereMonth('fecha_guardado', $fechaActual->month)
            ->groupBy('idInsumo');

        $alertas = DB::table('inventario')
            ->join('insumos', 'inventario.idInsumo', '=', 'insumos.idInsumo')
            ->leftJoinSub($stockSummary, 's', function ($join) {
                $join->on('inventario.idInsumo', '=', 's.idInsumo');
            })
            ->where('inventario.tipo_cantidad', 'd')
            ->select(
                'insumos.Nombre as nombre',
                DB::raw('COALESCE(s.total_stock, 0) as stock'),
                'inventario.cant_atencion as consumoDiario',
                DB::raw('CASE WHEN inventario.cant_atencion > 0 THEN FLOOR(COALESCE(s.total_stock,0)/inventario.cant_atencion) ELSE 0 END as coberturaDias')
            )
            ->where(function ($q) {
                $q->whereRaw('(inventario.cant_atencion > 0 AND COALESCE(s.total_stock,0)/inventario.cant_atencion < 3)')
                  ->orWhereRaw('COALESCE(s.total_stock,0) = 0');
            })
            ->orderBy('coberturaDias', 'asc')
            ->limit(8)
            ->get();

        return response()->json($alertas);
    }

    /**
     * Vencimientos próximos: próximos 10 lotes a vencer.
     */
    public function vencimientosDashboard()
    {
        $hoy = Carbon::today()->toDateString();

        $vencimientos = DB::table('almacen')
            ->join('insumos', 'almacen.idInsumo', '=', 'insumos.idInsumo')
            ->whereNotNull('almacen.fechaVencimiento')
            ->where('almacen.fechaVencimiento', '>=', $hoy)
            ->orderBy('almacen.fechaVencimiento', 'asc')
            ->limit(10)
            ->select(
                'insumos.Nombre as nombre',
                'almacen.lote',
                'almacen.cant_stock as stock',
                'almacen.fechaVencimiento'
            )
            ->get();

        return response()->json($vencimientos);
    }
    

    public function create() { /* ... */ }
    public function store(Request $request) { /* ... */ }
    public function show(string $id) { /* ... */ }
    public function destroy(string $id) { /* ... */ }
}
