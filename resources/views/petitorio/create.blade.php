<x-app-layout>
<div x-data="petitorioCrear(config)" x-init="init()">
    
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
                <svg class="w-8 h-8 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Crear Nuevo Petitorio
            </h1>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8" x-data="petitorioForm()" x-init="init()">
            
            <!-- Pasar insumos a Alpine -->
            <script>
                // La variable $listInsumos debe ser proporcionada por el controlador de Blade.
                // Usamos un fallback vacío para evitar errores de JS si Blade no la define.
                window.petitorioInsumos = @json($listInsumos ?? []); 
            </script>

            <!-- 1. DETALLES DEL PETITORIO -->
            <div class="bg-white p-8 shadow-xl rounded-2xl border border-gray-100">
                <h2 class="text-2xl font-bold text-cyan-700 mb-6 flex items-center gap-2 border-b pb-2">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                    Datos Principales
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block font-semibold mb-2 text-gray-700">Fecha de Servicio</label>
                        <input type="date" 
                            class="w-full p-3 border border-gray-300 rounded-lg focus:border-cyan-500 focus:ring-cyan-500 transition duration-150 shadow-sm" 
                            x-model="fecha_servicio"
                        >
                    </div>
                    <div>
                        <label class="block font-semibold mb-2 text-gray-700">Status Proceso</label>
                        <input type="text" 
                            class="w-full p-3 border border-gray-300 rounded-lg bg-cyan-50 text-cyan-700 font-bold cursor-not-allowed shadow-sm"
                            x-model="status_proceso" 
                            readonly
                        >
                    </div>
                    <div>
                        <label class="block font-semibold mb-2 text-gray-700">Status Confirmación</label>
                        <input type="text" 
                            class="w-full p-3 border border-gray-300 rounded-lg bg-gray-100 text-gray-600 font-medium cursor-not-allowed shadow-sm"
                            x-model="status_confirmacion" 
                            readonly
                        >
                    </div>
                </div>
            </div>

            <!-- 2. TABLA DE INSUMOS -->
            <div class="bg-white p-8 shadow-xl rounded-2xl border border-gray-100">
                <h2 class="text-2xl font-bold text-cyan-700 mb-6 flex items-center gap-2 border-b pb-2">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 2h2m-4 0h-2m-4 0H9m-3 6h6"></path></svg>
                    Selección de Insumos
                </h2>
                
                <!-- Alerta No Intrusiva (Reemplazando alert()) -->
                <div x-show="showStockAlert" x-cloak
                    class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-xl relative mb-4 transition duration-300"
                    x-transition:enter.duration.500ms x-transition:leave.duration.400ms>
                    <span class="font-medium">⚠️ ¡Advertencia de Stock!</span> La cantidad solicitada no puede superar el stock disponible. Se ha ajustado al máximo.
                    <button @click="showStockAlert = false" class="absolute top-0 bottom-0 right-0 px-4 py-3">
                        <svg class="fill-current h-6 w-6 text-red-500" role="button" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><title>Cerrar</title><path d="M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.898l-2.651 2.951a1.2 1.2 0 1 1-1.697-1.697l2.951-2.651-2.951-2.651a1.2 1.2 0 1 1 1.697-1.697l2.651 2.951 2.651-2.951a1.2 1.2 0 1 1 1.697 1.697l-2.951 2.651 2.951 2.651a1.2 1.2 0 0 1 0 1.697z"/></svg>
                    </button>
                </div>


                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm divide-y divide-gray-200">
                        <thead class="bg-cyan-700 text-white uppercase text-xs tracking-wider">
                            <tr>
                                <th class="p-3 text-left rounded-tl-xl">#</th>
                                <th class="p-3 text-left">Nombre Insumo</th>
                                <th class="p-3 text-center">Unidad</th>
                                <th class="p-3 text-center">Stock Disp.</th>
                                <th class="p-3 text-center">Cantidad Solicitada</th>
                                <th class="p-3 text-center rounded-tr-xl">Control Lote</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <template x-for="(item, index) in insumos" :key="index">
                                <tr class="hover:bg-cyan-50 transition duration-150"
                                    :class="{ 'bg-red-50': item.stock === 0 }">
                                    <td class="p-3 text-gray-500" x-text="index + 1"></td>
                                    <td class="p-3 font-semibold text-gray-800" x-text="item.Nombre"></td>
                                    <td class="p-3 text-center text-gray-600" x-text="item.unidad_medida ?? 'N/A'"></td>
                                    <td class="p-3 text-center font-bold"
                                        :class="item.stock === 0 ? 'text-red-600' : 'text-emerald-600'"
                                        x-text="item.stock"></td>
                                    <td class="p-3 text-center">
                                        <input 
                                            type="number" 
                                            class="w-24 text-center text-gray-900 p-2 border border-gray-300 rounded-lg focus:border-cyan-500 focus:ring-cyan-500 shadow-sm transition" 
                                            x-model.number="item.cantidad"
                                            :max="item.stock"
                                            :min="0"
                                            :disabled="item.stock === 0"
                                            @input="validateStock(item)" {{-- Llama a la nueva función de validación --}}
                                        />
                                    </td>
                                    <td class="p-3 text-center font-medium" x-text="item.control_cebado"></td>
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
                    <label class="block font-semibold mb-2 text-gray-700">Observación</label>
                    <textarea class="w-full p-3 border border-gray-300 rounded-lg focus:border-cyan-500 focus:ring-cyan-500 transition shadow-sm" 
                        rows="4" x-model="observacion" placeholder="Detalles o notas adicionales sobre el petitorio..."></textarea>
                </div>

                <!-- Botones de Acción -->
                <div class="flex justify-end gap-4 border-t pt-6">
                    
                    <button type="button" @click="limpiar"
                        class="px-6 py-3 bg-gray-200 hover:bg-cyan-100 text-gray-800 font-extrabold rounded-lg shadow-md transition duration-200 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                        Limpiar
                    </button>
                    
                    <a href="{{ route('petitorio.index') }}"
                        class="px-6 py-3 bg-red-600 hover:bg-red-700 text-white font-extrabold rounded-lg shadow-md transition duration-200 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        Cancelar
                    </a>
                    
                    <button type="button" @click="guardar"
                        class="px-6 py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold rounded-lg shadow-md transition duration-200 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        Guardar Petitorio
                    </button>
                </div>
            </div>
            
        </div>
    </div>


    
    <script>
    // Componente Alpine.js para la lógica de la forma
    function petitorioForm() {
        return {
            fecha_servicio: new Date().toISOString().slice(0, 10),
            status_proceso: 'Borrador',
            status_confirmacion: 'Pendiente',
            insumos: [],
            observacion: '',
            showStockAlert: false, // Nuevo estado para la alerta
            
            init() {
                // Inicializa insumos con datos
                // Usa window.petitorioInsumos, que Blade intenta definir.
                this.insumos = window.petitorioInsumos.map(item => ({
                    ...item,
                    cantidad: 0,
                }));
            },
            
            // Reemplazo de alert() por una variable de estado (showStockAlert)
            validateStock(item) {
                const requested = Number(item.cantidad);
                const available = Number(item.stock);

                if (requested > available) {
                    item.cantidad = available;
                    this.showStockAlert = true; // Mostrar alerta no intrusiva
                    setTimeout(() => this.showStockAlert = false, 5000); // Ocultar después de 5s
                } else if (requested < 0) {
                    item.cantidad = 0;
                }
            },

            limpiar() {
                this.fecha_servicio = new Date().toISOString().slice(0, 10);
                this.observacion = '';
                this.insumos.forEach(item => item.cantidad = 0);
            },
            
            guardar() {
                // Lógica de guardado...
                console.log('Datos a guardar:', {
                    fecha_servicio: this.fecha_servicio,
                    insumos: this.insumos.filter(item => item.cantidad > 0),
                    observacion: this.observacion
                });
                // NO USAMOS alert() - se reemplaza por una notificación modal o mensaje flash
                // En un entorno de producción, esto debería redirigir o mostrar un mensaje de éxito.
                // alert('Simulación de guardado exitosa.');
                console.log('Simulación de guardado exitosa.');
                // Aquí iría la llamada a petitorioCrear(config).storePetitorio(data);
            }
        }
    }
    
    // Configuración de la aplicación principal
    window.config = {
        csrfToken: '{{ csrf_token() }}',
        apiEndpoints: {
            createPetitorio: '{{ route('petitorio.store') }}',
        }
    };
    </script>

</div>
</x-app-layout>
