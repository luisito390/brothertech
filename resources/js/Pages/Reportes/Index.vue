<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head } from '@inertiajs/vue3'
import { computed, onMounted, ref } from 'vue'

const today = () => new Date().toISOString().slice(0, 10)

const from = ref('')
const to = ref('')

const loading = ref(false)
const errorMsg = ref('')

const kpis = ref({
  brands: 0,
  products: 0,
  services: 0,
  total_stock: 0,
})

const charts = ref({
  movements_by_month: [],
})

const tables = ref({
  top_stock_products: [],
  movements_by_product: [],
  top_viewed_products: [], // ✅ NUEVO
})

const loadData = async () => {
  loading.value = true
  errorMsg.value = ''

  try {
    const params = new URLSearchParams()
    if (from.value) params.set('from', from.value)
    if (to.value) params.set('to', to.value)

    const res = await fetch(route('reportes.data') + '?' + params.toString(), {
      headers: { Accept: 'application/json' },
    })

    if (!res.ok) {
      throw new Error('No se pudo cargar la data de reportes.')
    }

    const data = await res.json()

    kpis.value = data.kpis ?? kpis.value
    charts.value = data.charts ?? charts.value
    tables.value = {
      ...tables.value,
      ...(data.tables ?? {}),
    }

    // sincroniza filtros con defaults del backend si no hay valores aún
    if (!from.value && data.filters?.from) from.value = data.filters.from
    if (!to.value && data.filters?.to) to.value = data.filters.to
  } catch (e) {
    errorMsg.value = e?.message ?? 'Ocurrió un error cargando reportes.'
  } finally {
    loading.value = false
  }
}

const aplicarFiltros = () => loadData()

const limpiarFiltros = () => {
  from.value = ''
  to.value = ''
  loadData()
}

const formatCurrency = (value) =>
  new Intl.NumberFormat('es-BO', { style: 'currency', currency: 'BOB' }).format(Number(value || 0))

onMounted(() => {
  // por defecto: mes actual
  const now = new Date()
  const firstDay = new Date(now.getFullYear(), now.getMonth(), 1).toISOString().slice(0, 10)
  from.value = firstDay
  to.value = today()
  loadData()
})

const stockTotalLabel = computed(() => {
  const v = Number(kpis.value.total_stock || 0)
  return v.toLocaleString('es-BO')
})
</script>

