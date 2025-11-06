<x-app-layout>
    @if (session('success'))
        <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 1500)" x-show="show"
            class="bg-green-500 text-white p-3 rounded-md mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 1500)" x-show="show"
            class="bg-red-500 text-white p-3 rounded-md mb-4">
            {{ session('error') }}
        </div>
    @endif

    <x-slot name="header">
        <h1 class="text-xl font-semibold text-gray-800">Gestión de Inventario</h1>
    </x-slot>

    <div class="overflow-x-auto mt-6">
        <table class="min-w-full bg-white border border-gray-200 rounded-md shadow">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-2 text-left border-b">Nombre Insumo</th>
                    <th class="px-4 py-2 text-left border-b">Cantidad Atendida</th>
                    <th class="px-4 py-2 text-left border-b">Stock Actual</th>
                    <th class="px-4 py-2 text-left border-b">Por Día/Semana</th>
                    <th class="px-4 py-2 text-left border-b">Cant. Días</th>
                    <th class="px-4 py-2 text-left border-b">Fecha Estimada</th>
                    <th class="px-4 py-2 text-left border-b">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($data as $item)
                    <tr class="hover:bg-gray-50" 
                        x-data="{
                            idInsumo: {{ $item['idInsumo'] }},
                            local_cant_atencion: {{ $item['cant_atencion'] }},
                            stock: {{ $item['stock'] }},
                            local_tipo_cantidad: '{{ $item['tipo_cantidad'] }}',
                            isSaving: false,
                            
                            get diasEstimados() {
                                if (this.local_cant_atencion <= 0) return 0;
                                const divisor = (this.local_tipo_cantidad === 's' ? 7 : 1);
                                // Asegurarse de que el divisor no sea cero para evitar Infinity
                                const effectiveConsumption = this.local_cant_atencion / divisor;
                                if (effectiveConsumption <= 0) return 0;
                                return Math.floor(this.stock / effectiveConsumption);
                            },
                            get fechaEstimada() {
                                let fecha = new Date();
                                fecha.setDate(fecha.getDate() + this.diasEstimados);
                                return fecha.toISOString().split('T')[0];
                            },

                            async saveChanges() {
                                const self = this; // Referencia al scope de Alpine
                                Swal.fire({
                                    title: '¿Confirmar cambios?',
                                    text: 'Se actualizará la cantidad de atención y el tipo de cantidad.',
                                    icon: 'warning',
                                    showCancelButton: true,
                                    confirmButtonColor: '#3085d6',
                                    cancelButtonColor: '#d33',
                                    confirmButtonText: 'Sí, guardar',
                                    cancelButtonText: 'Cancelar'
                                }).then(async (result) => {
                                    if (result.isConfirmed) {
                                        self.isSaving = true;
                                        try {
                                            const response = await fetch(`/inventario/actualizar/${self.idInsumo}`, {
                                                method: 'PUT', // O PATCH, según cómo esté configurada tu ruta
                                                headers: {
                                                    'Content-Type': 'application/json',
                                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                                    'Accept': 'application/json'
                                                },
                                                body: JSON.stringify({
                                                    cant_atencion: self.local_cant_atencion,
                                                    tipo_cantidad: self.local_tipo_cantidad
                                                })
                                            });

                                            const data = await response.json();

                                            if (response.ok) {
                                                Swal.fire('¡Guardado!', data.message || 'El inventario ha sido actualizado.', 'success');
                                            } else {
                                                Swal.fire('Error', data.error || 'Hubo un problema al actualizar el inventario.', 'error');
                                            }
                                        } catch (error) {
                                            console.error('Error al guardar:', error);
                                            Swal.fire('Error', 'No se pudo conectar con el servidor.', 'error');
                                        } finally {
                                            self.isSaving = false;
                                        }
                                    }
                                });
                            }
                        }">
                        <td class="px-4 py-2 border-b">{{ $item['Nombre'] }}</td>
                        <td class="px-4 py-2 border-b">
                            <input type="number" x-model.number="local_cant_atencion" min="0"
                                class="w-24 p-1 border rounded-md text-sm focus:ring-blue-500 focus:border-blue-500">
                        </td>
                        <td class="px-4 py-2 border-b">{{ $item['stock'] }}</td>
                        <td class="px-4 py-2 border-b">
                            <select x-model="local_tipo_cantidad"
                                class="p-1 border rounded-md text-sm focus:ring-blue-500 focus:border-blue-500 w-32">
                                <option value="d">Día</option>
                                <option value="s">Semana</option>
                            </select>
                        </td>
                        <td class="px-4 py-2 border-b" x-text="diasEstimados"></td>
                        <td class="px-4 py-2 border-b" x-text="fechaEstimada"></td>
                        <td class="px-4 py-2 border-b">
                            <button @click="saveChanges()" :disabled="isSaving"
                                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-1 px-3 rounded text-xs disabled:opacity-50">
                                <span x-show="!isSaving">Guardar</span>
                                <span x-show="isSaving">Guardando...</span>
                            </button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <script>
        // Asegúrate de que SweetAlert2 esté cargado en tu proyecto.
        // Si no lo está, necesitarás incluirlo, por ejemplo, a través de un CDN en tu layout principal:
        // <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'>
        if (typeof Swal === 'undefined') {
            console.warn('SweetAlert2 no está cargado. Asegúrate de incluirlo en tu proyecto.');
        }
    </script>
</x-app-layout>
