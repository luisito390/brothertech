<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, Link, useForm } from '@inertiajs/vue3'

const props = defineProps({
  product: { type: Object, required: true },
  brands: { type: Array, default: () => [] },
})

const form = useForm({
  brand_slug: props.product.brand_slug ?? '',
  name: props.product.name ?? '',
  description: props.product.description ?? '',
  price: props.product.price ?? 0,
  stock: props.product.stock ?? 0,
  image: null,
  is_active: !!props.product.is_active,
})

const submit = () => {
  // IMPORTANTE: mandamos POST pero con _method=PUT
  form
    .transform((data) => ({
      ...data,
      _method: 'PUT',
      // por si tu checkbox manda true/false, lo convertimos a 1/0
      is_active: data.is_active ? 1 : 0,
    }))
    .post(route('admin.catalog-products.update', props.product.id), {
      forceFormData: true,
      preserveScroll: true,
    })
}
</script>

<template>
  <Head title="Editar producto" />

  <AuthenticatedLayout>
    <template #header>
      <div class="flex items-center justify-between">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">
          Editar producto
        </h2>

        <Link
          :href="route('admin.catalog-products.index')"
          class="text-sm text-slate-600 hover:text-slate-900 dark:text-slate-300"
        >
          ← Volver
        </Link>
      </div>
    </template>

    <div class="py-8">
      <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-slate-800 rounded-lg shadow-sm border border-gray-200 dark:border-slate-700 p-6">
          <form @submit.prevent="submit" class="space-y-5">
            <!-- Marca -->
            <div>
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Marca</label>

              <select
                v-model="form.brand_slug"
                class="mt-1 w-full rounded-lg border-gray-300 dark:border-slate-600 dark:bg-slate-900 dark:text-white"
                required
              >
                <option value="" disabled>Seleccione una marca...</option>
                <option v-for="b in brands" :key="b.id" :value="b.slug">
                  {{ b.name }} ({{ b.slug }})
                </option>
              </select>

              <div v-if="form.errors.brand_slug" class="text-red-500 text-sm mt-1">
                {{ form.errors.brand_slug }}
              </div>
            </div>

            <!-- Nombre -->
            <div>
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Nombre</label>

              <input
                v-model="form.name"
                type="text"
                class="mt-1 w-full rounded-lg border-gray-300 dark:border-slate-600 dark:bg-slate-900 dark:text-white"
                required
              />

              <div v-if="form.errors.name" class="text-red-500 text-sm mt-1">
                {{ form.errors.name }}
              </div>
            </div>

            <!-- Descripción -->
            <div>
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Descripción</label>

              <textarea
                v-model="form.description"
                class="mt-1 w-full rounded-lg border-gray-300 dark:border-slate-600 dark:bg-slate-900 dark:text-white"
                rows="5"
              ></textarea>

              <div v-if="form.errors.description" class="text-red-500 text-sm mt-1">
                {{ form.errors.description }}
              </div>
            </div>

            <!-- Precio / Stock -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Precio (Bs)</label>

                <input
                  v-model.number="form.price"
                  type="number"
                  min="0"
                  step="0.01"
                  class="mt-1 w-full rounded-lg border-gray-300 dark:border-slate-600 dark:bg-slate-900 dark:text-white"
                  required
                />

                <div v-if="form.errors.price" class="text-red-500 text-sm mt-1">
                  {{ form.errors.price }}
                </div>
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Stock</label>

                <input
                  v-model.number="form.stock"
                  type="number"
                  min="0"
                  step="1"
                  class="mt-1 w-full rounded-lg border-gray-300 dark:border-slate-600 dark:bg-slate-900 dark:text-white"
                  required
                />

                <div v-if="form.errors.stock" class="text-red-500 text-sm mt-1">
                  {{ form.errors.stock }}
                </div>
              </div>
            </div>

            <!-- Imagen actual -->
            <div v-if="product.image_path" class="rounded-lg border border-slate-700/60 p-3 bg-slate-900/30">
              <p class="text-sm text-gray-300 mb-2">Imagen actual:</p>
              <img
                :src="product.image_path"
                :alt="product.name"
                class="w-full max-h-56 object-contain rounded-lg bg-slate-950"
              />
            </div>

            <!-- Cambiar imagen -->
            <div>
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">
                Cambiar imagen (opcional)
              </label>

              <input
                type="file"
                accept="image/*"
                class="mt-1 block w-full text-sm text-gray-700 dark:text-gray-200"
                @change="(e) => (form.image = e.target.files?.[0] ?? null)"
              />

              <div v-if="form.errors.image" class="text-red-500 text-sm mt-1">
                {{ form.errors.image }}
              </div>
            </div>

            <!-- Activo -->
            <div class="flex items-center gap-2">
              <input
                id="active"
                type="checkbox"
                v-model="form.is_active"
                class="rounded border-gray-300 dark:border-slate-600"
              />
              <label for="active" class="text-sm text-gray-700 dark:text-gray-200">Activo</label>

              <div v-if="form.errors.is_active" class="text-red-500 text-sm mt-1">
                {{ form.errors.is_active }}
              </div>
            </div>

            <!-- Guardar -->
            <button
              type="submit"
              class="w-full bg-slate-900 hover:bg-slate-800 text-white font-semibold py-3 rounded-lg disabled:opacity-60"
              :disabled="form.processing"
            >
              Guardar cambios
            </button>
          </form>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>