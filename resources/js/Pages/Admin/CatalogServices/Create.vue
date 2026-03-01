<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, Link, useForm } from '@inertiajs/vue3'

const props = defineProps({
  brands: { type: Array, default: () => [] }, // [{id,name,slug,is_active}]
})

const form = useForm({
  brand_slug: '',      // opcional (puede ser '')
  name: '',
  description: '',
  price: 0,
  is_active: true,
})

const submit = () => {
  form.post(route('admin.catalog-services.store'), {
    preserveScroll: true,
  })
}
</script>

<template>
  <Head title="Nuevo servicio" />

  <AuthenticatedLayout>
    <template #header>
      <div class="flex items-center justify-between">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">
          Catálogo · Servicios · Nuevo
        </h2>

        <div class="flex items-center gap-3">
          <Link
            :href="route('dashboard')"
            class="inline-flex items-center gap-2 px-4 py-2 rounded-lg border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 hover:bg-gray-50 dark:hover:bg-slate-700 transition"
          >
            ← Dashboard
          </Link>

          <Link
            :href="route('admin.catalog-services.index')"
            class="inline-flex items-center gap-2 px-4 py-2 rounded-lg border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 hover:bg-gray-50 dark:hover:bg-slate-700 transition"
          >
            ← Volver
          </Link>
        </div>
      </div>
    </template>

    <div class="py-8">
      <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-gray-200 dark:border-slate-700 overflow-hidden">

          <!-- Top bar -->
          <div class="p-6 border-b border-gray-200 dark:border-slate-700">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Nuevo servicio</h3>
            <p class="text-sm text-gray-600 dark:text-gray-300 mt-1">
              Crea un servicio (instalación, mantenimiento, etc.) con precio y estado.
            </p>
          </div>

          <!-- Form -->
          <form @submit.prevent="submit" class="p-6 space-y-6">
            <!-- Brand -->
            <div>
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">
                Marca (opcional)
              </label>

              <select
                v-model="form.brand_slug"
                class="mt-2 w-full rounded-lg border-gray-300 dark:border-slate-600 dark:bg-slate-900 dark:text-white focus:ring-0 focus:border-lime-500"
              >
                <option value="">— Sin marca —</option>
                <option
                  v-for="b in props.brands"
                  :key="b.id"
                  :value="b.slug"
                >
                  {{ b.name }} ({{ b.slug }})
                </option>
              </select>

              <p class="text-xs text-gray-500 dark:text-gray-400 mt-2">
                Si eliges una marca, el cliente verá el servicio asociado a esa marca.
              </p>

              <p v-if="form.errors.brand_slug" class="text-sm text-red-600 mt-2">
                {{ form.errors.brand_slug }}
              </p>
            </div>

            <!-- Name -->
            <div>
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">
                Nombre del servicio
              </label>
              <input
                v-model="form.name"
                type="text"
                placeholder="Ej: Instalación de cámaras Dahua"
                class="mt-2 w-full rounded-lg border-gray-300 dark:border-slate-600 dark:bg-slate-900 dark:text-white focus:ring-0 focus:border-lime-500"
              />
              <p v-if="form.errors.name" class="text-sm text-red-600 mt-2">
                {{ form.errors.name }}
              </p>
            </div>

            <!-- Description -->
            <div>
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">
                Descripción (opcional)
              </label>
              <textarea
                v-model="form.description"
                rows="4"
                placeholder="Incluye qué cubre el servicio, alcance, etc."
                class="mt-2 w-full rounded-lg border-gray-300 dark:border-slate-600 dark:bg-slate-900 dark:text-white focus:ring-0 focus:border-lime-500"
              ></textarea>
              <p v-if="form.errors.description" class="text-sm text-red-600 mt-2">
                {{ form.errors.description }}
              </p>
            </div>

            <!-- Price + Active -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
              <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">
                  Precio (Bs)
                </label>
                <input
                  v-model="form.price"
                  type="number"
                  step="0.01"
                  min="0"
                  class="mt-2 w-full rounded-lg border-gray-300 dark:border-slate-600 dark:bg-slate-900 dark:text-white focus:ring-0 focus:border-lime-500"
                />
                <p v-if="form.errors.price" class="text-sm text-red-600 mt-2">
                  {{ form.errors.price }}
                </p>
              </div>

              <div class="flex items-center gap-3 md:pt-7">
                <input
                  id="is_active"
                  v-model="form.is_active"
                  type="checkbox"
                  class="rounded border-gray-300 dark:border-slate-600"
                />
                <label for="is_active" class="text-sm font-medium text-gray-700 dark:text-gray-200">
                  Activo
                </label>
                <p v-if="form.errors.is_active" class="text-sm text-red-600 mt-2">
                  {{ form.errors.is_active }}
                </p>
              </div>
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-end gap-3 pt-2">
              <Link
                :href="route('admin.catalog-services.index')"
                class="px-4 py-2 rounded-lg border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-900 hover:bg-gray-50 dark:hover:bg-slate-800 transition"
              >
                Cancelar
              </Link>

              <button
                type="submit"
                :disabled="form.processing"
                class="px-5 py-2 rounded-lg bg-lime-600 hover:bg-lime-700 text-white font-semibold transition disabled:opacity-60"
              >
                Guardar
              </button>
            </div>
          </form>

        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
