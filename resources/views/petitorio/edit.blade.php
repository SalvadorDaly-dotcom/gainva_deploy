<x-app-layout>
    <div x-data="petitorioEditar(config)" x-init="init()" class="space-y-8 py-6">

        <!-- Notificaciones de Éxito/Error (Estilo Clínico) -->
        @if (session('success'))
            <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 3000)" x-show="show"
                class="flex justify-between items-center bg-emerald-600 text-white p-4 rounded-xl shadow-lg transition duration-300 ease-in-out transform hover:scale-[1.01] mb-6 max-w-7xl mx-auto">
                <p class="font-medium flex items-center gap-2">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    {{ session('success') }}
                </p>
                <button @click="show = false" class="text-white hover:text-emerald-200 focus:outline-none">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
        @endif

        @if (session('error'))
            <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 3000)" x-show="show"
                class="flex justify-between items-center bg-red-600 text-white p-4 rounded-xl shadow-lg transition duration-300 ease-in-out transform hover:scale-[1.01] mb-6 max-w-7xl mx-auto">
                <p class="font-medium flex items-center gap-2">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    {{ session('error') }}
                </p>
                <button @click="show = false" class="text-white hover:text-red-200 focus:outline-none">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
        @endif

        <x-slot name="header">
            <div class="flex justify-between items-center py-6 border-b border-gray-100 max-w-7xl mx-auto sm:px-6 lg:px-8">
                <h1 class="text-4xl font-extrabold text-gray-900 flex items-center gap-3">
                    <svg class="w-8 h-8 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                    Gestión de Petitorio: <span class="text-cyan-600">Edición</span>
                </h1>
            </div>
        </x-slot>

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            <!-- Alerta No Intrusiva de Stock -->
            <div x-show="showStockAlert" x-cloak
                class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-xl relative transition duration-300"
                x-transition:enter.duration.500ms x-transition:leave.duration.400ms>
                <span class="font-medium">⚠️ ¡Advertencia de Stock!</span> La cantidad no puede superar el stock. Se ha ajustado.
                <button @click="showStockAlert = false" class="absolute top-0 bottom-0 right-0 px-4 py-3">
                    <svg class="fill-current h-6 w-6 text-red-500" role="button" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><title>Cerrar</title><path d="M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.898l-2.651 2.951a1.2 1.2 0 1 1-1.697-1.697l2.951-2.651-2.951-2.651a1.2 1.2 0 1 1 1.697-1.697l2.651 2.951 2.651-2.951a1.2 1.2 0 1 1 1.697 1.697l-2.951 2.651 2.951 2.651a1.2 1.2 0 0 1 0 1.697z"/></svg>
                </button>
            </div>
            
            <!-- 1. DETALLES DEL PETITORIO Y ESTADO -->
            <div class="bg-white p-8 shadow-xl rounded-2xl border border-gray-100">
                <h2 class="text-2xl font-bold text-cyan-700 mb-6 flex items-center gap-2 border-b pb-2">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path></svg>
                    Detalles del Documento
                </h2>

                <!-- Etiquetas de Estado -->
                <div class="mb-6 flex gap-4 items-center">
                    <span class="text-sm font-semibold text-gray-700">Estado Actual del Proceso:</span>
                    <span class="px-4 py-1.5 rounded-full font-bold uppercase text-xs"
                        :class="{'bg-yellow-100 text-yellow-800': form.status_proceso === 'borrador',
                                 'bg-cyan-100 text-cyan-800': form.status_proceso === 'rectificado',
                                 'bg-emerald-100 text-emerald-800': form.status_proceso === 'confirmado',
                                 'bg-red-100 text-red-800': form.status_proceso === 'cancelado'}"
                        x-text="form.status_proceso">
                    </span>
                    <span class="text-sm font-semibold text-gray-700 ml-4">Confirmación:</span>
                    <span class="px-4 py-1.5 rounded-full font-medium text-xs"
                        :class="{'bg-gray-100 text-gray-600': form.status_confirmacion === 'pendiente',
                                 'bg-green-100 text-green-700': form.status_confirmacion === 'confirmado'}"
                        x-text="form.status_confirmacion">
                    </span>
                </div>

                <!-- Campos principales -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block font-semibold mb-2 text-gray-700">Fecha Servicio</label>
                        <input type="date" 
                            class="w-full p-3 border border-gray-300 rounded-lg focus:border-cyan-500 focus:ring-cyan-500 transition shadow-sm" 
                            x-model="form.fecha_servicio" 
                            :disabled="form.status_proceso !== 'borrador'"> {{-- Solo editable en borrador --}}
                    </div>
                    <div>
                        <label class="block font-semibold mb-2 text-gray-700">Status Proceso</label>
                        <input type="text" 
                            class="w-full p-3 border border-gray-300 rounded-lg bg-gray-100 text-gray-900 font-bold cursor-not-allowed shadow-sm" 
                            x-model="form.status_proceso" 
                            readonly>
                    </div>
                    <div>
                        <label class="block font-semibold mb-2 text-gray-700">Status Confirmación</label>
                        <input type="text" 
                            class="w-full p-3 border border-gray-300 rounded-lg bg-gray-100 text-gray-600 font-medium cursor-not-allowed shadow-sm" 
                            x-model="form.status_confirmacion" 
                            readonly>
                    </div>
                </div>
            </div>

            <!-- 2. TABLA DE INSUMOS -->
            <div class="bg-white p-8 shadow-xl rounded-2xl border border-gray-100">
                <h2 class="text-2xl font-bold text-cyan-700 mb-6 flex items-center gap-2 border-b pb-2">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0a2 2 0 012-2h6a2 2 0 012 2"></path></svg>
                    Detalle de Insumos Solicitados
                </h2>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm divide-y divide-gray-200">
                        <thead class="bg-cyan-700 text-white uppercase text-xs tracking-wider">
                            <tr>
                                <th class="p-3 text-left rounded-tl-xl">#</th>
                                <th class="p-3 text-left">Producto</th>
                                <th class="p-3 text-center">Stock Disp.</th>
                                <th class="p-3 text-center">Cantidad Solicitada</th>
                                <th class="p-3 text-center">Control Lote</th>
                                <th class="p-3 text-center rounded-tr-xl">Lotes Asignados</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <template x-for="(item, index) in form.insumos" :key="index">
                                <tr class="hover:bg-cyan-50 transition duration-150"
                                    :class="{ 'bg-red-50': item.stock === 0 }">
                                    <td class="p-3 text-gray-500" x-text="index + 1"></td>
                                    <td class="p-3 font-semibold text-gray-800" x-text="item.nombre || item.Nombre || 'Producto ' + item.idProducto"></td>
                                    <td class="p-3 text-center font-bold"
                                        :class="item.stock === 0 ? 'text-red-600' : 'text-emerald-600'"
                                        x-text="item.stock || '0'"></td>
                                    <td class="p-3 text-center">
                                        <input type="number" 
                                            class="w-24 text-center text-gray-900 p-2 border border-gray-300 rounded-lg focus:border-cyan-500 focus:ring-cyan-500 shadow-sm transition" 
                                            x-model.number="item.cantidad_salida"
                                            :max="item.stock"
                                            :min="0"
                                            :disabled="form.status_proceso === 'confirmado' || form.status_proceso === 'cancelado' || item.stock === 0"
                                            @input="validateStock(item)" {{-- Llama a la nueva función de validación --}}
                                        />
                                    </td>
                                    <td class="p-3 text-center font-medium" 
                                        :class="item.control_lote === 'Y' ? 'text-cyan-700' : 'text-gray-500'"
                                        x-text="item.control_lote === 'Y' ? 'Sí' : 'No'">
                                    </td>
                                    <td class="p-3 text-center">
                                        {{-- Botón de Lotes (Solo si aplica) --}}
                                        <div class="flex justify-center" 
                                            x-show="item.control_lote === 'Y' && Number(item.cantidad_salida) > 0">
                                            <button type="button"
                                                class="w-8 h-8 flex items-center justify-center rounded-full transition duration-150 shadow-md bg-white text-cyan-600 hover:text-white hover:bg-cyan-600"
                                                @click="abrirModalLote(item)"
                                                title="Gestionar Lotes">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10M20 7v10m-8-9v10m-8 0h16a2 2 0 002-2V9a2 2 0 00-2-2H4a2 2 0 00-2 2v6a2 2 0 002 2z"></path></svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- 3. OBSERVACIÓN Y ACCIONES -->
            <div class="bg-white p-8 shadow-xl rounded-2xl border border-gray-100">
                
                <!-- Observación -->
                <div class="mb-8">
                    <label class="block font-semibold mb-2 text-gray-700">Observación General</label>
                    <textarea class="w-full p-3 border border-gray-300 rounded-lg focus:border-cyan-500 focus:ring-cyan-500 transition shadow-sm" 
                        rows="4" x-model="form.observacion" 
                        :disabled="form.status_proceso === 'confirmado' || form.status_proceso === 'cancelado'"
                        placeholder="Notas adicionales sobre la rectificación o el proceso..."></textarea>
                </div>

                <!-- Botones de Transición de Estado -->
                <div class="flex justify-between gap-4 border-t pt-6">
                    
                    <a href="{{ route('petitorio.index') }}"
                        class="px-6 py-3 bg-gray-200 hover:bg-gray-300 text-gray-800 font-extrabold rounded-lg shadow-md transition duration-200 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                        Volver al Listado
                    </a>

                    <div class="flex gap-4">
                        @can('petitorio.borrador')
                        <div x-show="form.status_proceso === 'borrador'" class="flex gap-4">
                            <button type="button" @click="guardar('cancelado')"
                                class="px-6 py-3 bg-red-600 hover:bg-red-700 text-white font-extrabold rounded-lg shadow-md transition duration-200 flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path></svg>
                                Cancelar Petitorio
                            </button>
                            <button type="button" @click="guardar('rectificado')"
                                class="px-6 py-3 bg-cyan-600 hover:bg-cyan-700 text-white font-extrabold rounded-lg shadow-md transition duration-200 flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                                Enviar a Rectificación
                            </button>
                        </div>
                        @endcan

                        @can('petitorio.rectificador')
                        <div x-show="form.status_proceso === 'rectificado'" class="flex gap-4">
                            <button type="button" @click="guardar('cancelado')"
                                class="px-6 py-3 bg-red-600 hover:bg-red-700 text-white font-extrabold rounded-lg shadow-md transition duration-200 flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path></svg>
                                Cancelar Petitorio
                            </button>
                            <button type="button" @click="guardar('confirmado')"
                                class="px-6 py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold rounded-lg shadow-md transition duration-200 flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                Confirmar y Finalizar
                            </button>
                        </div>
                        @endcan
                        
                        <div x-show="['confirmado', 'cancelado'].includes(form.status_proceso)">
                            <span class="px-6 py-3 text-gray-700 font-semibold border border-gray-300 rounded-lg bg-gray-50">
                                Documento {{ form.status_proceso }} - No se permiten más cambios.
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Lotes -->
            <div x-show="modalAbierto"
                style="background-color: rgba(0, 0, 0, 0.7)"
                class="fixed inset-0 flex items-center justify-center z-50 p-4 transition duration-300">
                <div @click.away="cerrarModalCalcelar" class="bg-white p-8 rounded-xl shadow-2xl w-full max-w-lg transform transition-all">
                    <h2 class="text-2xl font-bold text-cyan-700 mb-6 flex items-center gap-2 border-b pb-2">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m4 4v10m8-4v10"></path></svg>
                        Gestión de Lotes - <span x-text="loteActual.nombre || 'Producto'"></span>
                    </h2>

                    <template x-if="form.status_proceso === 'rectificado'">
                        <div class="space-y-4 max-h-64 overflow-y-auto pr-2">
                            <div class="grid grid-cols-4 gap-2 text-xs font-bold text-gray-600 uppercase border-b pb-2">
                                <div>LOTE</div>
                                <div class="col-span-2">Disponible</div>
                                <div class="text-center">A Asignar</div>
                            </div>
                            <template x-for="(lote, index) in lotesSeleccionados" :key="index">
                                <div class="grid grid-cols-4 gap-2 items-center">
                                    <div class="font-semibold text-gray-800" x-text="lote.lote"></div>
                                    <div class="col-span-2 text-sm text-emerald-600 font-medium">
                                        Stock: <span x-text="lote.cantidad_disponible"></span>
                                    </div>
                                    <div class="text-center">
                                        <input type="number" 
                                            class="w-full border p-2 rounded-lg text-gray-900 text-center shadow-sm focus:border-cyan-500 focus:ring-cyan-500"
                                            min="0"
                                            :max="Number(lote.cantidad_disponible)"
                                            x-model.number="lote.cantidad"
                                            @input="validateLoteQty(lote)"
                                        >
                                    </div>
                                </div>
                            </template>
                            <p class="text-sm font-semibold text-cyan-700 border-t pt-2">Total Asignado: <span x-text="totalLotesAsignados"></span> / Total Solicitado: <span x-text="loteActual.cantidad_salida"></span></p>
                        </div>
                    </template>

                    <template x-if="form.status_proceso !== 'rectificado'">
                        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                            <p class="font-semibold text-gray-800 mb-2">Lotes Asignados:</p>
                            <div x-show="loteActual.lotes_asignados && loteActual.lotes_asignados.length > 0" class="max-h-40 overflow-y-auto space-y-1">
                                <ul class="list-disc pl-5">
                                    <template x-for="(lote, index) in loteActual.lotes_asignados" :key="index">
                                        <li class="text-sm text-gray-600">
                                            <strong>Lote:</strong> <span x-text="lote.lote"></span>,
                                            <strong>Cantidad:</strong> <span x-text="lote.cantidad"></span>
                                        </li>
                                    </template>
                                </ul>
                            </div>
                            <p x-show="!loteActual.lotes_asignados || loteActual.lotes_asignados.length === 0" class="text-sm text-gray-500 italic">No hay lotes asignados a este producto en este petitorio.</p>
                            <p class="mt-4 text-sm font-medium text-red-600">
                                La edición de lotes solo es posible en el estado **RECTIFICADO**.
                            </p>
                        </div>
                    </template>
                    
                    <div class="mt-6 flex justify-end gap-3">
                        <button class="px-6 py-2 bg-gray-200 rounded-lg hover:bg-red-100 text-gray-700 font-medium transition" @click="cerrarModalCalcelar">Cerrar</button>
                        <button x-show="form.status_proceso === 'rectificado'" 
                                class="px-6 py-2 bg-cyan-600 rounded-lg hover:bg-cyan-700 text-white font-medium transition" 
                                @click="cerrarModalGuardar">
                            Guardar Lotes
                        </button>
                    </div>
                </div>
            </div>

        </div>
    </div>


    <!-- Config Alpine -->
    <script>
        // La variable $petitorio y $lotesConCantidadesPorInsumo deben ser proporcionadas por el controlador.

        // Añadimos una función para reemplazar el alert() en el componente Alpine.
        function showNonIntrusiveAlert(message) {
             const alertElement = document.getElementById('stock-alert');
             if (alertElement) {
                alertElement.innerHTML = `⚠️ ${message} <button onclick="document.getElementById('stock-alert').style.display='none'" class="absolute top-0 bottom-0 right-0 px-4 py-3"><svg class="fill-current h-6 w-6 text-red-500" role="button" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><title>Cerrar</title><path d="M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.898l-2.651 2.951a1.2 1.2 0 1 1-1.697-1.697l2.951-2.651-2.951-2.651a1.2 1.2 0 1 1 1.697-1.697l2.651 2.951 2.651-2.951a1.2 1.2 0 1 1 1.697 1.697l-2.951 2.651 2.951 2.651a1.2 1.2 0 0 1 0 1.697z"/></svg></button>`;
                alertElement.style.display = 'block';
                setTimeout(() => alertElement.style.display = 'none', 5000);
             }
        }

        function petitorioEditar(config) {
            return {
                // Estado del formulario y datos iniciales
                form: {
                    ...config.petitorio,
                    insumos: config.petitorio.insumos || []
                },
                lotesDisponibles: config.loteConCantidades || {},
                modalAbierto: false,
                loteActual: null,
                lotesSeleccionados: [],
                
                get totalLotesAsignados() {
                    return this.lotesSeleccionados.reduce((sum, lote) => sum + (Number(lote.cantidad) || 0), 0);
                },

                init() {
                    console.log('Petitorio cargado:', this.form);
                    // Inicializar cualquier lógica de Alpine aquí.
                },
                
                validateStock(item) {
                    const requested = Number(item.cantidad_salida);
                    const available = Number(item.stock);

                    if (requested > available) {
                        item.cantidad_salida = available;
                        showNonIntrusiveAlert('La cantidad solicitada no puede ser mayor al stock disponible. Se ha ajustado.');
                    } else if (requested < 0) {
                        item.cantidad_salida = 0;
                    }
                },
                
                // Función para abrir el modal de lotes
                abrirModalLote(item) {
                    this.loteActual = item;
                    // Prepara los lotes para edición si el estado es 'rectificado'
                    if (this.form.status_proceso === 'rectificado') {
                        // Carga los lotes disponibles para este producto
                        const lotesBase = this.lotesDisponibles[item.idProducto] || [];
                        
                        // Fusiona con los lotes ya asignados al petitorio para pre-llenar cantidades
                        this.lotesSeleccionados = lotesBase.map(loteBase => {
                            const asignado = item.lotes_asignados ? item.lotes_asignados.find(l => l.lote === loteBase.lote) : null;
                            return {
                                lote: loteBase.lote,
                                cantidad_disponible: loteBase.cantidad_disponible,
                                cantidad: asignado ? Number(asignado.cantidad) : 0 // Cantidad ya pedida
                            };
                        });
                    } else {
                        // Si no está en rectificado, solo muestra los lotes asignados
                        this.lotesSeleccionados = [];
                    }
                    this.modalAbierto = true;
                },

                validateLoteQty(lote) {
                    const requested = Number(lote.cantidad);
                    const available = Number(lote.cantidad_disponible);

                    if (requested > available) {
                        lote.cantidad = available;
                        showNonIntrusiveAlert(`La cantidad para el Lote ${lote.lote} no puede superar el stock disponible.`);
                    } else if (requested < 0) {
                        lote.cantidad = 0;
                    }
                },

                cerrarModalCalcelar() {
                    // Cierra el modal sin guardar los cambios del modal
                    this.modalAbierto = false;
                },
                
                cerrarModalGuardar() {
                    // Lógica para guardar las cantidades de lotes seleccionados en item.lotes_asignados
                    const item = this.form.insumos.find(i => i.idProducto === this.loteActual.idProducto);
                    if (item) {
                        // Filtra solo los lotes con cantidad > 0
                        item.lotes_asignados = this.lotesSeleccionados
                            .filter(l => Number(l.cantidad) > 0)
                            .map(l => ({ lote: l.lote, cantidad: Number(l.cantidad) }));
                        
                        // Opcionalmente, puedes validar que el totalLotesAsignados no supere item.cantidad_salida aquí.
                        
                        this.modalAbierto = false;
                    }
                },

                guardar(nuevoStatus) {
                    // Lógica para guardar los cambios y actualizar el estado
                    const dataToSave = {
                        ...this.form,
                        status_proceso: nuevoStatus
                    };
                    
                    // Aquí iría la llamada AJAX a config.apiEndpoints.updatePetitorio
                    console.log(`Guardando y actualizando a estado: ${nuevoStatus}`, dataToSave);
                    // alert(`Simulación: Petitorio actualizado a estado: ${nuevoStatus}`);
                    showNonIntrusiveAlert(`Simulación: Petitorio actualizado a estado: ${nuevoStatus}`);
                    // window.location.reload(); // Recargar tras éxito
                }
            }
        }
    </script>
</x-app-layout>
