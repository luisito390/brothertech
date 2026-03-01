<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, Link, useForm } from '@inertiajs/vue3'

const props = defineProps({
  services: { type: Array, default: () => [] },
})

const destroyForm = useForm({})
function destroy(id) {
  if (!confirm('¿Eliminar este servicio?')) return
  destroyForm.delete(route('admin.catalog-services.destroy', id))
}
</script>

<template>
  <Head title="Catálogo · Servicios" />

  <AuthenticatedLayout>
    <template #header>
      <div class="flex items-center justify-between">
        <div>
          <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">
            Catálogo · Servicios
          </h2>
          <p class="text-sm text-gray-500 dark:text-gray-400">
            Crea, edita y elimina servicios (precio + descripción).
          </p>
        </div>

        <div class="flex gap-3">
          <Link :href="route('dashboard')"
                class="px-4 py-2 rounded-lg border border-gray-200 dark:border-slate-700 hover:bg-gray-50 dark:hover:bg-slate-800">
            ← Volver al Dashboard
          </Link>

          <Link :href="route('admin.catalog-services.create')"
                class="px-4 py-2 rounded-lg bg-lime-600 hover:bg-lime-700 text-white font-semibold">
            + NUEVO SERVICIO
          </Link>
        </div>
      </div>
    </template>

    <div class="py-8">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-gray-200 dark:border-slate-700 p-6">

          <div v-if="props.services.length === 0" class="text-gray-500 dark:text-gray-400">
            No hay servicios creados.
          </div>

          <table v-else class="w-full text-left">
            <thead>
              <tr class="text-sm text-gray-500 dark:text-gray-400">
                <th class="py-2">Servicio</th>
                <th class="py-2">Marca</th>
                <th class="py-2">Precio</th>
                <th class="py-2">Activo</th>
                <th class="py-2 text-right">Acciones</th>
              </tr>
            </thead>

            <tbody>
              <tr v-for="s in props.services" :key="s.id" class="border-t border-gray-100 dark:border-slate-700">
                <td class="py-3 font-medium text-gray-900 dark:text-gray-100">{{ s.name }}</td>
                <td class="py-3 text-gray-600 dark:text-gray-300">{{ s.brand_slug || '—' }}</td>
                <td class="py-3 text-gray-600 dark:text-gray-300">Bs {{ Number(s.price).toFixed(2) }}</td>
                <td class="py-3">
                  <span v-if="s.is_active" class="px-2 py-1 text-xs rounded bg-emerald-100 text-emerald-800">Sí</span>
                  <span v-else class="px-2 py-1 text-xs rounded bg-gray-100 text-gray-700">No</span>
                </td>
                <td class="py-3 text-right">
                  <Link :href="route('admin.catalog-services.edit', s.id)"
                        class="inline-flex px-3 py-2 rounded-lg bg-slate-900 text-white mr-2">
                    Editar
                  </Link>
                  <button @click="destroy(s.id)"
                          class="inline-flex px-3 py-2 rounded-lg bg-red-600 text-white">
                    Eliminar
                  </button>
                </td>
              </tr>
            </tbody>
          </table>

        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
