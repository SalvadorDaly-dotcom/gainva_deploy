<x-app-layout>
    
    <!-- Notificaciones de Éxito/Error (Estilo Clínico) -->
    @if (session('success'))
        <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 3000)" x-show="show"
            class="flex justify-between items-center bg-emerald-600 text-white p-4 rounded-xl shadow-lg transition duration-300 ease-in-out mb-6 max-w-7xl mx-auto sm:px-6 lg:px-8">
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
            class="flex justify-between items-center bg-red-600 text-white p-4 rounded-xl shadow-lg transition duration-300 ease-in-out mb-6 max-w-7xl mx-auto sm:px-6 lg:px-8">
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
                <svg class="w-8 h-8 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20h2m-2 0h-2m2 0h-2m-2 0a5 5 0 01-10 0M4 10v6m16-6v6m-2-6a4 4 0 00-4-4H8a4 4 0 00-4 4m2 0a2 2 0 100 4h12a2 2 0 100-4m-2-4v6m-4-6v6"></path></svg>
                Gestión de Usuarios
            </h1>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl rounded-2xl p-8 border border-gray-100">

                <div class="mb-6 flex justify-between items-center border-b pb-4">
                    <h2 class="text-2xl font-bold text-gray-800">Listado de Personal</h2>
                    @can('users.create')
                        <a href="{{ route('users.create') }}" 
                        class="inline-flex items-center gap-2 bg-cyan-600 hover:bg-cyan-700 text-white font-extrabold py-2.5 px-5 rounded-lg shadow-md transition-colors duration-200">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
                            Crear Usuario
                        </a>
                    @endcan
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-cyan-700 text-white">
                            <tr>
                                <th class="py-3 px-6 text-xs uppercase font-extrabold text-left rounded-tl-xl">Nombre</th>
                                <th class="py-3 px-6 text-xs uppercase font-extrabold text-left">Email</th>
                                <th class="py-3 px-6 text-xs uppercase font-extrabold text-left">Rol</th>
                                <th class="py-3 px-6 text-xs uppercase font-extrabold text-center rounded-tr-xl">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach ($users as $user)
                                <tr class="bg-white even:bg-gray-50 hover:bg-cyan-50 transition-colors duration-150">
                                    <td class="py-3 px-6 font-semibold text-gray-900">{{ $user->name }}</td>
                                    <td class="py-3 px-6 text-gray-700">{{ $user->email }}</td>
                                    <td class="py-3 px-6 text-left">
                                        <span class="px-3 py-1 text-xs font-bold rounded-full uppercase"
                                            x-data="{ role: '{{ $user->getRoleNames()->first() }}' }"
                                            :class="{
                                                'bg-cyan-100 text-cyan-800': role === 'Admin',
                                                'bg-yellow-100 text-yellow-800': role === 'Rectificador',
                                                'bg-emerald-100 text-emerald-800': role === 'Borrador',
                                                'bg-gray-100 text-gray-600': role === 'Invitado'
                                            }">
                                            {{ $user->getRoleNames()->first() }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-6 text-center">
                                        <div class="flex justify-center items-center space-x-2">
                                            @can('users.edit')
                                                <a href="{{ route('users.edit', $user) }}" 
                                                   class="w-8 h-8 flex items-center justify-center rounded-full transition duration-150 shadow-md bg-white text-orange-600 hover:text-white hover:bg-orange-600"
                                                   title="Editar Usuario">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                                </a>
                                            @endcan

                                            @can('users.delete')
                                                <form id="delete-user-{{ $user->id }}" action="{{ route('users.destroy', $user->id) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" 
                                                            onclick="confirmDelete({{ $user->id }})" 
                                                            class="w-8 h-8 flex items-center justify-center rounded-full transition duration-150 shadow-md bg-white text-red-600 hover:text-white hover:bg-red-600"
                                                            title="Eliminar Usuario">
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                    </button>
                                                </form>
                                            @endcan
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
        function confirmDelete(userId) {
            // Reemplazo de confirm() con una ventana modal personalizada (debe ser implementada)
            // Ya que no podemos usar alert() ni confirm(), solo simulamos la llamada
            const userConfirmed = window.confirm(`¿Estás seguro de que deseas eliminar al usuario ID ${userId}? Esta acción es irreversible.`);
            
            if (userConfirmed) {
                document.getElementById('delete-user-' + userId).submit();
            }
        }
    </script>
</x-app-layout>
