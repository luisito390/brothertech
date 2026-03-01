<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, Link, useForm } from '@inertiajs/vue3'

const props = defineProps({ brand: Object })

const form = useForm({
  name: props.brand.name ?? '',
  description: props.brand.description ?? '',
  is_active: !!props.brand.is_active,
  logo: null,
  cover: null,
})

const submit = () => {
  form
    .transform((data) => ({
      ...data,
      _method: 'put', // <- IMPORTANTE: va en el BODY, no en options
    }))
    .post(route('admin.catalog-brands.update', props.brand.id), {
      forceFormData: true,
      preserveScroll: true,
    })
}
</script>

<template>
  <Head title="Editar marca" />

  <AuthenticatedLayout>
    <template #header>
      <div class="flex items-center justify-between">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Editar marca</h2>
        <Link :href="route('admin.catalog-brands.index')" class="text-sm font-bold text-slate-700 hover:underline">
          ← Volver
        </Link>
      </div>
    </template>

    <div class="py-8">
      <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
        <form @submit.prevent="submit" class="bg-white border rounded-xl p-6 space-y-4">
          <div v-if="props.brand.logo_path" class="bg-gray-50 border rounded-lg p-3">
            <p class="text-xs text-gray-500 mb-2">Logo actual</p>
            <img :src="props.brand.logo_path" class="h-12 object-contain" />
          </div>

          <div>
            <label class="text-sm font-bold text-gray-700">Nombre</label>
            <input v-model="form.name" class="mt-1 w-full border rounded-lg p-3" />
            <p v-if="form.errors.name" class="text-red-600 text-sm mt-1">{{ form.errors.name }}</p>
          </div>

          <div>
            <label class="text-sm font-bold text-gray-700">Descripción</label>
            <textarea v-model="form.description" class="mt-1 w-full border rounded-lg p-3" rows="4" />
            <p v-if="form.errors.description" class="text-red-600 text-sm mt-1">{{ form.errors.description }}</p>
          </div>

          <div>
            <label class="text-sm font-bold text-gray-700">Cambiar logo</label>
            <input
              type="file"
              accept="image/png,image/jpeg,image/webp"
              class="mt-1 w-full"
              @change="e => (form.logo = e.target.files?.[0] ?? null)"
            />
            <p v-if="form.errors.logo" class="text-red-600 text-sm mt-1">{{ form.errors.logo }}</p>
          </div>

          <div class="space-y-2">
            <label class="block text-sm font-medium text-gray-700">
              Portada (cover)
            </label>

            <div v-if="props.brand.cover_path" class="rounded-lg overflow-hidden border border-gray-200">
              <img :src="props.brand.cover_path" class="w-full h-40 object-cover" alt="Cover actual" />
            </div>

            <input
              type="file"
              accept="image/png,image/jpeg,image/webp"
              @change="e => (form.cover = e.target.files?.[0] ?? null)"
              class="block w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 cursor-pointer"
            />

            <p v-if="form.errors.cover" class="text-red-600 text-sm mt-1">{{ form.errors.cover }}</p>
          </div>

          <label class="inline-flex items-center gap-2">
            <input type="checkbox" v-model="form.is_active" />
            <span class="text-sm">Activo</span>
          </label>

          <button
            type="submit"
            :disabled="form.processing"
            class="w-full py-3 bg-lime-600 text-white font-black rounded-lg hover:bg-lime-700 transition disabled:opacity-60"
          >
            Guardar cambios
          </button>
        </form>
      </div>
    </div>
  </AuthenticatedLayout>
</template>