<x-app-layout>
    
    <!-- Notificaciones de Éxito (Estilo Clínico) -->
    @if (session('success'))
        <div class="flex justify-between items-center bg-emerald-600 text-white p-4 rounded-xl shadow-lg transition duration-300 ease-in-out mb-6 max-w-7xl mx-auto sm:px-6 lg:px-8">
            <p class="font-medium flex items-center gap-2">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                {{ session('success') }}
            </p>
        </div>
    @endif
    <!-- Nota: Se eliminó session('error') ya que no estaba presente en el código original, pero las notificaciones de error usarían el mismo estilo rojo -->

    <x-slot name="header">
        <div class="flex justify-between items-center py-6 border-b border-gray-100 max-w-7xl mx-auto sm:px-6 lg:px-8">
            <h1 class="text-4xl font-extrabold text-gray-900 flex items-center gap-3">
                <svg class="w-8 h-8 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3 3 0 000 5.606m0 0a4.5 4.5 0 01-1.39 1.625l-2.45-2.45a3 3 0 000-5.606m0 0a4.5 4.5 0 011.39 1.625l2.45 2.45zM21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                Gestión de Roles y Permisos
            </h1>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-xl rounded-2xl p-8 border border-gray-100">

                <div class="flex justify-between items-center mb-6 border-b pb-4">
                    <h2 class="text-2xl font-bold text-gray-800">Listado de Roles</h2>
                    
                    <a href="{{ route('roles.create') }}"
                       class="inline-flex items-center gap-2 bg-cyan-600 hover:bg-cyan-700 text-white font-extrabold py-2.5 px-5 rounded-lg shadow-md transition-colors duration-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Crear Nuevo Rol
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full table-auto divide-y divide-gray-200">
                        <thead class="bg-cyan-700 text-white">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs uppercase font-extrabold rounded-tl-xl">Nombre del Rol</th>
                                <th class="px-6 py-3 text-left text-xs uppercase font-extrabold">Permisos Asignados</th>
                                <th class="px-6 py-3 text-center text-xs uppercase font-extrabold rounded-tr-xl">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($roles as $role)
                                <tr class="bg-white even:bg-gray-50 hover:bg-cyan-50 transition-colors duration-150">
                                    <td class="px-6 py-4 font-bold text-gray-900 capitalize">{{ $role->name }}</td>
                                    <td class="px-6 py-4">
                                        <div class="flex flex-wrap gap-1">
                                            @foreach($role->permissions as $permiso)
                                                <span class="inline-block bg-cyan-100 text-cyan-700 text-xs px-3 py-1 rounded-full font-medium shadow-sm transition-colors duration-150">
                                                    {{ $permiso->name }}
                                                </span>
                                            @endforeach
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex justify-center space-x-2">
                                            
                                            <!-- Botón Editar -->
                                            <a href="{{ route('roles.edit', $role->id) }}"
                                               class="w-8 h-8 flex items-center justify-center rounded-full transition duration-150 shadow-md bg-white text-orange-600 hover:text-white hover:bg-orange-600"
                                               title="Editar Permisos">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                            </a>

                                            <!-- Botón Eliminar -->
                                            <form action="{{ route('roles.destroy', $role->id) }}" method="POST"
                                                  onsubmit="return confirmDeleteRole({{ $role->id }}, '{{ $role->name }}');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="w-8 h-8 flex items-center justify-center rounded-full transition duration-150 shadow-md bg-white text-red-600 hover:text-white hover:bg-red-600"
                                                        title="Eliminar Rol">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            </div>

        </div>
    </div>
    
    <!-- Lógica JS para el Modal de Eliminación (Reemplazando confirm()) -->
    <script>
        function confirmDeleteRole(roleId, roleName) {
            // Reemplazo de confirm() con una ventana modal personalizada (simulada aquí)
            const userConfirmed = window.confirm(`¿Estás seguro de que deseas eliminar el rol '${roleName}'? Esta acción es irreversible.`);
            
            return userConfirmed; // Devuelve true/false para permitir/detener el envío del formulario
        }
    </script>
</x-app-layout>
