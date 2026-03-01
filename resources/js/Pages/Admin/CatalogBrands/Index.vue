<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, Link, router } from '@inertiajs/vue3'

defineProps({ brands: Array })

const destroyBrand = (id) => {
  if (!confirm('¿Eliminar esta marca?')) return
  router.delete(route('admin.catalog-brands.destroy', id))
}
</script>

<template>
  <Head title="Catálogo · Marcas" />

  <AuthenticatedLayout>
    <template #header>
      <div class="flex items-center justify-between">
        <div>
          <h2 class="font-semibold text-xl text-gray-800 leading-tight">Catálogo · Marcas</h2>
          <p class="text-sm text-gray-500 mt-1">Crea marcas (ZKTeco, MikroTik, etc.) y administra sus logos.</p>
        </div>

        <Link
          :href="route('dashboard')"
          class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition text-gray-700"
        >
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
          </svg>
          Volver al Dashboard
        </Link>


        <Link :href="route('admin.catalog-brands.create')"
          class="inline-flex items-center px-4 py-2 bg-lime-600 rounded-md text-white text-xs font-bold uppercase hover:bg-lime-700">
          + Nueva marca
        </Link>
      </div>
    </template>

    <div class="py-8">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white border rounded-xl overflow-hidden">
          <table class="w-full text-left">
            <thead class="bg-gray-50">
              <tr class="text-xs uppercase text-gray-500">
                <th class="p-4">Logo</th>
                <th class="p-4">Nombre</th>
                <th class="p-4">Slug</th>
                <th class="p-4">Activo</th>
                <th class="p-4 text-right">Acciones</th>
              </tr>
            </thead>

            <tbody>
              <tr v-for="b in brands" :key="b.id" class="border-t">
                <td class="p-4">
                  <img v-if="b.logo_path" :src="b.logo_path" class="h-10 w-24 object-contain bg-gray-50 rounded p-2" />
                  <span v-else class="text-gray-400 text-sm">Sin logo</span>
                </td>
                <td class="p-4 font-semibold">{{ b.name }}</td>
                <td class="p-4 text-gray-600">{{ b.slug }}</td>
                <td class="p-4">
                  <span class="px-2 py-1 rounded text-xs font-bold"
                    :class="b.is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-100 text-gray-500'">
                    {{ b.is_active ? 'Sí' : 'No' }}
                  </span>
                </td>
                <td class="p-4 text-right space-x-2">
                  <Link :href="route('admin.catalog-brands.edit', b.id)"
                    class="px-3 py-2 bg-slate-800 text-white rounded-md text-sm font-bold">
                    Editar
                  </Link>
                  <button @click="destroyBrand(b.id)"
                    class="px-3 py-2 bg-red-600 text-white rounded-md text-sm font-bold">
                    Eliminar
                  </button>
                </td>
              </tr>

              <tr v-if="!brands || brands.length === 0">
                <td colspan="5" class="p-6 text-center text-gray-500">No hay marcas creadas.</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
