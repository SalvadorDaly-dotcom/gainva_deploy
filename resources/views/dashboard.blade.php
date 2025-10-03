<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg" x-data x-init="initDashboard()">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-4">Resumen</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                        <div class="p-4 bg-gray-50 rounded border">
                            <div class="text-sm text-gray-500">Total insumos</div>
                            <div id="kpi-total-insumos" class="text-2xl font-semibold">-</div>
                        </div>
                        <div class="p-4 bg-gray-50 rounded border">
                            <div class="text-sm text-gray-500">Categorías</div>
                            <div id="kpi-total-categorias" class="text-2xl font-semibold">-</div>
                        </div>
                        <div class="p-4 bg-gray-50 rounded border">
                            <div class="text-sm text-gray-500">Stock total (mes)</div>
                            <div id="kpi-stock-total" class="text-2xl font-semibold">-</div>
                        </div>
                        <div class="p-4 bg-gray-50 rounded border">
                            <div class="text-sm text-gray-500">Cobertura (días)</div>
                            <div id="kpi-cobertura-dias" class="text-2xl font-semibold">-</div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                        <div class="lg:col-span-2">
                            <h3 class="text-lg font-semibold mb-4">Insumos más usados</h3>
                            <canvas id="almacenChart" width="420" height="220" style="max-width: 560px; max-height: 320px;"></canvas>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold mb-4">Alertas</h3>
                            <ul id="alertas-list" class="space-y-2 max-h-72 overflow-auto pr-2">
                                <li class="text-sm text-gray-500">Cargando alertas...</li>
                            </ul>
                        </div>
                    </div>

                    <div class="mt-8">
                        <h3 class="text-lg font-semibold mb-4">Próximos vencimientos</h3>
                        <div class="overflow-x-auto">
                            <table class="min-w-full text-sm">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="text-left p-2">Insumo</th>
                                        <th class="text-left p-2">Lote</th>
                                        <th class="text-right p-2">Stock</th>
                                        <th class="text-left p-2">Vence</th>
                                    </tr>
                                </thead>
                                <tbody id="vencimientos-tbody">
                                    <tr><td class="p-2 text-gray-500" colspan="4">Cargando...</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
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
                    const labels = data.map(item => item.nombre);
                    const stocks = data.map(item => item.value ?? item.stock ?? 0);
                    const colors = [
                        '#4CAF50', '#2196F3', '#FF9800', '#E91E63', '#9C27B0', '#00BCD4', '#8BC34A', '#FFC107', '#FF5722', '#607D8B'
                    ];
                    new Chart(ctx, {
                        type: 'doughnut',
                        data: {
                            labels: labels,
                            datasets: [{
                                label: 'Consumo diario (Top 8)',
                                data: stocks,
                                backgroundColor: labels.map((_, i) => colors[i % colors.length]),
                                borderColor: '#fff',
                                borderWidth: 2
                            }]
                        },
                        options: {
                            responsive: true,
                            cutout: '70%',
                            plugins: {
                                legend: {
                                    display: true,
                                    position: 'right',
                                    labels: {
                                        font: { size: 14 },
                                        color: '#333',
                                        boxWidth: 18
                                    }
                                },
                                title: {
                                    display: true,
                                    text: 'Top 8 insumos más usados (consumo diario)',
                                    font: { size: 18 },
                                    color: '#222',
                                    padding: { top: 8, bottom: 20 }
                                },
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
                                    borderColor: '#4CAF50',
                                    borderWidth: 1
                                }
                            },
                            animation: {
                                duration: 900,
                                easing: 'easeOutQuart'
                            }
                        }
                    });
                })
                .catch(error => {
                    ctx.parentNode.innerHTML += '<div class="text-red-500">Error al cargar datos de insumos.</div>';
                });
        }

        function initKPIs() {
            fetch('{{ route('dashboard.kpis-json') }}')
                .then(r => r.json())
                .then(k => {
                    document.getElementById('kpi-total-insumos').textContent = k.totalInsumos ?? '-';
                    document.getElementById('kpi-total-categorias').textContent = k.totalCategorias ?? '-';
                    document.getElementById('kpi-stock-total').textContent = (k.stockTotal ?? 0);
                    document.getElementById('kpi-cobertura-dias').textContent = (k.coberturaDias ?? 0);
                })
                .catch(() => {});
        }

        function initAlertas() {
            const ul = document.getElementById('alertas-list');
            fetch('{{ route('dashboard.alertas-json') }}')
                .then(r => r.json())
                .then(items => {
                    ul.innerHTML = '';
                    if (!items.length) {
                        ul.innerHTML = '<li class="text-sm text-gray-500">Sin alertas</li>';
                        return;
                    }
                    items.forEach(it => {
                        const badge = it.coberturaDias <= 0 ? 'bg-red-100 text-red-700' : (it.coberturaDias < 3 ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-700');
                        const li = document.createElement('li');
                        li.className = 'p-2 rounded border flex items-center justify-between';
                        li.innerHTML = `<span class=\"text-sm\">${it.nombre}</span><span class=\"text-xs ${badge} px-2 py-1 rounded\">${it.coberturaDias} d</span>`;
                        ul.appendChild(li);
                    });
                })
                .catch(() => {});
        }

        function initVencimientos() {
            const tbody = document.getElementById('vencimientos-tbody');
            fetch('{{ route('dashboard.vencimientos-json') }}')
                .then(r => r.json())
                .then(rows => {
                    tbody.innerHTML = '';
                    if (!rows.length) {
                        tbody.innerHTML = '<tr><td class="p-2 text-gray-500" colspan="4">Sin datos</td></tr>';
                        return;
                    }
                    rows.forEach(rw => {
                        const tr = document.createElement('tr');
                        tr.innerHTML = `
                            <td class=\"p-2\">${rw.nombre}</td>
                            <td class=\"p-2\">${rw.lote ?? '-'} </td>
                            <td class=\"p-2 text-right\">${rw.stock ?? 0}</td>
                            <td class=\"p-2\">${rw.fechaVencimiento}</td>
                        `;
                        tbody.appendChild(tr);
                    });
                })
                .catch(() => {});
        }
    </script>
</x-app-layout>
