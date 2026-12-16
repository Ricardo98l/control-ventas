<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-extrabold text-2xl text-slate-800 leading-tight tracking-tight flex items-center gap-2">
                <svg class="w-6 h-6 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                {{ __('Estadísticas e Historial') }}
            </h2>
            <a href="{{ route('dashboard') }}" class="text-sm font-bold text-slate-500 hover:text-indigo-600 transition-colors">← Volver al Sistema</a>
        </div>
    </x-slot>

    <div class="py-8 bg-slate-50">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="p-4 rounded-xl bg-emerald-100 border border-emerald-300 text-emerald-900 font-semibold text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="p-4 rounded-xl bg-rose-100 border border-rose-300 text-rose-900 text-sm">
                    <ul class="list-disc list-inside font-medium">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- SECCIÓN DE GRÁFICOS -->
            <div class="flex flex-col md:flex-row gap-6">

                <!-- Gráfico de Barras: Últimos 7 Días -->
                <div class="bg-white rounded-2xl shadow-lg border border-slate-100 p-6 w-full md:w-2/3">
                    <h3 class="text-lg font-bold text-slate-800 mb-4">Volumen de Cargas (Últimos 7 Días)</h3>
                    <div class="relative h-64 w-full">
                        <canvas id="barChart"></canvas>
                    </div>
                </div>

                <!-- Gráfico de Dona: Porcentaje por Canal -->
                <div class="bg-white rounded-2xl shadow-lg border border-slate-100 p-6 w-full md:w-1/3">
                    <h3 class="text-lg font-bold text-slate-800 mb-4">Distribución por Ruta (Este Mes)</h3>
                    <div class="relative h-64 w-full flex justify-center">
                        <canvas id="doughnutChart"></canvas>
                    </div>
                </div>

            </div>

            <!-- SECCIÓN DEL HISTORIAL COMPLETO -->
            <div class="bg-white rounded-2xl shadow-lg border border-slate-100 p-6">

                <h3 class="text-xl font-extrabold text-slate-800 mb-4 flex items-center gap-2">
                    <svg class="w-6 h-6 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Historial Completo de Cargas
                </h3>

                <!-- FILA ÚNICA: BUSCADOR A LA IZQUIERDA + BOTÓN FILTRO (SOLO ÍCONO) A LA DERECHA -->
                <div class="relative mb-5 flex items-center justify-between gap-3">

                    <!-- Buscador izquierdo -->
                    <form method="GET" action="{{ route('reports.index') }}" class="flex items-center gap-1.5 shrink-0">
                        @if(request('channel_id'))
                            <input type="hidden" name="channel_id" value="{{ request('channel_id') }}">
                        @endif
                        @if(request('fecha_desde'))
                            <input type="hidden" name="fecha_desde" value="{{ request('fecha_desde') }}">
                        @endif
                        @if(request('fecha_hasta'))
                            <input type="hidden" name="fecha_hasta" value="{{ request('fecha_hasta') }}">
                        @endif
                        @if(request('orden'))
                            <input type="hidden" name="orden" value="{{ request('orden') }}">
                        @endif

                        <input type="text"
                               name="buscar"
                               value="{{ request('buscar') }}"
                               placeholder="Buscar..."
                               class="w-44 sm:w-56 rounded-lg border-slate-300 bg-white text-xs text-slate-700 py-1.5 px-2.5 focus:border-indigo-500 focus:ring-indigo-500">
                        <button type="submit"
                                title="Buscar"
                                class="shrink-0 px-3 py-1.5 rounded-lg bg-slate-800 text-white hover:bg-slate-700 text-xs font-semibold transition-colors">
                            Buscar
                        </button>
                    </form>

                    <!-- Botón Filtro (solo ícono) a la derecha -->
                    <div class="flex items-center gap-2 shrink-0">
                        @if(request()->anyFilled(['buscar', 'channel_id', 'fecha_desde', 'fecha_hasta']) || (request('orden') && request('orden') !== 'fecha_desc'))
                            <a href="{{ route('reports.index') }}"
                               class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-semibold transition-colors">
                                Limpiar
                            </a>
                        @endif

                        <button type="button"
                                onclick="togglePopoverFiltro()"
                                title="Filtros"
                                aria-label="Filtros"
                                class="inline-flex items-center justify-center p-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 transition-colors">
                            <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
                        </button>
                    </div>

                    <!-- MENÚ FLOTANTE SUPERPUESTO DE FILTROS -->
                    <div id="popoverFiltro"
                         class="hidden absolute right-0 top-full mt-2 w-80 bg-white rounded-xl shadow-xl border border-slate-200 p-4 z-30">
                        <form method="GET" action="{{ route('reports.index') }}" class="space-y-3">
                            @if(request('buscar'))
                                <input type="hidden" name="buscar" value="{{ request('buscar') }}">
                            @endif

                            <div>
                                <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Ruta / Canal</label>
                                <select name="channel_id" class="w-full rounded-lg border-slate-300 text-xs text-slate-700 py-1.5 px-2.5 focus:border-indigo-500 focus:ring-indigo-500">
                                    <option value="">Todas las rutas</option>
                                    @foreach($channels as $channel)
                                        <option value="{{ $channel->id }}" {{ request('channel_id') == $channel->id ? 'selected' : '' }}>
                                            {{ $channel->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Desde</label>
                                    <input type="date"
                                           name="fecha_desde"
                                           value="{{ request('fecha_desde') }}"
                                           class="w-full rounded-lg border-slate-300 text-xs text-slate-700 py-1.5 px-2 focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Hasta</label>
                                    <input type="date"
                                           name="fecha_hasta"
                                           value="{{ request('fecha_hasta') }}"
                                           class="w-full rounded-lg border-slate-300 text-xs text-slate-700 py-1.5 px-2 focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                            </div>

                            <div>
                                <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Ordenar por</label>
                                <select name="orden" class="w-full rounded-lg border-slate-300 text-xs text-slate-700 py-1.5 px-2.5 focus:border-indigo-500 focus:ring-indigo-500">
                                    <option value="fecha_desc" {{ request('orden', 'fecha_desc') == 'fecha_desc' ? 'selected' : '' }}>Fecha: Mayor a menor</option>
                                    <option value="fecha_asc" {{ request('orden') == 'fecha_asc' ? 'selected' : '' }}>Fecha: Menor a mayor</option>
                                    <option value="cantidad_desc" {{ request('orden') == 'cantidad_desc' ? 'selected' : '' }}>Cantidad: Mayor a menor</option>
                                    <option value="cantidad_asc" {{ request('orden') == 'cantidad_asc' ? 'selected' : '' }}>Cantidad: Menor a mayor</option>
                                    <option value="ruta_asc" {{ request('orden') == 'ruta_asc' ? 'selected' : '' }}>Ruta: A - Z</option>
                                    <option value="ruta_desc" {{ request('orden') == 'ruta_desc' ? 'selected' : '' }}>Ruta: Z - A</option>
                                </select>
                            </div>

                            <div class="flex justify-end gap-2 pt-2 border-t border-slate-100">
                                <button type="button"
                                        onclick="togglePopoverFiltro()"
                                        class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-semibold">
                                    Cerrar
                                </button>
                                <button type="submit"
                                        class="px-3.5 py-1.5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold">
                                    Aplicar
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
<br>
                <div class="overflow-x-auto rounded-xl border border-slate-200">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-800 text-white">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider">Fecha</th>
                                <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider">Ruta / Canal</th>
                                <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider">Producto</th>
                                <th class="px-6 py-3 text-center text-xs font-bold uppercase tracking-wider">Cantidad</th>
                                <th class="px-6 py-3 text-right text-xs font-bold uppercase tracking-wider">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-slate-200">
                            @forelse($allSales as $sale)
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <td class="px-6 py-3 whitespace-nowrap text-sm font-semibold text-slate-900">{{ \Carbon\Carbon::parse($sale->sale_date)->format('d/m/Y') }}</td>
                                    <td class="px-6 py-3 whitespace-nowrap text-sm font-bold text-indigo-700">{{ $sale->channel->name }}</td>
                                    <td class="px-6 py-3 whitespace-nowrap text-sm font-bold text-slate-700">{{ $sale->product->name }} <span class="text-slate-400 font-normal">{{ $sale->product->size }}</span></td>
                                    <td class="px-6 py-3 whitespace-nowrap text-center">
                                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">{{ $sale->quantity }} Cajas</span>
                                    </td>
                                    <td class="px-6 py-3 whitespace-nowrap text-right text-sm font-medium">
                                        <div class="inline-flex items-center justify-end gap-2">
                                            <button type="button"
                                                    onclick="openEditSaleModal(this)"
                                                    data-url="{{ route('sales.update', $sale->id) }}"
                                                    data-date="{{ \Carbon\Carbon::parse($sale->sale_date)->format('Y-m-d') }}"
                                                    data-channel-id="{{ $sale->channel_id }}"
                                                    data-product-id="{{ $sale->product_id }}"
                                                    data-quantity="{{ $sale->quantity }}"
                                                    class="inline-flex items-center px-3 py-1.5 rounded-lg bg-amber-100 text-amber-800 hover:bg-amber-200 font-bold text-xs transition-colors">
                                                Editar
                                            </button>

                                            <form action="{{ route('sales.destroy', $sale->id) }}" method="POST" class="m-0 inline" onsubmit="return confirm('¿Eliminar este registro de carga?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="inline-flex items-center px-3 py-1.5 rounded-lg bg-rose-100 text-rose-800 hover:bg-rose-200 font-bold text-xs transition-colors">
                                                    Eliminar
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-8 text-center text-slate-500 font-medium">No hay registros en el historial.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Paginación Nativa de Laravel (ya viene estilizada con Tailwind) -->
                <div class="mt-6">
                    {{ $allSales->links() }}
                </div>

            </div>

        </div>
    </div>

    <!-- MODAL EDITAR CARGA -->
    <div id="editSaleModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 p-4">
        <div class="bg-white rounded-2xl shadow-2xl border border-slate-200 w-full max-w-lg overflow-hidden">
            <div class="flex items-center justify-between px-6 py-4 bg-slate-800 text-white">
                <h4 class="font-bold text-lg">Editar Registro de Carga</h4>
                <button type="button" onclick="closeEditSaleModal()" class="text-slate-300 hover:text-white text-xl leading-none">&times;</button>
            </div>

            <form id="editSaleForm" method="POST" class="p-6 space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1">Fecha</label>
                    <input type="date" name="sale_date" id="edit_sale_date" required
                           class="w-full rounded-xl border-slate-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                </div>

                @if(isset($channels))
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">Ruta / Canal</label>
                        <select name="channel_id" id="edit_channel_id" required
                                class="w-full rounded-xl border-slate-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                            @foreach($channels as $channel)
                                <option value="{{ $channel->id }}">{{ $channel->name }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif

                @if(isset($products))
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">Producto</label>
                        <select name="product_id" id="edit_product_id" required
                                class="w-full rounded-xl border-slate-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                            @foreach($products as $product)
                                <option value="{{ $product->id }}">{{ $product->name }} ({{ $product->size }})</option>
                            @endforeach
                        </select>
                    </div>
                @endif

                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1">Cantidad (Cajas)</label>
                    <input type="number" name="quantity" id="edit_quantity" min="1" required
                           class="w-full rounded-xl border-slate-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                </div>

                <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
                    <button type="button" onclick="closeEditSaleModal()"
                            class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 hover:bg-slate-200 font-bold text-sm">
                        Cancelar
                    </button>
                    <button type="submit"
                            class="px-4 py-2 rounded-xl bg-indigo-600 text-white hover:bg-indigo-700 font-bold text-sm">
                        Guardar Cambios
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Script de Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        function togglePopoverFiltro() {
            const pop = document.getElementById('popoverFiltro');
            pop.classList.toggle('hidden');
        }

        function openEditSaleModal(button) {
            const modal = document.getElementById('editSaleModal');
            const form = document.getElementById('editSaleForm');

            form.action = button.dataset.url;
            document.getElementById('edit_sale_date').value = button.dataset.date;
            document.getElementById('edit_quantity').value = button.dataset.quantity;

            const channelSelect = document.getElementById('edit_channel_id');
            if (channelSelect && button.dataset.channelId) {
                channelSelect.value = button.dataset.channelId;
            }

            const productSelect = document.getElementById('edit_product_id');
            if (productSelect && button.dataset.productId) {
                productSelect.value = button.dataset.productId;
            }

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeEditSaleModal() {
            const modal = document.getElementById('editSaleModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        document.addEventListener('DOMContentLoaded', function() {
            // Gráfico de Barras
            const barCtx = document.getElementById('barChart').getContext('2d');
            new Chart(barCtx, {
                type: 'bar',
                data: {
                    labels: {!! json_encode($diasFormateados) !!},
                    datasets: [{
                        label: 'Cajas Físicas Movidas',
                        data: {!! json_encode($totalesPorDia) !!},
                        backgroundColor: '#6366f1', // Indigo-500
                        borderRadius: 6,
                        barThickness: 20
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: { y: { beginAtZero: true, grid: { borderDash: [4, 4] } } }
                }
            });

            // Gráfico de Dona
            const donutCtx = document.getElementById('doughnutChart').getContext('2d');
            new Chart(donutCtx, {
                type: 'doughnut',
                data: {
                    labels: {!! json_encode($nombresCanales) !!},
                    datasets: [{
                        data: {!! json_encode($totalesPorCanal) !!},
                        backgroundColor: ['#10b981', '#6366f1', '#f59e0b', '#ef4444', '#8b5cf6', '#06b6d4'],
                        borderWidth: 0,
                        hoverOffset: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { position: 'bottom' } },
                    cutout: '70%'
                }
            });
        });
    </script>
</x-app-layout>