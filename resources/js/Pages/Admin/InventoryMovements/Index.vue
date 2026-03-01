<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, useForm } from '@inertiajs/vue3'

const props = defineProps({
  products: Array,
  movements: Array,
})

const form = useForm({
  catalog_product_id: '',
  type: 'in',
  qty: 1,
  occurred_at: '',
  note: '',
})

const submit = () => {
  form.post(route('admin.inventory-movements.store'), {
    preserveScroll: true,
    onSuccess: () => {
      form.reset('qty', 'note', 'occurred_at')
      form.type = 'in'
    },
  })
}

const typeLabel = (t) => {
  if (t === 'in') return 'Entrada'
  if (t === 'out') return 'Salida'
  return 'Ajuste'
}

const formatDateTime = (s) => {
  if (!s) return ''
  const d = new Date(s.replace(' ', 'T'))
  return d.toLocaleString('es-BO')
}
</script>

<template>
  <Head title="Movimientos de Inventario" />

  <AuthenticatedLayout>
    <template #header>
      <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">
          Movimientos de Inventario
        </h2>
        <p class="text-sm text-gray-500 dark:text-gray-400">
          Entradas / salidas / ajuste de stock
        </p>
      </div>
    </template>

    <div class="py-12">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

        <!-- Formulario -->
        <div class="bg-white dark:bg-slate-800 rounded-lg shadow-sm border border-gray-200 dark:border-slate-700 p-6">
          <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">
            Registrar movimiento
          </h3>

          <div class="grid grid-cols-1 md:grid-cols-6 gap-4 items-end">
            <div class="md:col-span-2">
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Producto</label>
              <select v-model="form.catalog_product_id"
                class="w-full rounded-md border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white shadow-sm focus:border-lime-500 focus:ring-lime-500">
                <option value="" disabled>Selecciona un producto</option>
                <option v-for="p in props.products" :key="p.id" :value="p.id">
                  {{ p.name }} ({{ p.brand_slug }}) — stock: {{ p.stock }}
                </option>
              </select>
              <p v-if="form.errors.catalog_product_id" class="text-red-600 text-sm mt-1">
                {{ form.errors.catalog_product_id }}
              </p>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Tipo</label>
              <select v-model="form.type"
                class="w-full rounded-md border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white shadow-sm focus:border-lime-500 focus:ring-lime-500">
                <option value="in">Entrada</option>
                <option value="out">Salida</option>
                <option value="adjust">Ajuste (nuevo stock)</option>
              </select>
              <p v-if="form.errors.type" class="text-red-600 text-sm mt-1">{{ form.errors.type }}</p>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                Cantidad
              </label>
              <input type="number" min="1" v-model.number="form.qty"
                class="w-full rounded-md border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white shadow-sm focus:border-lime-500 focus:ring-lime-500" />
              <p v-if="form.errors.qty" class="text-red-600 text-sm mt-1">{{ form.errors.qty }}</p>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Fecha (opcional)</label>
              <input type="datetime-local" v-model="form.occurred_at"
                class="w-full rounded-md border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white shadow-sm focus:border-lime-500 focus:ring-lime-500" />
              <p v-if="form.errors.occurred_at" class="text-red-600 text-sm mt-1">{{ form.errors.occurred_at }}</p>
            </div>

            <div class="md:col-span-6">
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nota (opcional)</label>
              <input v-model="form.note"
                class="w-full rounded-md border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white shadow-sm focus:border-lime-500 focus:ring-lime-500" />
              <p v-if="form.errors.note" class="text-red-600 text-sm mt-1">{{ form.errors.note }}</p>
            </div>

            <div class="md:col-span-6">
              <button @click="submit" :disabled="form.processing || !form.catalog_product_id"
                class="w-full md:w-auto px-6 py-2 bg-lime-600 hover:bg-lime-700 text-white font-semibold rounded-lg shadow-sm transition-colors disabled:opacity-60">
                Guardar movimiento
              </button>
            </div>
          </div>
        </div>

        <!-- Tabla movimientos -->
        <div class="bg-white dark:bg-slate-800 rounded-lg shadow-sm border border-gray-200 dark:border-slate-700 overflow-hidden">
          <div class="px-6 py-4 border-b border-gray-200 dark:border-slate-700 bg-gray-50 dark:bg-slate-700/50">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">
              Últimos movimientos (50)
            </h3>
          </div>

          <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-slate-700">
              <thead class="bg-gray-50 dark:bg-slate-700/50">
                <tr>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                    Fecha
                  </th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                    Producto
                  </th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                    Tipo
                  </th>
                  <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                    Cantidad
                  </th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                    Nota
                  </th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                    Usuario
                  </th>
                </tr>
              </thead>

              <tbody class="bg-white dark:bg-slate-800 divide-y divide-gray-200 dark:divide-slate-700">
                <tr v-for="m in props.movements" :key="m.id">
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                    {{ formatDateTime(m.occurred_at) }}
                  </td>

                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                    {{ m.product?.name || '-' }}
                    <div class="text-xs text-gray-500">{{ m.product?.brand_slug || '' }}</div>
                  </td>

                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                    {{ typeLabel(m.type) }}
                  </td>

                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100 text-right">
                    {{ Number(m.qty || 0).toLocaleString('es-BO') }}
                  </td>

                  <td class="px-6 py-4 text-sm text-gray-900 dark:text-gray-100">
                    {{ m.note || '-' }}
                  </td>

                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                    {{ m.user?.nombre || '-' }}
                    <div class="text-xs text-gray-500">{{ m.user?.email || '' }}</div>
                  </td>
                </tr>

                <tr v-if="(props.movements || []).length === 0">
                  <td colspan="6" class="px-6 py-6 text-center text-sm text-gray-500 dark:text-gray-400">
                    No hay movimientos registrados.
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