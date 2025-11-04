<x-app-layout>

    <div x-data="ControlCebado(window.Config)"
         x-init="init()"
         class="container mx-auto px-6 py-10 space-y-10 text-gray-800" {{-- Aumentado el espaciado vertical --}}
    >

        <!-- Notificaciones de Éxito/Error (Mejoradas con botón de cerrar) -->
        @if (session('success'))
            <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 3000)" x-show="show"
                class="flex justify-between items-center bg-green-600 text-white p-4 rounded-xl shadow-lg transition duration-300 ease-in-out transform hover:scale-[1.01]">
                <p class="font-medium flex items-center gap-2">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    {{ session('success') }}
                </p>
                <button @click="show = false" class="text-white hover:text-green-200 focus:outline-none">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
        @endif

        @if (session('error'))
            <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 3000)" x-show="show"
                class="flex justify-between items-center bg-red-600 text-white p-4 rounded-xl shadow-lg transition duration-300 ease-in-out transform hover:scale-[1.01]">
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
            <div class="flex justify-between items-center py-6 border-b border-gray-100"> {{-- Más padding y borde sutil --}}
                <h1 class="text-4xl font-extrabold text-gray-900">Control de Cebado</h1>
            </div>
        </x-slot>

        <!-- Selectores de Fecha (Agrupados en una Tarjeta) -->
        <div class="bg-white p-8 rounded-2xl shadow-xl border border-gray-100 transition duration-300 hover:shadow-2xl"> {{-- Shadow más grande --}}
            <h2 class="text-2xl font-semibold text-indigo-700 mb-6 border-b pb-3 flex items-center gap-2">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h.01M3 21h18a2 2 0 002-2V7a2 2 0 00-2-2H3a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                Filtros de Período
            </h2>
            <div class="flex flex-wrap gap-10 items-end">
                <div>
                    <label for="karness-year" class="block text-sm font-medium text-gray-700 mb-2">Seleccione Año</label>
                    <select id="karness-year"
                            x-model="selectedYear"
                            @change="recallTotales()"
                            class="bg-indigo-50 border border-indigo-400 text-gray-900 font-bold px-6 py-3 rounded-xl shadow-md focus:outline-none focus:ring-4 focus:ring-indigo-300 focus:border-indigo-600 transition duration-300 w-36 cursor-pointer" {{-- Estilo más audaz --}}
                            :disabled="isLoadingTable">
                        @for ($year = 2020; $year <= now()->year; $year++)
                            <option value="{{ $year }}">{{ $year }}</option>
                        @endfor
                    </select>
                </div>
                <div>
                    <label for="karness-month" class="block text-sm font-medium text-gray-700 mb-2">Seleccione Mes</label>
                    <select id="karness-month"
                            x-model="selectedMonth"
                            @change="recallTotales()"
                            class="bg-indigo-50 border border-indigo-400 text-gray-900 font-bold px-6 py-3 rounded-xl shadow-md focus:outline-none focus:ring-4 focus:ring-indigo-300 focus:border-indigo-600 transition duration-300 w-48 cursor-pointer" {{-- Estilo más audaz --}}
                            :disabled="isLoadingTable">
                        @php
                            $meses = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
                        @endphp
                        @foreach ($meses as $index => $nombreMes)
                            <option value="{{ $index + 1 }}">{{ $nombreMes }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>


        <!-- Botones de Insumos (Como Pestañas/Chips) -->
        <div class="mt-10">
            <h2 class="text-2xl font-semibold text-gray-900 mb-4 flex items-center gap-2">
                <svg class="w-6 h-6 text-indigo-700" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                Selección de Insumo
            </h2>
            <div class="flex flex-wrap gap-4 p-6 bg-gray-50 rounded-2xl shadow-inner border border-gray-200">
                @foreach($InsumosConcontrolCebado as $insumoCC)
                    <button
                        @click="pagTablecc({ idInsumo: {{ $insumoCC->idInsumo }} })"
                        class="px-6 py-3 text-base font-bold rounded-full shadow-lg transition duration-200 transform hover:scale-105 hover:shadow-xl focus:outline-none focus:ring-4 focus:ring-offset-2 focus:ring-indigo-500" {{-- Estilo de botón más destacado --}}
                        :class="{'bg-indigo-700 text-white shadow-indigo-500/50': selectedInsumoId === {{ $insumoCC->idInsumo }}, 'bg-white text-gray-800 border border-gray-300 hover:bg-indigo-50 hover:text-indigo-800': selectedInsumoId !== {{ $insumoCC->idInsumo }}}"
                    >
                        {{ $insumoCC->Nombre }}
                    </button>
                @endforeach
            </div>
        </div>

        <!-- Regla Administrativa (Destacada con Icono y Borde) -->
        <div class="flex items-start gap-4 bg-yellow-100 border-l-4 border-yellow-500 text-yellow-900 p-5 rounded-lg shadow-md text-base font-medium transition duration-300 hover:bg-yellow-200">
            <svg class="w-6 h-6 text-yellow-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            <p><strong>Regla de Control:</strong> El total de filtros aplicados debe ser **exactamente igual** al total de Set de líneas registradas para el mes seleccionado.</p>
        </div>

        <!-- Totales por Insumo (Formato de Tarjeta) -->
        <div class="bg-white p-8 rounded-2xl shadow-xl border border-gray-100 transition duration-300 hover:shadow-2xl">
            <h2 class="text-2xl font-semibold text-indigo-700 mb-6 border-b pb-3 flex items-center gap-2">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                Totales Mensuales (Revisión de Regla)
            </h2>

            <div x-show="isLoadingTable" class="flex items-center gap-2 text-indigo-600 animate-pulse py-6 text-lg font-medium">
                <svg class="w-6 h-6 animate-spin" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10"
                            stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor"
                        d="M4 12a8 8 0 018-8v4l5-5-5-5v4a10 10 0 00-10 10h4z"></path>
                </svg>
                Cargando datos de totales y verificando regla...
            </div>

            <div x-show="!isLoadingTable">
                <template x-for="(item, index) in totalInsumos" :key="index">
                    <!-- Fila del Total -->
                    <div class="flex justify-between items-center py-3 border-b border-gray-100 last:border-b-0 text-gray-800 transition duration-150 ease-in-out"
                         :class="{ 'bg-red-50 text-red-700 font-extrabold px-4 -mx-4 rounded-lg shadow-inner ring-2 ring-red-400': item.isMismatched }"> 
                         {{-- Resaltado EXTENSO y audaz si no coincide --}}
                        <span x-text="item.InsumoNombre" class="text-base font-medium"></span>
                        <span x-text="item.CantTotal" class="text-xl font-extrabold"></span>
                    </div>
                </template>
                <div x-show="totalInsumos.length === 0 && !isLoadingTable" class="py-6 text-center text-gray-500 text-lg">
                    No hay totales disponibles para la selección de período.
                </div>
            </div>
        </div>

    </div>

    <script>
        // Inicialización de la configuración
        window.Config = {
            csrfToken: '{{ csrf_token() }}',
            apiEndpoints: {
                apiTable: '{{ route('control_cebado.table') }}',
                getTotales: '{{ route('control_cebado.ruleFiltrosSet') }}'
            },
        };

        // NOTA: Se asume que la función ControlCebado en tu JS (no incluido aquí) 
        // manejará la lógica de selección (selectedInsumoId) y calculará si 
        // el total de filtros coincide con el total de sets de líneas 
        // (propiedad 'isMismatched' simulada en la plantilla de totales).
    </script>
</x-app-layout>
