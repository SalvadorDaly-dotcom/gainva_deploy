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
                    <svg class="w-8 h-8 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                    Gestión de Petitorio: <span class="text-cyan-600">Visualización</span>
                </h1>
            </div>
        </x-slot>

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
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

                <!-- Campos principales (Deshabilitados) -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block font-semibold mb-2 text-gray-700">Fecha Servicio</label>
                        <input type="date" 
                            class="w-full p-3 border border-gray-300 rounded-lg bg-gray-100 cursor-not-allowed shadow-sm" 
                            x-model="form.fecha_servicio" 
                            readonly>
                    </div>
                    <div>
                        <label class="block font-semibold mb-2 text-gray-700">Status Proceso</label>
                        <input type="text" 
                            class="w-full p-3 border border-gray-300 rounded-lg bg-gray-100 cursor-not-allowed shadow-sm" 
                            x-model="form.status_proceso" 
                            readonly>
                    </div>
                    <div>
                        <label class="block font-semibold mb-2 text-gray-700">Status Confirmación</label>
                        <input type="text" 
                            class="w-full p-3 border border-gray-300 rounded-lg bg-gray-100 cursor-not-allowed shadow-sm" 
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
                                    <td class="p-3 text-center font-bold text-gray-900" 
                                        x-text="item.cantidad_salida">
                                        {{-- Mostrar Cantidad Solicitada como texto simple, ya que es readonly --}}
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
                                                title="Ver Lotes Asignados">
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

            <!-- 3. OBSERVACIÓN Y SALIDA -->
            <div class="bg-white p-8 shadow-xl rounded-2xl border border-gray-100">
                
                <!-- Observación -->
                <div class="mb-8">
                    <label class="block font-semibold mb-2 text-gray-700">Observación General</label>
                    <textarea class="w-full p-3 border border-gray-300 rounded-lg bg-gray-100 cursor-not-allowed shadow-sm" 
                        rows="4" x-model="form.observacion" 
                        disabled
                        placeholder="Notas adicionales sobre el petitorio..."></textarea>
                </div>

                <!-- Botón de Salida -->
                <div class="flex justify-end gap-4 border-t pt-6">
                    <a href="{{ route('petitorio.index') }}"
                        class="px-6 py-3 bg-red-600 hover:bg-red-700 text-white font-extrabold rounded-lg shadow-md transition duration-200 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                        Salir al Listado
                    </a>
                </div>
            </div>

            <!-- Modal Lotes -->
            <div x-show="modalAbierto"
                style="background-color: rgba(0, 0, 0, 0.7)"
                class="fixed inset-0 flex items-center justify-center z-50 p-4 transition duration-300">
                <div @click.away="cerrarModalCalcelar" class="bg-white p-8 rounded-xl shadow-2xl w-full max-w-lg transform transition-all">
                    <h2 class="text-2xl font-bold text-cyan-700 mb-6 flex items-center gap-2 border-b pb-2">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m4 4v10m8-4v10"></path></svg>
                        Lotes Asignados - <span x-text="loteActual.nombre || 'Producto'"></span>
                    </h2>

                    <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                        <p class="font-semibold text-gray-800 mb-2">Detalle de Lotes:</p>
                        <div x-show="loteActual.lotes_asignados && loteActual.lotes_asignados.length > 0" class="max-h-40 overflow-y-auto space-y-2">
                            <ul class="list-disc pl-5">
                                <template x-for="(lote, index) in loteActual.lotes_asignados" :key="index">
                                    <li class="text-sm text-gray-700">
                                        <strong class="text-cyan-700">Lote:</strong> <span x-text="lote.lote"></span>,
                                        <strong class="ml-2 text-emerald-600">Cantidad:</strong> <span x-text="lote.cantidad"></span>
                                    </li>
                                </template>
                            </ul>
                            <p class="mt-3 text-sm font-medium text-cyan-700 border-t pt-2">Total Asignado: <span x-text="totalLotesAsignados"></span> / Total Solicitado: <span x-text="loteActual.cantidad_salida"></span></p>
                        </div>
                        <p x-show="!loteActual.lotes_asignados || loteActual.lotes_asignados.length === 0" class="text-sm text-gray-500 italic">No hay lotes asignados a este producto en este petitorio.</p>
                    </div>
                    
                    <div class="mt-6 flex justify-end">
                        <button class="px-6 py-2 bg-cyan-600 rounded-lg hover:bg-cyan-700 text-white font-medium transition" @click="cerrarModalCalcelar">Cerrar</button>
                    </div>
                </div>
            </div>
            
        </div>
    </div>


    <!-- Config Alpine & Lógica JS -->
    <script>
        // La variable $petitorio y $lotesConCantidadesPorInsumo deben ser proporcionadas por el controlador.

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
                
                get totalLotesAsignados() {
                    // Calcula la suma de lotes asignados en el modal (solo para visualización)
                    return this.loteActual?.lotes_asignados?.reduce((sum, lote) => sum + (Number(lote.cantidad) || 0), 0) || 0;
                },

                init() {
                    // Inicializar cualquier lógica de Alpine aquí.
                },

                // Función para abrir el modal de lotes (Solo para mostrar, ya no para editar)
                abrirModalLote(item) {
                    this.loteActual = item;
                    this.modalAbierto = true;
                },

                // Cerrar el modal (se usa el mismo nombre de función de la vista de edición para consistencia)
                cerrarModalCalcelar() {
                    this.modalAbierto = false;
                },
                
                // Estos métodos de edición ya no son necesarios en la vista Mostrar, pero se mantienen como stubs.
                validateStock() {},
                guardar() {} 
            }
        }
    </script>
</x-app-layout>
