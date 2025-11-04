<x-app-layout>
    
    @if (session('success'))
        <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 3000)" x-show="show"
            class="flex justify-between items-center bg-emerald-600 text-white p-4 rounded-xl shadow-lg mx-auto max-w-7xl mb-6">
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
            class="flex justify-between items-center bg-red-600 text-white p-4 rounded-xl shadow-lg mx-auto max-w-7xl mb-6">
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
        <div class="flex justify-between items-center py-6 border-b border-gray-100">
            <h1 class="text-4xl font-extrabold text-gray-900 flex items-center gap-3">
                <svg class="w-8 h-8 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                Gestión de Inventario
            </h1>
        </div>
    </x-slot>

    <div class="pb-12 max-w-7xl mx-auto sm:px-6 lg:px-8"> 
        
        <!-- Tarjetas de Métricas Clave (Estilo Clínico) -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
            
            <div class="bg-white p-6 rounded-2xl shadow-xl border border-gray-200">
                <p class="text-gray-600 text-sm font-semibold flex items-center gap-2">
                    <svg class="w-5 h-5 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7s.84-2 4-2 7.16 2 8 2 8-2 8-2M4 7l-2-2m16 0l2 2m-16 0l2 2m0 0l-2 2m2 2l-2 2"></path></svg>
                    Stock Total en Inventario
                </p>
                <p class="text-4xl font-extrabold text-gray-900 mt-2">0</p> 
            </div>
            
            <div class="bg-white p-6 rounded-2xl shadow-xl border border-gray-200">
                <p class="text-gray-600 text-sm font-semibold flex items-center gap-2">
                    <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                    Consumo Total Estimado
                </p>
                <p class="text-4xl font-extrabold text-gray-900 mt-2">1424</p> 
            </div>
            
            <div class="bg-white p-6 rounded-2xl shadow-xl border border-gray-200">
                <p class="text-emerald-700 text-sm font-semibold flex items-center gap-2">
                    <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Días de Cobertura Promedio
                </p>
                <p class="text-4xl font-extrabold text-emerald-700 mt-2">0 Días</p> 
            </div>
        </div>

        
        <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center gap-2 border-b pb-2">
            <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path></svg>
            Detalle del Stock
        </h2>

        
        <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-cyan-600 text-white"> 
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider">NOMBRE INSUMO</th>
                            <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider">USO DIARIO/SEMANAL</th>
                            <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider">STOCK ACTUAL</th>
                            <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider">UNIDAD</th>
                            <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider">DÍAS RESTANTES</th>
                            <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider">FECHA ESTIMADA</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        @foreach ($data as $item)
                            <tr class="transition-colors duration-150 ease-in-out odd:bg-white even:bg-gray-50 hover:bg-cyan-50"
                                x-data="{
                                    cant_atencion: parseFloat('{{ $item['cant_atencion'] }}'),
                                    stock: parseFloat('{{ $item['stock'] }}'),
                                    get diasEstimados() {
                                        if (this.cant_atencion <= 0 || isNaN(this.cant_atencion) || this.stock <= 0) return '0 días';
                                        let dias = Math.round(this.stock / this.cant_atencion);
                                        return dias + ' días';
                                    },
                                    get fechaEstimada() {
                                        let diasNum = parseInt(this.diasEstimados.split(' ')[0]);
                                        if (diasNum <= 0) return '{{ \Carbon\Carbon::now()->addDays(0)->format('d/m/Y') }}'; 
                                        let fecha = new Date();
                                        fecha.setDate(fecha.getDate() + diasNum);
                                        return fecha.toLocaleDateString('es-ES', { day: '2-digit', month: '2-digit', year: 'numeric' });
                                    },
                                    get isLowStock() {
                                        return parseInt(this.diasEstimados.split(' ')[0]) <= 0;
                                    }
                                }"
                                :class="{ 'bg-red-50/70 hover:bg-red-100 border-l-4 border-red-500': isLowStock }"
                            >
                                
                                <td class="px-6 py-3 whitespace-nowrap text-sm font-medium text-gray-900">{{ $item['Nombre'] }}</td>

                                
                                <td class="px-6 py-3 whitespace-nowrap text-sm text-gray-600">{{ $item['cant_atencion'] }}</td>

                                
                                <td class="px-6 py-3 whitespace-nowrap text-base"
                                    :class="{ 'text-red-600 font-extrabold': isLowStock, 'text-gray-900 font-semibold': !isLowStock }">
                                    {{ $item['stock'] }}
                                </td>

                                
                                <td class="px-6 py-3 whitespace-nowrap text-sm text-gray-500">{{ $item['tipo_cantidad'] }}</td>

                                
                                <td class="px-6 py-3 whitespace-nowrap text-base font-extrabold"
                                    :class="{ 'text-red-700 bg-red-200/50 rounded-lg shadow-sm': isLowStock, 'text-cyan-700': !isLowStock }"
                                    x-text="diasEstimados">
                                </td>

                                
                                <td class="px-6 py-3 whitespace-nowrap text-sm text-gray-500"
                                    x-text="fechaEstimada">
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        console.log(@json($data));
    </script>
</x-app-layout>
