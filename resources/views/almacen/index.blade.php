<?php
$insumo = 'InsumoID'; 
// Nota: La variable $ListInsumos debe ser definida en el controlador
// Usamos un fallback vacío para evitar errores de JS
if (!isset($ListInsumos)) { $ListInsumos = []; }
?>

<x-app-layout>
    
    <div x-data="InsumosRegistro(window.karnessConfig)"
        x-init="init()"
        class="container mx-auto px-6 py-10 space-y-10 text-gray-800"
    >
        
        <!-- Notificaciones de Éxito/Error (Estilo Clínico) -->
        @if (session('success'))
            <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 3000)" x-show="show"
                class="flex justify-between items-center bg-emerald-600 text-white p-4 rounded-xl shadow-lg transition duration-300 ease-in-out transform hover:scale-[1.01] mb-6">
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
                class="flex justify-between items-center bg-red-600 text-white p-4 rounded-xl shadow-lg transition duration-300 ease-in-out transform hover:scale-[1.01] mb-6">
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
                    <svg class="w-8 h-8 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.828 0l-4.243-4.243m12.728 0a2 2 0 012.829 2.829l-4.243 4.242a1.998 1.998 0 01-2.828 0l-4.243-4.243m12.728 0L13.414 9.172m-4.243-4.243L5.636 9.172m-4.243-4.243L5.636 5.636m12.728 12.728L13.414 13.414"></path></svg>
                    Gestión de Almacén
                </h1>
            </div>
        </x-slot>

        <!-- Contenido principal: Lista de Insumos (Livewire) -->
        <div class="bg-white p-8 shadow-xl rounded-2xl border border-gray-100">
            <livewire:components.karness-list />
        </div>

        

        <!-- #region Modal para Confirmar Borrado -->
        <div x-show="showConfirmDeleteModal"  
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            @keydown.escape.window="closeConfirmDeleteModal()" 
            class="fixed inset-0 z-50 overflow-auto bg-gray-900 bg-opacity-70 flex items-center justify-center p-4"
            style="display: none;" 
        >
            <div @click.outside="closeConfirmDeleteModal()" 
                class="relative p-6 sm:p-8 bg-white w-full max-w-md m-auto flex-col flex rounded-2xl shadow-2xl"
            >
                <!-- Encabezado del Modal -->
                <div class="flex justify-between items-center pb-4 border-b border-gray-200">
                    <p class="text-2xl font-bold text-red-600 flex items-center gap-2">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        Confirmar Eliminación
                    </p>
                    <button @click="closeConfirmDeleteModal()" title="Cerrar modal"
                            class="text-gray-400 hover:text-gray-600 transition text-3xl leading-none focus:outline-none">
                        &times;
                    </button>
                </div>

                <!-- Cuerpo del Modal -->
                <div class="py-6 text-gray-700 text-base space-y-3">
                    <p>¿Estás seguro de que deseas eliminar este Insumo?</p>
                    <p class="p-3 bg-red-50 rounded-lg border border-red-200">
                        <span class="text-red-600 font-bold">Esta acción es irreversible</span> y eliminará todos los datos asociados.
                        Será eliminado <span class="text-red-600 font-extrabold">permanentemente.</span>
                    </p>
                </div>

                <!-- Pie del Modal (Botones) -->
                <div class="flex justify-end pt-4 space-x-3 border-t border-gray-200">
                    <button @click="closeConfirmDeleteModal()"
                            :disabled="isDeletingMovement"
                            class="px-6 py-2 bg-gray-200 text-gray-800 font-extrabold rounded-lg hover:bg-gray-300 transition text-sm disabled:opacity-70">
                        Cancelar
                    </button>
                    <button @click="deleteMovement()" 
                            :disabled="isDeletingMovement"
                            class="inline-flex items-center justify-center px-6 py-2 bg-red-600 text-white font-extrabold rounded-lg hover:bg-red-700 transition text-sm disabled:opacity-50 disabled:bg-red-400">
                        <svg x-show="isDeletingMovement" class="animate-spin -ml-1 mr-2 h-5 w-5 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        <span x-text="isDeletingMovement ? 'Eliminando...' : 'Sí, Eliminar'"></span>
                    </button>
                </div>
            </div>
        </div>
        <!-- #endregion -->

        

        <!-- #region Modal para Editar Insumo -->
        <div x-show="showEditModal"
            x-transition:enter="transition ease-out duration-300 transform scale-90"
            x-transition:leave="transition ease-in duration-200 transform scale-90"
            @keydown.escape.window="closeEditModal()"
            class="fixed inset-0 z-40 overflow-y-auto p-4 bg-gray-900 bg-opacity-70 flex items-center justify-center"
            style="display: none;">

            <div @click.outside="closeEditModal()" 
                 class="bg-white text-gray-800 rounded-2xl shadow-2xl w-full max-w-lg md:max-w-xl max-h-[90vh] flex flex-col transition-all">

                <!-- Encabezado del Modal -->
                <div class="flex justify-between items-center p-6 border-b border-cyan-100">
                    <h3 class="text-2xl font-bold text-cyan-700 flex items-center gap-2">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                        Editar Insumo
                    </h3>
                    <button @click="closeEditModal()" class="text-gray-400 hover:text-cyan-600 transition text-3xl leading-none">&times;</button>
                </div>

                <!-- Contenido del Formulario -->
                <div class="p-6 space-y-5 overflow-y-auto flex-grow">
                    <p class="text-sm text-gray-500 font-medium">Editando ID: <span x-text="actuInsumo.idInsumo || 'N/A'" class="font-semibold text-gray-700"></span></p>

                    <div>
                        <label for="NombreInsumo" class="block text-sm font-semibold text-gray-700 mb-2">Nombre insumo:</label>
                        <input type="text" id="NombreInsumo" x-model="actuInsumo.Nombre" 
                               class="w-full bg-white border border-gray-300 rounded-lg p-3 text-sm text-gray-900 focus:ring-cyan-500 focus:border-cyan-500 shadow-sm">
                    </div>

                    <div>
                        <label for="DescripcionInsumo" class="block text-sm font-semibold text-gray-700 mb-2">Descripción insumo:</label>
                        <input type="text" id="DescripcionInsumo" x-model="actuInsumo.Descripcion" 
                               class="w-full bg-white border border-gray-300 rounded-lg p-3 text-sm text-gray-900 focus:ring-cyan-500 focus:border-cyan-500 shadow-sm">
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="select_karness" class="block text-sm font-semibold text-gray-700 mb-2">Elegir Karness:</label>
                            <select id="select_karness" x-model="actuInsumo.idKarness" 
                                class="w-full bg-white border border-gray-300 rounded-lg p-3 text-sm text-gray-900 focus:ring-cyan-500 focus:border-cyan-500 shadow-sm">
                                <option value="" disabled>Seleccione un Karness</option>
                                <option value="1">Karness Alto</option>
                                <option value="2">Karness Medio</option>
                                <option value="3">Karness Bajo</option>
                                <option value="4">Karness Otro</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Almacén de Ubicación:</label>
                            <div class="space-y-1 pt-2">
                                <div>
                                    <input x-model="actuInsumo.almacenPrincipal" type="checkbox" id="principal_alma_edit" value="Y" 
                                           class="mr-2 rounded text-cyan-600 focus:ring-cyan-500 border-gray-300">
                                    <label for="principal_alma_edit" class="text-sm text-gray-700">Almacén Principal</label>
                                </div>
                                <div>
                                    <input x-model="actuInsumo.almacenSegundo" type="checkbox" id="secundario_alma_edit" value="Y" 
                                           class="mr-2 rounded text-cyan-600 focus:ring-cyan-500 border-gray-300">
                                    <label for="secundario_alma_edit" class="text-sm text-gray-700">Almacén Secundario</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-3 gap-4">
                        <div>
                            <label for="select_cebado" class="block text-sm font-semibold text-gray-700 mb-2">Control de Cebado:</label>
                            <select id="select_cebado" x-model="actuInsumo.control_cebado" 
                                class="w-full bg-white border border-gray-300 rounded-lg p-3 text-sm text-gray-900 focus:ring-cyan-500 focus:border-cyan-500 shadow-sm">
                                <option value="" disabled>Seleccione una opción</option>
                                <option value="Y">Sí</option>
                                <option value="N">No</option>
                            </select>
                        </div>
                        <div>
                            <label for="select_emergencia" class="block text-sm font-semibold text-gray-700 mb-2">Control de Emergencia:</label>
                            <select id="select_emergencia" x-model="actuInsumo.control_emergencia" 
                                class="w-full bg-white border border-gray-300 rounded-lg p-3 text-sm text-gray-900 focus:ring-cyan-500 focus:border-cyan-500 shadow-sm">
                                <option value="" disabled>Seleccione una opción</option>
                                <option value="Y">Sí</option>
                                <option value="N">No</option>
                            </select>
                        </div>
                    </div>
                    
                </div>

                <!-- Pie del Modal (Botones Guardar/Cancelar) -->
                <div class="flex justify-end p-6 space-x-3 border-t border-gray-100">
                    <button @click="closeEditModal()"
                            :disabled="isUpdatingMovement"
                            class="px-6 py-3 bg-gray-200 text-gray-800 font-extrabold rounded-lg hover:bg-gray-300 transition text-sm disabled:opacity-70">
                        Cancelar
                    </button>
                    <button @click="updateMovement()"
                            :disabled="isUpdatingMovement"
                            class="inline-flex items-center justify-center px-6 py-3 bg-orange-600 hover:bg-orange-700 text-white font-extrabold rounded-lg shadow-md transition text-sm disabled:opacity-50 disabled:bg-orange-400">
                        <svg x-show="isUpdatingMovement" class="animate-spin -ml-1 mr-2 h-5 w-5 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        <span x-text="isUpdatingMovement ? 'Actualizando...' : 'Guardar Cambios'"></span>
                    </button>
                </div>
            </div>
        </div>
        <!-- #endregion -->

        

        <!-- #region Modal para Crear Insumo -->
        <div x-show="showCrearModal"
            x-transition:enter="transition ease-out duration-300 transform scale-90"
            x-transition:leave="transition ease-in duration-200 transform scale-90"
            @keydown.escape.window="closeCrearModal()"
            class="fixed inset-0 z-40 overflow-y-auto p-4 bg-gray-900 bg-opacity-70 flex items-center justify-center"
            style="display: none;">

            <div @click.outside="closeCrearModal()" 
                 class="bg-white text-gray-800 rounded-2xl shadow-2xl w-full max-w-lg md:max-w-xl max-h-[90vh] flex flex-col transition-all">

                <!-- Encabezado del Modal -->
                <div class="flex justify-between items-center p-6 border-b border-cyan-100">
                    <h3 class="text-2xl font-bold text-cyan-700 flex items-center gap-2">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        Crear Nuevo Insumo
                    </h3>
                    <button @click="closeCrearModal()" class="text-gray-400 hover:text-cyan-600 transition text-3xl leading-none">&times;</button>
                </div>

                <!-- Contenido del Formulario -->
                <div class="p-6 space-y-5 overflow-y-auto flex-grow">
                    
                    <div>
                        <label for="NombreInsumoCrear" class="block text-sm font-semibold text-gray-700 mb-2">Nombre insumo:</label>
                        <input type="text" id="NombreInsumoCrear" x-model="newInsumo.Nombre" 
                               class="w-full bg-white border border-gray-300 rounded-lg p-3 text-sm text-gray-900 focus:ring-cyan-500 focus:border-cyan-500 shadow-sm">
                    </div>

                    <div>
                        <label for="DescripcionInsumoCrear" class="block text-sm font-semibold text-gray-700 mb-2">Descripción insumo:</label>
                        <input type="text" id="DescripcionInsumoCrear" x-model="newInsumo.Descripcion" 
                               class="w-full bg-white border border-gray-300 rounded-lg p-3 text-sm text-gray-900 focus:ring-cyan-500 focus:border-cyan-500 shadow-sm">
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="select_karness_crear" class="block text-sm font-semibold text-gray-700 mb-2">Elegir Karness:</label>
                            <select id="select_karness_crear" x-model="newInsumo.idKarness" 
                                class="w-full bg-white border border-gray-300 rounded-lg p-3 text-sm text-gray-900 focus:ring-cyan-500 focus:border-cyan-500 shadow-sm">
                                <option value="" disabled>Seleccione un Karness</option>
                                <option value="1">Karness Alto</option>
                                <option value="2">Karness Medio</option>
                                <option value="3">Karness Bajo</option>
                                <option value="4">Karness Otro</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Almacén de Ubicación:</label>
                            <div class="space-y-1 pt-2">
                                <div>
                                    <input x-model="newInsumo.almacenPrincipal" type="checkbox" id="principal_alma_crear" value="Y" 
                                           class="mr-2 rounded text-cyan-600 focus:ring-cyan-500 border-gray-300">
                                    <label for="principal_alma_crear" class="text-sm text-gray-700">Almacén Principal</label>
                                </div>
                                <div>
                                    <input x-model="newInsumo.almacenSegundo" type="checkbox" id="secundario_alma_crear" value="Y" 
                                           class="mr-2 rounded text-cyan-600 focus:ring-cyan-500 border-gray-300">
                                    <label for="secundario_alma_crear" class="text-sm text-gray-700">Almacén Secundario</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-3 gap-4">
                        <div>
                            <label for="select_cebado_crear" class="block text-sm font-semibold text-gray-700 mb-2">Control de Cebado:</label>
                            <select id="select_cebado_crear" x-model="newInsumo.control_cebado" 
                                class="w-full bg-white border border-gray-300 rounded-lg p-3 text-sm text-gray-900 focus:ring-cyan-500 focus:border-cyan-500 shadow-sm">
                                <option value="" disabled>Seleccione una opción</option>
                                <option value="Y">Sí</option>
                                <option value="N">No</option>
                            </select>
                        </div>
                        <div>
                            <label for="select_emergencia_crear" class="block text-sm font-semibold text-gray-700 mb-2">Control de Emergencia:</label>
                            <select id="select_emergencia_crear" x-model="newInsumo.control_emergencia" 
                                class="w-full bg-white border border-gray-300 rounded-lg p-3 text-sm text-gray-900 focus:ring-cyan-500 focus:border-cyan-500 shadow-sm">
                                <option value="" disabled>Seleccione una opción</option>
                                <option value="Y">Sí</option>
                                <option value="N">No</option>
                            </select>
                        </div>
                    </div>

                </div>

                <!-- Pie del Modal (Botones Guardar/Cancelar) -->
                <div class="flex justify-end p-6 space-x-3 border-t border-gray-100">
                    <button @click="closeCrearModal()"
                            :disabled="isCreatingInsumo"
                            class="px-6 py-3 bg-gray-200 text-gray-800 font-extrabold rounded-lg hover:bg-gray-300 transition text-sm disabled:opacity-70">
                        Cancelar
                    </button>
                    <button @click="createInsumo()"
                            :disabled="isCreatingInsumo"
                            class="inline-flex items-center justify-center px-6 py-3 bg-cyan-600 hover:bg-cyan-700 text-white font-extrabold rounded-lg shadow-md transition text-sm disabled:opacity-50 disabled:bg-cyan-400">
                        <svg x-show="isCreatingInsumo" class="animate-spin -ml-1 mr-2 h-5 w-5 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        <span x-text="isCreatingInsumo ? 'Creando...' : 'Guardar Insumo'"></span>
                    </button>
                </div>
            </div>
        </div>
        <!-- #endregion -->
    

    </div>

    <script>
        window.karnessConfig = {
            csrfToken: '{{ csrf_token() }}',
            // Fallback para initialInsumoList si no está definida, para evitar errores de JS
            initialInsumoList: @json($ListInsumos ?? []),
            apiEndpoints: {
                createinsumo: '{{ route('insumos.store') }}',
                // Asegurar que las rutas utilicen el placeholder __ID__
                actualizarInsumo : '{{ route('insumos.update', ['insumo' => '__ID__']) }}', 
                deleteInsumo: '{{ route('insumos.destroy', ['insumo' => '__ID__']) }}',
            },
        };
        
    </script>
    
</x-app-layout>
