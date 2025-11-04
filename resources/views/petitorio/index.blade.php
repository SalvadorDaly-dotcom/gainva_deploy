<x-app-layout>
    <div x-data="PetitorioList()" x-init="init()" class="space-y-10 py-6">

        <!-- Notificaciones de Éxito/Error (Estilo Audaz y Limpio) -->
        @if (session('success'))
            <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 3000)" x-show="show"
                class="flex justify-between items-center bg-emerald-600 text-white p-4 rounded-xl shadow-lg mx-auto max-w-7xl">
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
                class="flex justify-between items-center bg-red-600 text-white p-4 rounded-xl shadow-lg mx-auto max-w-7xl">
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
                    <svg class="w-8 h-8 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                    Gestión de Petitorio
                </h1>
            </div>
        </x-slot>

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div x-data="{ search: '' }">
                <!-- Panel de Control: Búsqueda y Botón de Creación (Foco en el Azul Clínico) -->
                <div class="mb-6 flex flex-col sm:flex-row justify-between items-stretch sm:items-center p-6 bg-white rounded-2xl shadow-xl border border-gray-100 gap-4">
                    
                    <!-- Campo de Búsqueda Estilizado -->
                    <div class="relative flex-grow">
                        <input 
                            type="text" 
                            placeholder="Buscar por Código, Fecha o Estado..." 
                            class="border border-gray-300 p-3 pl-12 w-full rounded-xl focus:ring-cyan-500 focus:border-cyan-500 transition duration-150 text-gray-700"
                            x-model="search"
                        >
                        <svg class="w-5 h-5 text-gray-400 absolute left-4 top-1/2 transform -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>

                    <!-- Botón Crear Petitorio (Color Primario Clínico) -->
                    @can('petitorio.create')
                        <a href="{{ route('petitorio.create')}}"
                        class="inline-flex items-center justify-center px-6 py-3 bg-cyan-600 hover:bg-cyan-700 text-white text-base font-bold rounded-xl shadow-lg shadow-cyan-500/50 transition duration-200 ease-in-out transform hover:scale-[1.02] focus:ring-4 focus:ring-cyan-300 focus:ring-offset-2 w-full sm:w-auto"
                        >
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                            Crear Petitorio
                        </a>
                    @endcan
                </div>

                <!-- Tabla de Listado (Estilo Limpio y de Alto Contraste) -->
                <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-cyan-700 text-white"> {{-- Encabezado color clínico --}}
                            <tr>
                                <th class="px-6 py-3 text-left font-bold uppercase tracking-wider">CÓDIGO</th>
                                <th class="px-6 py-3 text-left font-bold uppercase tracking-wider">FECHA SERVICIO</th>
                                <th class="px-6 py-3 text-left font-bold uppercase tracking-wider">FECHA CREADO</th>
                                <th class="px-6 py-3 text-left font-bold uppercase tracking-wider">PROCESO</th>
                                <th class="px-6 py-3 text-left font-bold uppercase tracking-wider">CONFIRMACIÓN</th>
                                <th class="px-6 py-3 text-center font-bold uppercase tracking-wider">ACCIONES</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach ($listPetitorio as $item)
                                <tr class="transition-colors duration-150 ease-in-out odd:bg-white even:bg-gray-50 hover:bg-cyan-50"
                                    x-show="
                                        [({{ json_encode($item->idpetitorio + 1000) }}).toString(), 
                                        '{{ strtolower($item->fecha_servicio ?? '') }}',
                                        '{{ strtolower($item->fecha_creado ?? '') }}',
                                        '{{ strtolower($item->status_proceso ?? '') }}',
                                        '{{ strtolower($item->status_confirmacion ?? '') }}']
                                        .some(val => val.toString().toLowerCase().includes(search.toLowerCase()))
                                    ">
                                    
                                    <!-- Código (Resaltado como ID Primario) -->
                                    <td class="px-6 py-3 font-extrabold text-cyan-700">{{ $item->idpetitorio + 1000 }}</td>
                                    
                                    <!-- Fechas -->
                                    <td class="px-6 py-3 text-gray-700">{{ $item->fecha_servicio }}</td>
                                    <td class="px-6 py-3 text-gray-500">{{ $item->fecha_creado }}</td>
                                    
                                    <!-- Status Proceso (Lógica de color clínico) -->
                                    <td class="px-6 py-3">
                                        <span class="inline-flex items-center px-3 py-1 text-xs font-semibold rounded-full shadow-sm"
                                            :class="{
                                                'bg-yellow-100 text-yellow-800': '{{ $item->status_proceso }}' === 'borrador',          /* ATENCIÓN */
                                                'bg-cyan-100 text-cyan-800': '{{ $item->status_proceso }}' === 'confirmado',            /* EN PROCESO / CONFIRMADO */
                                                'bg-orange-100 text-orange-800': '{{ $item->status_proceso }}' === 'rectificado',        /* REQUIERE CORRECCIÓN */
                                                'bg-red-100 text-red-800': '{{ $item->status_proceso }}' === 'cancelado',               /* CANCELADO */
                                                'bg-emerald-100 text-emerald-800': '{{ $item->status_proceso }}' === 'finalizado'      /* COMPLETADO */
                                            }">
                                            {{ strtoupper($item->status_proceso) }}
                                        </span>
                                    </td>
                                    
                                    <!-- Status Confirmación (Lógica de color clínico) -->
                                    <td class="px-6 py-3">
                                        <span class="inline-flex items-center px-3 py-1 text-xs font-semibold rounded-full shadow-sm"
                                            :class="{
                                                'bg-gray-200 text-gray-700': '{{ $item->status_confirmacion }}' === 'pendiente',         /* NEUTRO */
                                                'bg-emerald-100 text-emerald-700': '{{ $item->status_confirmacion }}' === 'confirmado',   /* APROBADO */
                                                'bg-red-100 text-red-700': '{{ $item->status_confirmacion }}' === 'rechazado'           /* RECHAZADO */
                                            }">
                                            {{ strtoupper($item->status_confirmacion) }}
                                        </span>
                                    </td>
                                    
                                    <!-- Acciones (Botones estilizados y uniformes) -->
                                    <td class="px-6 py-3 text-center space-x-1 flex justify-center items-center"> {{-- Añadido flex justify-center items-center --}}

                                        @can('petitorio.show')
                                            <a href="{{ route('petitorio.show', $item->idpetitorio) }}" 
                                                class="w-8 h-8 flex items-center justify-center text-cyan-600 hover:text-white bg-white hover:bg-cyan-600 transition duration-150 rounded-lg shadow-md border border-cyan-200" title="Ver Detalle">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                            </a>
                                        @endcan    

                                        @can('petitorio.edit')
                                            @if ($item->status_proceso === 'borrador' || $item->status_proceso === 'rectificado' || ($item->status_proceso === 'confirmado' && (Gate::allows('petitorio.confirmacion') || Gate::allows('petitorio.rectificador'))))
                                                <a href="{{ route('petitorio.edit', $item->idpetitorio) }}" 
                                                    class="w-8 h-8 flex items-center justify-center text-orange-600 hover:text-white bg-white hover:bg-orange-600 transition duration-150 rounded-lg shadow-md border border-orange-200" title="Editar / Rectificar">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                                </a>
                                            @endif
                                        @endcan
                                        
                                        @can('petitorio.delete')
                                            @if($item->status_proceso === 'borrador'|| $item->status_proceso === 'cancelado' || Auth::user()->hasRole('Admin'))
                                                <form id="form-delete-{{ $item->idpetitorio }}" 
                                                    action="{{ route('petitorio.destroy', $item->idpetitorio) }}" 
                                                    method="POST" 
                                                    class="inline delete-form">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button 
                                                        type="button" 
                                                        class="w-8 h-8 flex items-center justify-center text-red-600 hover:text-white bg-white hover:bg-red-600 swal-delete-btn transition duration-150 rounded-lg shadow-md border border-red-200" 
                                                        title="Eliminar"
                                                        @click="confirmDelete('#form-delete-{{ $item->idpetitorio }}')"
                                                    >
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                    </button>
                                                </form>
                                            @endif
                                        @endcan
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

    </div>

    <script>
        // Lógica de script mantenida, asumiendo que 'confirmDelete' es una función global/disponible.
        document.addEventListener('DOMContentLoaded', function() {
            @if (session('success') || session('error'))
                // Se asume que las notificaciones de sesión ya se manejan con Alpine/Tailwind en el top
                @if (session('success'))
                    // Placeholder
                @endif
                @if (session('error'))
                    // Placeholder
                @endif
            @endif
        });
    </script>
</x-app-layout>
