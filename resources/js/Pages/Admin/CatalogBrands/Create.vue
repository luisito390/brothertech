<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, Link, useForm } from '@inertiajs/vue3'

const form = useForm({
  name: '',
  description: '',
  is_active: true,
  logo: null,
  cover: null,
})

const submit = () => {
  form.post(route('admin.catalog-brands.store'), { forceFormData: true })
}
</script>

<template>
  <Head title="Nueva marca" />

  <AuthenticatedLayout>
    <template #header>
      <div class="flex items-center justify-between">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Nueva marca</h2>
        <Link :href="route('admin.catalog-brands.index')" class="text-sm font-bold text-slate-700 hover:underline">
          ← Volver
        </Link>
      </div>
    </template>

    <div class="py-8">
      <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white border rounded-xl p-6 space-y-4">
          <div>
            <label class="text-sm font-bold text-gray-700">Nombre</label>
            <input v-model="form.name" class="mt-1 w-full border rounded-lg p-3" placeholder="ZKTeco" />
            <p v-if="form.errors.name" class="text-red-600 text-sm mt-1">{{ form.errors.name }}</p>
          </div>

          <div>
            <label class="text-sm font-bold text-gray-700">Descripción</label>
            <textarea v-model="form.description" class="mt-1 w-full border rounded-lg p-3" rows="4" />
          </div>

          <div>
            <label class="text-sm font-bold text-gray-700">Logo (jpg/png/webp)</label>
            <input type="file" class="mt-1 w-full" @change="e => form.logo = e.target.files[0]" />
            <p v-if="form.errors.logo" class="text-red-600 text-sm mt-1">{{ form.errors.logo }}</p>
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
              Portada (cover) (jpg/png/webp)
            </label>
            <input
              type="file"
              accept="image/png,image/jpeg,image/webp"
              @change="e => form.cover = e.target.files[0]"
              class="block w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 cursor-pointer"
            />
            <p class="text-xs text-gray-500 mt-1">
              Esta imagen se verá grande en el catálogo público.
            </p>
          </div>


          <label class="inline-flex items-center gap-2">
            <input type="checkbox" v-model="form.is_active" />
            <span class="text-sm">Activo</span>
          </label>

          <button @click="submit" :disabled="form.processing"
            class="w-full py-3 bg-lime-600 text-white font-black rounded-lg hover:bg-lime-700 transition">
            Guardar
          </button>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