<template>
  <Head title="Reportes" />

  <AuthenticatedLayout>
    <template #header>
      <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">
          Reportes del Catálogo
        </h2>

        <div class="flex gap-2">
          <button
            @click="aplicarFiltros"
            :disabled="loading"
            class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-slate-800 hover:bg-slate-700 dark:bg-slate-600 dark:hover:bg-slate-500 text-white font-semibold rounded-lg shadow-sm transition-colors disabled:opacity-60"
          >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M6 12h12M10 18h4" />
            </svg>
            Actualizar
          </button>

          <button
            @click="limpiarFiltros"
            :disabled="loading"
            class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-900 font-semibold rounded-lg shadow-sm transition-colors disabled:opacity-60"
          >
            Limpiar
          </button>
        </div>
      </div>
    </template>

    <div class="py-12">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
        <!-- Filtros -->
        <div class="bg-white dark:bg-slate-800 rounded-lg shadow-sm border border-gray-200 dark:border-slate-700 p-6">
          <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">
            Filtros por fecha (movimientos y visitas)
          </h3>

          <div class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
            <div>
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Desde</label>
              <input
                type="date"
                v-model="from"
                class="w-full rounded-md border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white shadow-sm focus:border-lime-500 focus:ring-lime-500"
              />
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Hasta</label>
              <input
                type="date"
                v-model="to"
                class="w-full rounded-md border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white shadow-sm focus:border-lime-500 focus:ring-lime-500"
              />
            </div>

            <div class="md:col-span-2">
              <div v-if="errorMsg" class="px-4 py-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm">
                {{ errorMsg }}
              </div>
              <div v-else class="text-sm text-gray-500 dark:text-gray-400">
                Consejo: el rango afecta <b>movimientos de inventario</b> y <b>visitas a productos</b>.
              </div>
            </div>
          </div>
        </div>

        <!-- KPIs -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
          <div class="bg-white dark:bg-slate-800 rounded-lg shadow-sm border border-gray-200 dark:border-slate-700 p-6">
            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Marcas registradas</p>
            <p class="text-3xl font-bold text-gray-900 dark:text-gray-100 mt-2">{{ kpis.brands }}</p>
          </div>

          <div class="bg-white dark:bg-slate-800 rounded-lg shadow-sm border border-gray-200 dark:border-slate-700 p-6">
            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Productos registrados</p>
            <p class="text-3xl font-bold text-gray-900 dark:text-gray-100 mt-2">{{ kpis.products }}</p>
          </div>

          <div class="bg-white dark:bg-slate-800 rounded-lg shadow-sm border border-gray-200 dark:border-slate-700 p-6">
            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Servicios registrados</p>
            <p class="text-3xl font-bold text-gray-900 dark:text-gray-100 mt-2">{{ kpis.services }}</p>
          </div>

          <div class="bg-white dark:bg-slate-800 rounded-lg shadow-sm border border-gray-200 dark:border-slate-700 p-6">
            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Stock total (actual)</p>
            <p class="text-3xl font-bold text-emerald-600 dark:text-emerald-400 mt-2">{{ stockTotalLabel }}</p>
          </div>
        </div>

        <!-- Loading -->
        <div
          v-if="loading"
          class="bg-white dark:bg-slate-800 rounded-lg shadow-sm border border-gray-200 dark:border-slate-700 p-6"
        >
          <p class="text-sm text-gray-600 dark:text-gray-300">Cargando reportes...</p>
        </div>

        <div v-else class="grid grid-cols-1 lg:grid-cols-2 gap-8">
          <!-- Top Stock -->
          <div class="bg-white dark:bg-slate-800 rounded-lg shadow-sm border border-gray-200 dark:border-slate-700 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-slate-700 bg-gray-50 dark:bg-slate-700/50">
              <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Top 10 productos con más stock</h3>
            </div>

            <div class="overflow-x-auto">
              <table class="min-w-full divide-y divide-gray-200 dark:divide-slate-700">
                <thead class="bg-gray-50 dark:bg-slate-700/50">
                  <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                      Producto
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                      Marca
                    </th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                      Stock
                    </th>
                  </tr>
                </thead>

                <tbody class="bg-white dark:bg-slate-800 divide-y divide-gray-200 dark:divide-slate-700">
                  <tr v-for="p in tables.top_stock_products" :key="p.id">
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                      {{ p.name }}
                      <div class="text-xs text-gray-500">Precio: {{ formatCurrency(p.price) }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                      {{ p.brand_slug }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100 text-right">
                      {{ Number(p.stock || 0).toLocaleString('es-BO') }}
                    </td>
                  </tr>

                  <tr v-if="(tables.top_stock_products || []).length === 0">
                    <td colspan="3" class="px-6 py-4 text-center text-sm text-gray-500 dark:text-gray-400">
                      No hay productos cargados aún.
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>

          <!-- ✅ NUEVO: Top vistos -->
          <div class="bg-white dark:bg-slate-800 rounded-lg shadow-sm border border-gray-200 dark:border-slate-700 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-slate-700 bg-gray-50 dark:bg-slate-700/50">
              <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                Top 10 productos más vistos (rango)
              </h3>
            </div>

            <div class="overflow-x-auto">
              <table class="min-w-full divide-y divide-gray-200 dark:divide-slate-700">
                <thead class="bg-gray-50 dark:bg-slate-700/50">
                  <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                      Producto
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                      Marca
                    </th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                      Vistas
                    </th>
                  </tr>
                </thead>

                <tbody class="bg-white dark:bg-slate-800 divide-y divide-gray-200 dark:divide-slate-700">
                  <tr v-for="row in tables.top_viewed_products" :key="row.product_id">
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                      {{ row.name }}
                      <div class="text-xs text-gray-500">
                        Precio: {{ formatCurrency(row.price) }} · Stock: {{ Number(row.stock || 0).toLocaleString('es-BO') }}
                      </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                      {{ row.brand_slug }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100 text-right">
                      {{ Number(row.views || 0).toLocaleString('es-BO') }}
                    </td>
                  </tr>

                  <tr v-if="(tables.top_viewed_products || []).length === 0">
                    <td colspan="3" class="px-6 py-4 text-center text-sm text-gray-500 dark:text-gray-400">
                      Aún no hay visitas registradas en este rango.
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>

          <!-- Movimientos por mes -->
          <div class="lg:col-span-2 bg-white dark:bg-slate-800 rounded-lg shadow-sm border border-gray-200 dark:border-slate-700 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-slate-700 bg-gray-50 dark:bg-slate-700/50">
              <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Movimientos por mes (rango)</h3>
            </div>

            <div class="overflow-x-auto">
              <table class="min-w-full divide-y divide-gray-200 dark:divide-slate-700">
                <thead class="bg-gray-50 dark:bg-slate-700/50">
                  <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                      Mes
                    </th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                      Entradas
                    </th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                      Salidas
                    </th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                      Neto
                    </th>
                  </tr>
                </thead>

                <tbody class="bg-white dark:bg-slate-800 divide-y divide-gray-200 dark:divide-slate-700">
                  <tr v-for="m in charts.movements_by_month" :key="m.month">
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">{{ m.month }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100 text-right">
                      {{ Number(m.in || 0).toLocaleString('es-BO') }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100 text-right">
                      {{ Number(m.out || 0).toLocaleString('es-BO') }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100 text-right">
                      {{ Number(m.net || 0).toLocaleString('es-BO') }}
                    </td>
                  </tr>

                  <tr v-if="(charts.movements_by_month || []).length === 0">
                    <td colspan="4" class="px-6 py-4 text-center text-sm text-gray-500 dark:text-gray-400">
                      No hay movimientos registrados en este rango.
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <!-- Movimientos por producto -->
        <div
          v-if="!loading"
          class="bg-white dark:bg-slate-800 rounded-lg shadow-sm border border-gray-200 dark:border-slate-700 overflow-hidden"
        >
          <div class="px-6 py-4 border-b border-gray-200 dark:border-slate-700 bg-gray-50 dark:bg-slate-700/50">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">
              Movimientos por producto (rango)
            </h3>
          </div>

          <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-slate-700">
              <thead class="bg-gray-50 dark:bg-slate-700/50">
                <tr>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                    Producto
                  </th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                    Marca
                  </th>
                  <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                    Entradas
                  </th>
                  <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                    Salidas
                  </th>
                  <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                    Neto
                  </th>
                  <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                    Stock actual
                  </th>
                </tr>
              </thead>

              <tbody class="bg-white dark:bg-slate-800 divide-y divide-gray-200 dark:divide-slate-700">
                <tr v-for="row in tables.movements_by_product" :key="row.product_id">
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                    {{ row.product }}
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                    {{ row.brand }}
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100 text-right">
                    {{ Number(row.in || 0).toLocaleString('es-BO') }}
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100 text-right">
                    {{ Number(row.out || 0).toLocaleString('es-BO') }}
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100 text-right">
                    {{ Number(row.net || 0).toLocaleString('es-BO') }}
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100 text-right">
                    {{ Number(row.stock_current || 0).toLocaleString('es-BO') }}
                  </td>
                </tr>

                <tr v-if="(tables.movements_by_product || []).length === 0">
                  <td colspan="6" class="px-6 py-4 text-center text-sm text-gray-500 dark:text-gray-400">
                    No hay movimientos por producto en este rango.
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

      </div>
    </div>
  </AuthenticatedLayout>
</template>