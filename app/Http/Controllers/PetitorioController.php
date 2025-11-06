<?php

namespace App\Http\Controllers;

use App\Models\Petitorio;
use Illuminate\Http\Request;
use App\Models\Insumos;

use Carbon\Carbon;
use App\Models\Inventario;
use App\Models\Almacen;
use App\Services\MovimientoService;
use Illuminate\Support\Facades\DB;

class PetitorioController extends Controller
{


    protected $movimientoService;

    public function __construct(MovimientoService $movimientoService)
    {
        $this->movimientoService = $movimientoService;
    }



    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        $listPetitorio = Petitorio::all();


        return view('petitorio.index', compact('listPetitorio'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

        //$listInsumos = Insumos::all();


        $fecha_actual = Carbon::now();
        $year_actual = $fecha_actual->year;
        $month_actual = $fecha_actual->month;

        // 1. Agrupar y sumar cant_stock por idInsumo
        $stockPorInsumo = Almacen::select('idInsumo', DB::raw('SUM(cant_stock) as total_stock'))
            ->whereYear('fecha_guardado', $year_actual)
            ->whereMonth('fecha_guardado', $month_actual)
            ->where('zona','PRINCIPAL')
            ->groupBy('idInsumo')
            ->pluck('total_stock', 'idInsumo');

        // 2. Obtener todos los insumos del inventario (con nombre si hay relación)
        $listInsumos = Inventario::with('insumos')->get()->map(function ($item) use ($stockPorInsumo) {
            return [
                'idInsumo'       => $item->idInsumo,
                'Nombre'         => $item->insumos->Nombre ?? 'Sin nombre',
                'cant_atencion'  =>  $item->cant_atencion,
                'stock'  => $stockPorInsumo[$item->idInsumo] ?? 0,
                'tipo_cantidad'  => $item->tipo_cantidad,
                'control_cebado' => $item->insumos->control_cebado ?? 'No definido',
            ];
        });



        return view('petitorio.create', compact('listInsumos'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
            try {
            // Validar los datos del request
            $request->validate([
                'fecha_servicio' => 'required|date',
                'insumos_cant' => 'required|string',
                'status_proceso' => 'required|string|max:10',
                'status_confirmacion' => 'required|string|max:1',
                'observacion' => 'nullable|string|max:255',
            ]);

            $fecha_actual = Carbon::now();

            $petitorio = Petitorio::create([
                'fecha_servicio' => $request->fecha_servicio,
                'fecha_creado' => $fecha_actual,
                'insumos_cant' => $request->insumos_cant,
                'status_proceso' => $request->status_proceso,
                'status_confirmacion' => $request->status_confirmacion,
                'observacion' => $request->observacion,
            ]);

            // Return a JSON response for success
            return response()->json([
                'message' => 'Petitorio guardado exitosamente.',
                'petitorio' => $petitorio, // Optionally return the created model
                'status' => 200
            ], 200);

        } catch (\Illuminate\Validation\ValidationException $e) {
            // Laravel's default handling for validation errors is usually sufficient,
            // but if you want to customize the response, you can catch it explicitly.
            // By default, it returns a 422 Unprocessable Entity with JSON errors.
            return response()->json([
                'message' => 'Errores de validación.',
                'errors' => $e->errors(),
                'status' => 422
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al crear el petitorio: ' . $e->getMessage(),
                'status' => 500
            ], 500);
        }


    }

    /**
     * Display the specified resource.
     */
    public function show(Petitorio $petitorio)
    { // Carga la relación si la tienes definida
        // La lógica para obtener los lotes está encapsulada en el método privado
        $lotesConCantidadesPorInsumo = $this->getLotesParaPetitorio();

        return view('petitorio.show', compact('petitorio','lotesConCantidadesPorInsumo'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Petitorio $petitorio)
    {

        $insumosControladosIds = Insumos::where('control_cebado', 'Y')->pluck('idInsumo')->toArray();

        if (empty($insumosControladosIds)) {
            Log::info("No insumos found with 'control_cebado' = 'Y'.");
            $lotesConCantidadesPorInsumo = [];
        } else {
            // OPCIÓN A: Stock actual (sin filtrar por fecha)
            $lotesConCantidades = Almacen::whereIn('idInsumo', $insumosControladosIds)
                ->get(['idInsumo', 'lote', 'cant_stock']);

            $lotesConCantidadesPorInsumo = [];
            foreach ($lotesConCantidades as $item) {
                $lotesConCantidadesPorInsumo[$item->idInsumo][] = [
                    'lote' => $item->lote,
                    'cantidad' => $item->cant_stock,
                ];
            }
        }

        return view('petitorio.edit', compact('petitorio', 'lotesConCantidadesPorInsumo'));
    }

    /**
     * Update the specified resource in storage.
     */
   public function update(Request $request, Petitorio $petitorio)
    {
        $validated = $request->validate([
            'fecha_servicio' => 'required|date',
            'status_proceso' => 'required|string|in:borrador,rectificado,confirmado,cancelado',
            'status_confirmacion' => 'nullable|string|max:10',
            'observacion' => 'nullable|string|max:1000',
            'insumos_cant' => 'required|string',
        ]);

        try {
            DB::beginTransaction();

            // Prevenir que se procese un petitorio ya confirmado para evitar duplicar salidas de stock.
            if ($petitorio->status_proceso === 'confirmado' && $validated['status_proceso'] === 'confirmado') {
                return response()->json(['message' => 'Este petitorio ya fue confirmado y su stock ya fue procesado. No se puede volver a confirmar.'], 409); // 409 Conflict
            }

            // Si el estado es 'confirmado', procesar los movimientos de stock.
            if ($validated['status_proceso'] === 'confirmado') {
                    $insumos_cant_decoded = json_decode($validated['insumos_cant'], true);
                    if (!is_array($insumos_cant_decoded)) {
                        return response()->json(['message' => 'El campo insumos_cant no es un JSON válido.'], 422);
                    }

                    $fecha_actual = Carbon::now();
                    $observacion = $fecha_actual->format('Y-m-d') . ' (I-II-III)';
                    $almacenNombre = 'principal';

                    // Agrupar movimientos por insumo para llamar al servicio una vez por insumo
                    $movimientosPorInsumo = [];

                    foreach ($insumos_cant_decoded as $item) {
                        $insumoId = $item['idProducto'] ?? null;
                        if (!$insumoId || empty($item['cantidad_salida']) || $item['cantidad_salida'] <= 0) {
                            continue;
                        }

                        if (($item['control_lote'] ?? 'N') === 'Y') {
                            $movimiento_lote = $item['lotes_asignados'] ?? null;
                            if (!is_array($movimiento_lote)) {
                                return response()->json(['message' => 'El campo lotes_asignados debe ser un arreglo para los insumos con control de lote.'], 422);
                            }

                            foreach ($movimiento_lote as $loteAsignado) {
                                if (empty($loteAsignado['lote']) || empty($loteAsignado['cantidad'])) {
                                    return response()->json(['message' => 'El campo lote y cantidad son obligatorios.'], 422);
                                }

                                $movimientosPorInsumo[$insumoId][] = [
                                    'cant_movida' => $loteAsignado['cantidad'],
                                    'tipo_movimiento' => 'salida',
                                    'fecha' => $fecha_actual->format('Y-m-d'),
                                    'observacion' => $observacion,
                                    'lote' => $loteAsignado['lote'],
                                ];
                            }
                        } else {
                            $movimientosPorInsumo[$insumoId][] = [
                                'cant_movida' => $item['cantidad_salida'],
                                'tipo_movimiento' => 'salida',
                                'fecha' => $fecha_actual->format('Y-m-d'),
                                'observacion' => $observacion,
                                'lote' => null,
                            ];
                        }
                    }
                    // Ahora, iterar sobre los movimientos agrupados y llamar al servicio
                    foreach ($movimientosPorInsumo as $insumoId => $movimientos) {
                        $this->movimientoService->registrarNuevosMovimientos($movimientos, $insumoId, $almacenNombre);
                    }
                // Marcar el status_confirmacion como 'Y' para el estado confirmado
                $validated['status_confirmacion'] = 'Y';
            }

            // Actualizar el petitorio con los datos validados (y potencialmente modificados)
            $petitorio->update($validated);

            DB::commit();

            return response()->json(['message' => 'Petitorio actualizado y movimientos procesados correctamente.']);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Error al actualizar el petitorio: ' . $e->getMessage()], 500);
        }
    }
    public function destroy(Petitorio $petitorio)
    {
        try {
            // Gracias al Route Model Binding, $petitorio ya es el modelo correcto.
            // No es necesario volver a buscarlo.

            if ($petitorio->status_proceso == 'confirmado') {
                return response()->json(['message' => 'Acción denegada: No se puede eliminar un petitorio que ya ha sido confirmado y procesado.'], 422);
            }

            $petitorio->delete();

            $listPetitorio = Petitorio::all();
            return view('petitorio.index', compact('listPetitorio'));

        } catch (\Exception $e) {
            return response()->json(['message' => 'Error interno al intentar eliminar el petitorio: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Extrae la lógica duplicada para obtener los lotes de insumos controlados.
     * @return array
     */
    private function getLotesParaPetitorio(): array
    {
        $almacenNombre = 'principal';
        $insumosControladosIds = Insumos::where('control_cebado', 'Y')->pluck('idInsumo')->toArray();

        if (empty($insumosControladosIds)) {
            return [];
        }

        $periodoActual = Carbon::now()->startOfMonth();

        $lotesConCantidades = Almacen::whereIn('idInsumo', $insumosControladosIds)
            ->where('zona', $almacenNombre)
            ->where('fecha_guardado', $periodoActual)
            ->where('cant_stock', '>', 0) // Solo traer lotes con stock
            ->get(['idInsumo', 'lote', 'cant_stock']);

        $lotesPorInsumo = [];
        foreach ($lotesConCantidades as $item) {
            $lotesPorInsumo[$item->idInsumo][] = [
                'lote' => $item->lote,
                'cantidad' => $item->cant_stock,
            ];
        }

        return $lotesPorInsumo;
    }
}
