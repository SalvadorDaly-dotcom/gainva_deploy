<!-- Loading Spinner Component -->
<div x-data="{ show: false }" 
     x-show="show" 
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     class="fixed inset-0 z-50 flex items-center justify-center bg-white bg-opacity-90 backdrop-blur-sm"
     style="display: none;">
    
    <div class="text-center">
        <!-- Spinner animado -->
        <div class="relative">
            <div class="w-16 h-16 border-4 border-green-200 border-t-green-600 rounded-full animate-spin mx-auto"></div>
            <div class="absolute inset-0 flex items-center justify-center">
                <div class="w-8 h-8 bg-green-600 rounded-full animate-pulse"></div>
            </div>
        </div>
        
        <!-- Texto de carga -->
        <div class="mt-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-2">Cargando...</h3>
            <p class="text-sm text-gray-600">Preparando el módulo</p>
        </div>
        
        <!-- Barra de progreso animada -->
        <div class="mt-4 w-48 mx-auto">
            <div class="bg-gray-200 rounded-full h-2 overflow-hidden">
                <div class="bg-gradient-to-r from-green-500 to-green-600 h-2 rounded-full animate-pulse" 
                     style="width: 100%; animation: progress 2s ease-in-out infinite;"></div>
            </div>
        </div>
    </div>
</div>

<style>
@keyframes progress {
    0% { width: 0%; }
    50% { width: 70%; }
    100% { width: 100%; }
}

/* Animación personalizada para el spinner */
@keyframes spin-slow {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

.animate-spin-slow {
    animation: spin-slow 3s linear infinite;
}
</style>
