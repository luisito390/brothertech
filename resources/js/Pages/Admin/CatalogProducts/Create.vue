<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
  brands: { type: Array, default: () => [] },
  initialBrand: { type: String, default: '' },
});

const form = useForm({
  brand_slug: props.initialBrand || '',
  name: '',
  description: '',
  price: 0,
  stock: 0,
  image: null,
  is_active: true,
});

const submit = () => {
  form.post(route('admin.catalog-products.store'));
};
</script>

<template>
  <Head title="Nuevo producto" />

  <AuthenticatedLayout>
    <template #header>
      <div class="flex items-center justify-between">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">
          Nuevo producto
        </h2>
        <Link :href="route('admin.catalog-products.index')" class="text-sm text-slate-600 hover:text-slate-900 dark:text-slate-300">
          ← Volver
        </Link>
      </div>
    </template>

    <div class="py-8">
      <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-slate-800 rounded-lg shadow-sm border border-gray-200 dark:border-slate-700 p-6">
          <form @submit.prevent="submit" class="space-y-5">

            <!-- BRAND SELECT -->
            <div>
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Marca</label>
              <select
                v-model="form.brand_slug"
                class="mt-1 w-full rounded-lg border-gray-300 dark:border-slate-600 dark:bg-slate-900 dark:text-white"
                required
              >
                <option value="" disabled>Seleccione una marca...</option>
                <option
                  v-for="b in props.brands"
                  :key="b.id"
                  :value="b.slug"
                >
                  {{ b.name }} ({{ b.slug }})
                </option>
              </select>
              <div v-if="form.errors.brand_slug" class="text-red-500 text-sm mt-1">
                {{ form.errors.brand_slug }}
              </div>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Nombre</label>
              <input v-model="form.name" type="text"
                class="mt-1 w-full rounded-lg border-gray-300 dark:border-slate-600 dark:bg-slate-900 dark:text-white" required />
              <div v-if="form.errors.name" class="text-red-500 text-sm mt-1">
                {{ form.errors.name }}
              </div>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Descripción</label>
              <textarea v-model="form.description"
                class="mt-1 w-full rounded-lg border-gray-300 dark:border-slate-600 dark:bg-slate-900 dark:text-white"
                rows="4" />
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Precio (Bs)</label>
                <input v-model.number="form.price" type="number" min="0" step="0.01"
                  class="mt-1 w-full rounded-lg border-gray-300 dark:border-slate-600 dark:bg-slate-900 dark:text-white" required />
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Stock</label>
                <input v-model.number="form.stock" type="number" min="0"
                  class="mt-1 w-full rounded-lg border-gray-300 dark:border-slate-600 dark:bg-slate-900 dark:text-white" required />
              </div>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">
                Imagen (jpg/png/webp)
              </label>
              <input type="file" accept="image/*"
                class="mt-1 block w-full text-sm text-gray-700 dark:text-gray-200"
                @change="e => form.image = e.target.files[0]" />
            </div>

            <div class="flex items-center gap-2">
              <input id="active" type="checkbox" v-model="form.is_active"
                class="rounded border-gray-300 dark:border-slate-600" />
              <label for="active" class="text-sm text-gray-700 dark:text-gray-200">Activo</label>
            </div>

            <button
              type="submit"
              class="w-full bg-lime-600 hover:bg-lime-700 text-white font-semibold py-3 rounded-lg"
              :disabled="form.processing"
            >
              Guardar
            </button>

          </form>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
