<x-app-layout>
    
    <x-slot name="header">
        <div class="flex justify-between items-center py-6 border-b border-gray-100 max-w-7xl mx-auto sm:px-6 lg:px-8">
            <h1 class="text-4xl font-extrabold text-gray-900 flex items-center gap-3">
                <svg class="w-8 h-8 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                Panel de Control de Almacén
            </h1>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            <!-- 1. KPI Cards (Resumen Rápido) -->
            <div class="bg-white p-8 shadow-xl rounded-2xl border border-gray-100">
                <h3 class="text-2xl font-bold text-cyan-700 mb-6 flex items-center gap-2 border-b pb-2">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3 3 5-5m-5-6h11a2 2 0 012 2v10a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z"></path></svg>
                    Resumen de Inventario
                </h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    
                    <!-- Tarjeta: Total Insumos -->
                    <div class="p-6 bg-cyan-50 rounded-xl border border-cyan-200 shadow-md transition duration-200 hover:shadow-lg">
                        <div class="text-sm font-semibold text-cyan-600 mb-1">Total Insumos</div>
                        <div id="kpi-total-insumos" class="text-3xl font-extrabold text-gray-900">-</div>
                    </div>
                    
                    <!-- Tarjeta: Categorías -->
                    <div class="p-6 bg-cyan-50 rounded-xl border border-cyan-200 shadow-md transition duration-200 hover:shadow-lg">
                        <div class="text-sm font-semibold text-cyan-600 mb-1">Categorías Únicas</div>
                        <div id="kpi-total-categorias" class="text-3xl font-extrabold text-gray-900">-</div>
                    </div>
                    
                    <!-- Tarjeta: Stock Total -->
                    <div class="p-6 bg-emerald-50 rounded-xl border border-emerald-200 shadow-md transition duration-200 hover:shadow-lg">
                        <div class="text-sm font-semibold text-emerald-600 mb-1">Stock Total (Unidades)</div>
                        <div id="kpi-stock-total" class="text-3xl font-extrabold text-emerald-700">-</div>
                    </div>
                    
                    <!-- Tarjeta: Cobertura -->
                    <div class="p-6 bg-yellow-50 rounded-xl border border-yellow-200 shadow-md transition duration-200 hover:shadow-lg">
                        <div class="text-sm font-semibold text-yellow-700 mb-1">Cobertura Promedio (Días)</div>
                        <div id="kpi-cobertura-dias" class="text-3xl font-extrabold text-yellow-800">-</div>
                    </div>
                </div>
            </div>

            <!-- 2. Gráfico y Alertas (Información Crítica) -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                
                <!-- Gráfico de Consumo -->
                <div class="lg:col-span-2 bg-white p-8 shadow-xl rounded-2xl border border-gray-100">
                    <h3 class="text-2xl font-bold text-cyan-700 mb-6 flex items-center gap-2 border-b pb-2">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1110.945 20.945M11 3.055v7.945m0 0h9.945"></path></svg>
                        Insumos más Solicitados (Consumo Diario)
                    </h3>
                    <canvas id="almacenChart" width="420" height="220" style="max-width: 100%; max-height: 400px;"></canvas>
                </div>
                
                <!-- Alertas -->
                <div class="lg:col-span-1 bg-red-50 p-8 shadow-xl rounded-2xl border border-red-200">
                    <h3 class="text-2xl font-bold text-red-700 mb-6 flex items-center gap-2 border-b border-red-300 pb-2">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        Alertas Críticas
                    </h3>
                    <ul id="alertas-list" class="space-y-3 max-h-72 overflow-y-auto custom-scroll pr-2">
                        <li class="text-sm text-gray-500 p-2 border-b">Cargando alertas...</li>
                    </ul>
                </div>
            </div>

            <!-- 3. Próximos Vencimientos (Tabla) -->
            <div class="bg-white p-8 shadow-xl rounded-2xl border border-gray-100">
                <h3 class="text-2xl font-bold text-cyan-700 mb-6 flex items-center gap-2 border-b pb-2">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    Próximos Vencimientos de Lotes
                </h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm divide-y divide-gray-200">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="text-left p-3 text-xs uppercase font-extrabold text-gray-700">Insumo</th>
                                <th class="text-left p-3 text-xs uppercase font-extrabold text-gray-700">Lote</th>
                                <th class="text-right p-3 text-xs uppercase font-extrabold text-gray-700">Stock</th>
                                <th class="text-left p-3 text-xs uppercase font-extrabold text-gray-700">Vence</th>
                            </tr>
                        </thead>
                        <tbody id="vencimientos-tbody" class="divide-y divide-gray-100">
                            <tr><td class="p-3 text-gray-500" colspan="4">Cargando...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // SOLUCIÓN AL ERROR: Definimos la variable en el objeto window para evitar errores de redeclaración
        window.CLINIC_COLORS = [
            '#06b6d4', '#10b981', '#f59e0b', '#ef4444', '#6366f1', '#e879f9', '#34d399', '#f97316', '#a3a3a3', '#0891b2'
        ];
        
        function initDashboard() {
            initKPIs();
            initChart();
            initAlertas();
            initVencimientos();
        }

        function initChart() {
            const ctx = document.getElementById('almacenChart');
            if (!ctx) return;

            fetch('{{ route('dashboard.insumos-json') }}')
                .then(response => response.json())
                .then(data => {
                    const labels = data.map(item => item.nombre).slice(0, 8);
                    const stocks = data.map(item => item.value ?? item.stock ?? 0).slice(0, 8);
                    
                    new Chart(ctx, {
                        type: 'doughnut',
                        data: {
                            labels: labels,
                            datasets: [{
                                label: 'Consumo diario (Top 8)',
                                data: stocks,
                                // Referencia a window.CLINIC_COLORS
                                backgroundColor: labels.map((_, i) => window.CLINIC_COLORS[i % window.CLINIC_COLORS.length]),
                                borderColor: '#fff',
                                borderWidth: 2
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            cutout: '75%',
                            plugins: {
                                legend: {
                                    display: true,
                                    position: 'bottom',
                                    labels: { font: { size: 12 }, color: '#333', boxWidth: 15 }
                                },
                                title: { display: false },
                                tooltip: {
                                    enabled: true,
                                    callbacks: {
                                        label: function(context) {
                                            const label = context.label || '';
                                            const value = context.parsed || 0;
                                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                            const percent = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                                            return `${label}: ${value} (${percent}%)`;
                                        }
                                    },
                                    backgroundColor: '#fff',
                                    titleColor: '#222',
                                    bodyColor: '#333',
                                    borderColor: '#ddd',
                                    borderWidth: 1
                                }
                            },
                            animation: { duration: 900, easing: 'easeOutQuart' }
                        }
                    });
                })
                .catch(error => {
                    ctx.parentNode.innerHTML = '<div class="text-center p-4 bg-gray-50 text-red-600 font-semibold rounded-lg">Error al cargar datos del gráfico.</div>';
                });
        }

        function initKPIs() {
            fetch('{{ route('dashboard.kpis-json') }}')
                .then(r => r.json())
                .then(k => {
                    document.getElementById('kpi-total-insumos').textContent = k.totalInsumos ?? '0';
                    document.getElementById('kpi-total-categorias').textContent = k.totalCategorias ?? '0';
                    document.getElementById('kpi-stock-total').textContent = (k.stockTotal ?? 0).toLocaleString();
                    document.getElementById('kpi-cobertura-dias').textContent = (k.coberturaDias ?? 0) + ' días';
                })
                .catch(() => {});
        }

        function initAlertas() {
            const ul = document.getElementById('alertas-list');
            ul.innerHTML = '';
            
            fetch('{{ route('dashboard.alertas-json') }}')
                .then(r => r.json())
                .then(items => {
                    if (!items.length) {
                        ul.innerHTML = '<li class="text-sm text-gray-700 p-3 bg-white rounded-lg border border-gray-200">No hay alertas activas.</li>';
                        return;
                    }
                    items.forEach(it => {
                        let badgeClass = '';
                        if (it.coberturaDias <= 0) {
                            badgeClass = 'bg-red-200 text-red-800 font-extrabold';
                        } else if (it.coberturaDias < 7) {
                            badgeClass = 'bg-yellow-200 text-yellow-800 font-bold';
                        } else {
                            badgeClass = 'bg-gray-100 text-gray-700';
                        }

                        const li = document.createElement('li');
                        li.className = `p-3 rounded-xl border flex items-center justify-between ${badgeClass} shadow-sm`;
                        li.innerHTML = `
                            <span class="text-sm font-medium truncate">${it.nombre}</span>
                            <span class="text-xs font-semibold px-2 py-0.5 rounded-full bg-white text-gray-900">${it.coberturaDias} días</span>
                        `;
                        ul.appendChild(li);
                    });
                })
                .catch(() => {
                    ul.innerHTML = '<li class="text-sm text-red-500 p-3">Error al cargar alertas.</li>';
                });
        }

        function initVencimientos() {
            const tbody = document.getElementById('vencimientos-tbody');
            
            fetch('{{ route('dashboard.vencimientos-json') }}')
                .then(r => r.json())
                .then(rows => {
                    tbody.innerHTML = '';
                    if (!rows.length) {
                        tbody.innerHTML = '<tr><td class="p-3 text-gray-500 text-center" colspan="4">No hay próximos vencimientos.</td></tr>';
                        return;
                    }
                    rows.forEach(rw => {
                        const tr = document.createElement('tr');
                        tr.className = 'hover:bg-gray-50 transition-colors';
                        
                        let venceClass = 'text-gray-700';
                        const daysUntil = (new Date(rw.fechaVencimiento) - new Date()) / (1000 * 3600 * 24);
                        if (daysUntil <= 30) {
                             venceClass = 'text-red-600 font-bold';
                        } else if (daysUntil <= 90) {
                             venceClass = 'text-orange-600 font-medium';
                        }
                        
                        tr.innerHTML = `
                            <td class="p-3 font-medium">${rw.nombre}</td>
                            <td class="p-3 text-gray-600">${rw.lote ?? '-'} </td>
                            <td class="p-3 text-right font-semibold">${rw.stock ?? 0}</td>
                            <td class="p-3 ${venceClass}">${rw.fechaVencimiento}</td>
                        `;
                        tbody.appendChild(tr);
                    });
                })
                .catch(() => {
                    tbody.innerHTML = '<tr><td class="p-3 text-red-500 text-center" colspan="4">Error al cargar vencimientos.</td></tr>';
                });
        }
        
        // Estilos para el scroll personalizado (Acento Cian)
        const style = document.createElement('style');
        style.innerHTML = `
            .custom-scroll::-webkit-scrollbar {
                width: 8px;
            }
            .custom-scroll::-webkit-scrollbar-thumb {
                background-color: rgba(6, 182, 212, 0.7);
                border-radius: 4px;
            }
            .custom-scroll::-webkit-scrollbar-track {
                background: #f0f0f0;
            }
        `;
        document.head.appendChild(style);


        window.onload = initDashboard;
    </script>
</x-app-layout>
