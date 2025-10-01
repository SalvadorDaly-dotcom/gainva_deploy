<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;


use App\Models\Almacen;
use App\Models\Insumos;
use App\Models\Karness;

use App\Models\MovimientoAlmacen;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;


use App\Services\MovimientoService; // <--- Importa tu servicio
use App\Http\Requests\GetMovimientosRequest; // <--- Ejemplo de Form Request (ver punto 2)
use App\Http\Requests\StoreMovimientoRequest;

class MovimientoController extends Controller
{

    protected $movimientoService;

    public function __construct(MovimientoService $movimientoService)
    {
        $this->movimientoService = $movimientoService;
    }


    public function getMovimientos(Request $request, $insumoId)
    {
       $validator = Validator::make($request->all(), [
            'year' => 'required|integer|min:2000|max:' . (now()->year + 5),
            'month' => 'required|integer|min:1|max:12',
            'almacen' => 'required|string|max:100',
        ]);

        if ($validator->fails()) {
            Log::warning('[getMovimientos] Validación fallida:', $validator->errors()->toArray());
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $year = $request->input('year');
        $month = $request->input('month');
        $almacenNombre = $request->input('almacen');

        $periodoSolicitado = Carbon::create($year, $month, 1)->startOfMonth();
        Log::info("[getMovimientos] Solicitud para InsumoID: {$insumoId}, Almacen: {$almacenNombre}, Periodo Solicitado: {$periodoSolicitado->toDateString()}");

        // Stock actual por lote (sin arrastre ni duplicación por fecha_guardado)
        $stockPorLoteActual = Almacen::where('idInsumo', $insumoId)
            ->where('zona', $almacenNombre)
            ->get();

        // Movimientos reales del mes solicitado
        $movimientos = MovimientoAlmacen::where('fk_insumos', $insumoId)
                                ->where('almacen', $almacenNombre)
                                ->whereYear('fecha', $year)
                                ->whereMonth('fecha', $month)
                                ->orderBy('fecha', 'asc')
                                ->orderBy('idMovimiento', 'asc')
                                ->get();
        Log::info("[getMovimientos] Movimientos del mes encontrados:", $movimientos->toArray());

        return response()->json([
            'movimientos' => $movimientos,
            'stockPorLote' => $stockPorLoteActual
        ]);

    }




    public function getNavegacion(Request $request, $insumoId)
    {
        $almacen = $request->input('almacen'); // Recibe el almacén si es necesario para filtrar

        // Asumiremos que los insumos se ordenan por Nombre para la navegación
        // TODO: Adaptar si los insumos dependen del almacén o si hay otro criterio
        $orden = 'Nombre'; // Criterio de ordenación

        $insumoActual = Insumos::find($insumoId);
        if (!$insumoActual) {
             return response()->json(['message' => 'Insumo actual no encontrado'], 404);
        }

        // Insumo Anterior
        $insumoAnterior = Insumos::where($orden, '<', $insumoActual->$orden)
                                // ->where('almacen', $almacen) // Descomentar si aplica
                                ->orderBy($orden, 'desc')
                                ->first(['idInsumo', 'Nombre']); // Solo los campos necesarios

        // Insumo Siguiente
        $insumoSiguiente = Insumos::where($orden, '>', $insumoActual->$orden)
                                 // ->where('almacen', $almacen) // Descomentar si aplica
                                 ->orderBy($orden, 'asc')
                                 ->first(['idInsumo', 'Nombre']); // Solo los campos necesarios


        return response()->json([
            'actual' => $insumoActual, // Devolvemos también el actual por si acaso
            'anterior' => $insumoAnterior,
            'siguiente' => $insumoSiguiente,
        ]);
    }

    public function showMovimiento($movimientoId)
    {
        $movimiento = Movimiento::find($movimientoId);

        if (!$movimiento) {
            return response()->json(['message' => 'Movimiento no encontrado'], 404);
        }

        // Podrías querer cargar relaciones aquí si es necesario, ej:
        // $movimiento->load('insumo', 'usuario');

        return response()->json($movimiento);
    }

    public function storeMovimiento(Request $request)
    {
        Log::info('Entrado al metodo storeMovimiento 1.');
        // Validación básica del payload general (podría ir en un FormRequest)
        $validadorGeneral = Validator::make($request->all(), [
            'idInsumo' => 'required|integer|exists:insumos', // Asegúrate que 'idInsumo' sea tu PK
            'almacen' => 'required|string|max:100',
            'movimientos' => 'required|array|min:1',
            // Validar que cada item en 'movimientos' tenga 'tipo_movimiento'
            'movimientos.*.tipo_movimiento' => 'required|in:entrada,salida'
        ]);
        

        if ($validadorGeneral->fails()) {
            Log::info('Fallo la validacion general', ['errors' => $validadorGeneral->errors()]);
            return response()->json([
                'message' => 'Datos generales de la solicitud inválidos.',
                'errors' => $validadorGeneral->errors()
            ], 422);
        }


        Log::info('Se entrar al try de la validacion general');

        $insumoId = $request->input('idInsumo');
        $almacenNombre = $request->input('almacen');
        $movimientosData = $request->input('movimientos');

        try {

            Log::info('Antes de entrar al registarNuevosMovimietnos ');
            $idsMovimientosCreados = $this->movimientoService->registrarNuevosMovimientos(
                $movimientosData,
                $insumoId,
                $almacenNombre
            );


            return response()->json([
                'message' => count($idsMovimientosCreados) . ' movimiento(s) guardado(s) con éxito.',
                'data' => ['ids_creados' => $idsMovimientosCreados]
            ], 201);

        } catch (CustomValidationException $e) { // Captura tu excepción personalizada
            Log::warning("[MovimientoController@store] Errores de validación del servicio: " . $e->getMessage(), $e->getErrors());
            return response()->json([
                'message' => $e->getMessage(),
                'errors' => $e->getErrors()
            ], 422); // Unprocessable Entity
        } catch (\Exception $e) {
            Log::error("[MovimientoController@store] Excepción general: " . $e->getMessage());
            return response()->json([
                'message' => 'Error interno al procesar la solicitud.',
                'error_detail' => $e->getMessage() // No envíes e->getTraceAsString() a producción
            ], 500);
        }
    }

    public function updateMovimiento(Request $request, $movimientoId)
    {
        $datosParaActualizar = $request->all();

        $validadorPayload = Validator::make($datosParaActualizar, [
            'fecha' => 'sometimes|required|date_format:Y-m-d',
            'cant_movida' => 'sometimes|required|integer|min:1',
        ]);
        if ($validadorPayload->fails()){
            return response()->json(['message' => 'Payload inválido.', 'errors' => $validadorPayload->errors()], 422);
        }


        try {
            $movimientoActualizado = $this->movimientoService->actualizarUnMovimiento(
                (int)$movimientoId,
                $datosParaActualizar
            );
            return response()->json([
                'message' => 'Movimiento actualizado con éxito.',
                'data' => $movimientoActualizado
            ], 200);

        } catch (CustomValidationException $e) {
            Log::warning("[MovimientoController@update] Error de validación del servicio para Mov ID {$movimientoId}: " . $e->getMessage(), $e->getErrors());
            return response()->json(['message' => $e->getMessage(), 'errors' => $e->getErrors()], 422);
        } catch (\Exception $e) {
            Log::error("[MovimientoController@update] Excepción general para Mov ID {$movimientoId}: " . $e->getMessage());
            return response()->json([
                'message' => 'Error interno al actualizar el movimiento.',
                'error_detail' => $e->getMessage()
            ], 500);
        }
    }




    public function listKarness($insumoId, $almacen){

        $insumoActual = Insumos::find($this->insumoId);
        if (!$insumoActual) {
            Log::warning("Insumo con ID {$this->insumoId} no encontrado en cargarInsumos.");
            $this->insumos = collect();
            $this->karness = null;
            $this->indiceActual = 0;
            return;
        }
        $this->karness = $insumoActual->idKarness;

        $query = Insumos::where('idKarness', $this->karness);

        if ($this->almacen === 'Principal') {
            $query->where('almacenPrincipal', 'Y');
        } elseif ($this->almacen === 'Secundario') {
            $query->where('almacenSegundo', 'Y');
        }

        $this->insumos = $query->orderBy('idInsumo')->get()->values();

        $indice = $this->insumos->search(fn($i) => $i->idInsumo == $this->insumoId);
        $this->indiceActual = ($indice !== false) ? $indice : 0;
    }



    public function destroy(string $movimientoId)
    {
        Log::info("[MovimientoController@destroy] Solicitud para eliminar Movimiento ID: {$movimientoId}");
        try {
            $this->movimientoService->eliminarUnMovimiento((int)$movimientoId); // Llama al servicio

            return response()->json(['message' => 'Movimiento eliminado con éxito.'], 200);

        } catch (CustomValidationException $e) {
            Log::warning("[MovimientoController@destroy] Error de validación del servicio para Mov ID {$movimientoId}: " . $e->getMessage(), $e->getErrors());
            return response()->json(['message' => $e->getMessage(), 'errors' => $e->getErrors()], 422); // Unprocessable Entity
        } catch (ModelNotFoundException $e) {
            Log::warning("[MovimientoController@destroy] Movimiento ID {$movimientoId} no encontrado por el servicio.");
            return response()->json(['message' => 'Movimiento no encontrado para eliminar.'], 404); // Not Found
        } catch (\Exception $e) {
            Log::error("[MovimientoController@destroy] Excepción general para Mov ID {$movimientoId}: " . $e->getMessage());
            return response()->json([
                'message' => 'Error interno al eliminar el movimiento.',
                'error_detail' => $e->getMessage() // En desarrollo, podrías enviar más detalles
            ], 500); // Internal Server Error
        }
    
    }
}
