<x-app-layout>
    
    <x-slot name="header">
        <div class="flex justify-between items-center py-6 border-b border-gray-100 max-w-7xl mx-auto sm:px-6 lg:px-8">
            <h1 class="text-4xl font-extrabold text-gray-900 flex items-center gap-3">
                <svg class="w-8 h-8 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                Crear Nuevo Rol
            </h1>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            @if ($errors->any())
                <div class="mb-8 bg-red-100 border border-red-400 text-red-700 px-6 py-4 rounded-xl shadow-md">
                    <h3 class="font-bold text-lg mb-2 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Se encontraron errores en el formulario:
                    </h3>
                    <ul class="list-disc pl-8 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li class="text-sm">{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white shadow-xl rounded-2xl p-10 border border-gray-100">
                <form action="{{ route('roles.store') }}" method="POST" class="space-y-6">
                    @csrf

                    <h2 class="text-2xl font-bold text-cyan-700 flex items-center gap-2 border-b pb-2">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.935 13.935 0 0112 16c2.5 0 4.938.835 6.879 2.196M12 12a4 4 0 100-8 4 4 0 000 8zm-2 9a2 2 0 100 4 2 2 0 000-4z"></path></svg>
                        Identificador
                    </h2>
                    <div>
                        <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">Nombre Único del Rol</label>
                        <input type="text" name="name" id="name"
                            class="w-full p-3 border border-gray-300 rounded-lg focus:ring-cyan-500 focus:border-cyan-500 transition shadow-sm"
                            value="{{ old('name') }}" placeholder="Ej: Rectificador o Supervisor">
                    </div>

                    <h2 class="text-2xl font-bold text-cyan-700 flex items-center gap-2 border-b pt-4 pb-2">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.238a9 9 0 11-12.63-2.614 9 9 0 0112.63 2.614z"></path></svg>
                        Asignación de Permisos
                    </h2>
                    <div class="mb-6 bg-gray-50 p-6 rounded-lg border border-gray-200">
                        <label class="block text-gray-700 font-semibold mb-4">Selecciona los permisos que este rol tendrá:</label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                            @foreach($permisos as $permiso)
                                <label class="flex items-center space-x-3 bg-white px-4 py-3 rounded-xl border border-gray-200 shadow-sm transition-all duration-150 hover:border-cyan-500 hover:shadow-md cursor-pointer">
                                    <input type="checkbox" name="permissions[]" value="{{ $permiso->id }}"
                                            class="form-checkbox h-5 w-5 text-cyan-600 rounded border-gray-300 focus:ring-cyan-500"
                                            {{ in_array($permiso->id, old('permissions', [])) ? 'checked' : '' }}>
                                    <span class="text-sm font-medium text-gray-800">{{ $permiso->name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="flex justify-end gap-4 border-t pt-6">
                        <a href="{{ route('roles.index') }}"
                            class="px-6 py-3 bg-gray-200 hover:bg-gray-300 text-gray-800 font-extrabold rounded-lg shadow-md transition duration-200 flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                            Cancelar
                        </a>
                        <button type="submit"
                                class="inline-flex items-center gap-2 px-6 py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold rounded-lg shadow-md transition duration-200">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            Guardar Rol
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>