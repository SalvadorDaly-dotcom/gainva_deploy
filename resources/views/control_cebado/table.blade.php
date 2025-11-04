<x-app-layout>
    
    {{-- La variable $datosControlCebado debe ser proporcionada por el controlador. --}}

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
                Control Cebado: Detalle de Lotes
            </h1>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div
        x-data="{
            // La variable $datosControlCebado debe existir en el scope de Blade
            datos: @js($datosControlCebado), 
            isLoadingTable: false,
            totales: { cant1: 0, cant2: 0, cant3: 0, cant4: 0 },
            get totalGeneral() {
                return this.totales.cant1 + this.totales.cant2 + this.totales.cant3 + this.totales.cant4;
            },
            calcularTotales() {
                this.totales = { cant1: 0, cant2: 0, cant3: 0, cant4: 0 };
                this.datos.forEach(item => {
                    this.totales.cant1 += Number(item.cant1) || 0;
                    this.totales.cant2 += Number(item.cant2) || 0;
                    this.totales.cant3 += Number(item.cant3) || 0;
                    this.totales.cant4 += Number(item.cant4) || 0;
                });
            },
            async init() {
                this.isLoadingTable = true;
                await new Promise(resolve => setTimeout(resolve, 500)); 
                this.calcularTotales();
                this.isLoadingTable = false;
            }
        }"
        x-init="init()"
        class="bg-white shadow-xl rounded-2xl p-0 relative overflow-hidden mt-6"
    >

        <!-- Spinner de Carga (Color Cian) -->
        <div x-show="isLoadingTable" class="absolute inset-0 bg-white bg-opacity-80 flex items-center justify-center z-10 rounded-2xl transition duration-300">
            <div class="flex flex-col items-center gap-3 text-cyan-600">
                <svg class="animate-spin h-10 w-10" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                        stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor"
                        d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                </svg>
                <span class="text-lg font-semibold">Cargando datos...</span>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table x-show="!isLoadingTable" class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-cyan-700 text-white"> {{-- Acento Cian Fuerte --}}
                    <tr>
                        <th class="px-6 py-3 text-left font-bold uppercase tracking-wider">Fecha Actual</th>
                        <th class="px-6 py-3 text-left font-bold uppercase tracking-wider">Fecha Siguiente</th>
                        <th class="px-6 py-3 text-left font-bold uppercase tracking-wider">Lote 1</th>
                        <th class="px-6 py-3 text-center font-bold uppercase tracking-wider">Cant 1</th>
                        <th class="px-6 py-3 text-left font-bold uppercase tracking-wider">Lote 2</th>
                        <th class="px-6 py-3 text-center font-bold uppercase tracking-wider">Cant 2</th>
                        <th class="px-6 py-3 text-left font-bold uppercase tracking-wider">Lote 3</th>
                        <th class="px-6 py-3 text-center font-bold uppercase tracking-wider">Cant 3</th>
                        <th class="px-6 py-3 text-left font-bold uppercase tracking-wider">Lote 4</th>
                        <th class="px-6 py-3 text-center font-bold uppercase tracking-wider">Cant 4</th>
                        <th class="px-6 py-3 text-center font-bold uppercase tracking-wider">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <template x-for="(item, index) in datos" :key="item.idControl">
                        <tr class="transition-colors duration-150 odd:bg-white even:bg-gray-50 hover:bg-cyan-50">
                            <!-- Fechas (Fecha Actual más prominente) -->
                            <td class="px-6 py-3 text-gray-900 font-extrabold" x-text="item.actualFecha"></td>
                            <td class="px-6 py-3 text-gray-700 font-medium" x-text="item.siguienteFecha"></td>
                            
                            <!-- Lotes y Cantidades (Cantidades Centradas y en Cian) -->
                            <td class="px-6 py-3 text-gray-600" x-text="item.lote1 ?? 'N/A'"></td>
                            <td class="px-6 py-3 text-center font-semibold text-cyan-700" x-text="item.cant1 ?? '0'"></td>
                            <td class="px-6 py-3 text-gray-600" x-text="item.lote2 ?? 'N/A'"></td>
                            <td class="px-6 py-3 text-center font-semibold text-cyan-700" x-text="item.cant2 ?? '0'"></td>
                            <td class="px-6 py-3 text-gray-600" x-text="item.lote3 ?? 'N/A'"></td>
                            <td class="px-6 py-3 text-center font-semibold text-cyan-700" x-text="item.cant3 ?? '0'"></td>
                            <td class="px-6 py-3 text-gray-600" x-text="item.lote4 ?? 'N/A'"></td>
                            <td class="px-6 py-3 text-center font-semibold text-cyan-700" x-text="item.cant4 ?? '0'"></td>
                            
                            <!-- Acciones (Estilo CRUD Mejorado) -->
                            <td class="px-6 py-3 text-center">
                                <div class="flex justify-center items-center space-x-2">
                                    {{-- Botón Editar (Naranja) --}}
                                    <button class="w-8 h-8 flex items-center justify-center rounded-full transition duration-150 shadow-md bg-white text-orange-600 hover:text-white hover:bg-orange-600" title="Editar registro">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                    </button>
                                    {{-- Botón Eliminar (Rojo) --}}
                                    <button class="w-8 h-8 flex items-center justify-center rounded-full transition duration-150 shadow-md bg-white text-red-600 hover:text-white hover:bg-red-600" title="Eliminar registro">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </template>
                </tbody>

                <!-- Fila de Totales (Máximo Énfasis Cian/Alerta) -->
                <tfoot class="bg-cyan-50 border-t-4 border-cyan-600">
                    <tr>
                        <td colspan="3" class="px-6 py-3 text-right text-lg font-extrabold text-cyan-700">TOTALES POR LOTE:</td>
                        
                        <!-- Totales por Cantidad (Cian) -->
                        <td class="px-6 py-3 text-center text-lg font-extrabold text-cyan-700" x-text="totales.cant1"></td>
                        <td></td>
                        <td class="px-6 py-3 text-center text-lg font-extrabold text-cyan-700" x-text="totales.cant2"></td>
                        <td></td>
                        <td class="px-6 py-3 text-center text-lg font-extrabold text-cyan-700" x-text="totales.cant3"></td>
                        <td></td>
                        <td class="px-6 py-3 text-center text-lg font-extrabold text-cyan-700" x-text="totales.cant4"></td>
                        
                        <!-- Total General (Destacado en Alerta Roja) -->
                        <td class="px-6 py-3 font-black text-xl text-red-700 bg-red-100/70 rounded-r-lg text-center" colspan="1" x-text="totalGeneral"></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</x-app-layout>
