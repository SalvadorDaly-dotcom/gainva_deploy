<x-app-layout>
    
    <x-slot name="header">
        <div class="flex justify-between items-center py-6 border-b border-gray-100 max-w-7xl mx-auto sm:px-6 lg:px-8">
            <h1 class="text-4xl font-extrabold text-gray-900 flex items-center gap-3">
                <svg class="w-8 h-8 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.238a9 9 0 11-12.63-2.614 9 9 0 0112.63 2.614z"></path></svg>
                Listado de Permisos
            </h1>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-xl rounded-2xl p-8 border border-gray-100">

                @if ($permisos->count())
                    <h2 class="text-2xl font-bold text-cyan-700 mb-6 border-b pb-2">Permisos Disponibles en el Sistema</h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 max-h-[400px] overflow-y-auto custom-scroll pr-2">
                        @foreach ($permisos as $permiso)
                            <div class="flex items-center bg-cyan-50 text-cyan-800 px-4 py-3 rounded-xl shadow-sm text-base font-semibold border border-cyan-100 transition duration-150 hover:shadow-md">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3 text-cyan-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.238a9 9 0 11-12.63-2.614 9 9 0 0112.63 2.614z" />
                                </svg>
                                {{ $permiso->name }}
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center p-8 bg-gray-50 rounded-lg border border-gray-200">
                        <svg class="w-12 h-12 mx-auto text-gray-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path></svg>
                        <p class="text-xl text-gray-600 font-medium">No se han registrado permisos.</p>
                        <p class="text-gray-500 mt-2">Asegúrate de que la semilla de permisos se haya ejecutado correctamente.</p>
                    </div>
                @endif

            </div>
        </div>
    </div>

    {{-- Estilos para el scroll personalizado (Acento Cian) --}}
    <style>
        .custom-scroll::-webkit-scrollbar {
            width: 8px;
        }
        .custom-scroll::-webkit-scrollbar-thumb {
            background-color: rgba(6, 182, 212, 0.7); /* Teal/Cyan-500 */
            border-radius: 4px;
        }
        .custom-scroll::-webkit-scrollbar-track {
            background: #f0f0f0; /* Fondo gris claro */
        }
    </style>
</x-app-layout>
