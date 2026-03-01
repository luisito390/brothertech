<script setup>
import { Head, Link } from '@inertiajs/vue3'

const props = defineProps({
  brand: String,
  products: {
    type: Array,
    default: () => [],
  },
})

const brandName = (slug) => {
  const map = {
    dahua: 'Dahua',
    mikrotik: 'MikroTik',
    dimax: 'Dimax',
    zkteco: 'ZKTeco',
  }
  return map[slug] ?? (slug ? slug.charAt(0).toUpperCase() + slug.slice(1) : '')
}

const money = (v) => {
  return new Intl.NumberFormat('es-BO', {
    style: 'currency',
    currency: 'BOB',
  }).format(Number(v || 0))
}
</script>

<template>
  <Head :title="`Productos - ${brandName(brand)}`" />

  <div class="min-h-screen bg-slate-900 text-white">
    <div class="max-w-7xl mx-auto px-6 py-10 space-y-8">

      <!-- Header -->
      <div class="flex items-start sm:items-center justify-between gap-4">
        <div>
          <h1 class="text-3xl md:text-4xl font-black">
            {{ brandName(brand) }}
          </h1>
          <p class="text-gray-400 mt-1">
            Listado de productos disponibles.
          </p>
        </div>

        <Link
          :href="route('catalogo.index')"
          class="px-4 py-2 bg-slate-800 hover:bg-slate-700 border border-slate-700 rounded-lg font-bold transition"
        >
          ← Volver
        </Link>
      </div>

      <!-- Empty -->
      <div
        v-if="!products || products.length === 0"
        class="p-8 bg-slate-950 border border-slate-800 rounded-2xl"
      >
        <p class="text-gray-200 font-bold">
          No hay productos aún.
        </p>
        <p class="text-gray-400 mt-2 text-sm">
          En breve agregaremos más productos para esta categoría.
        </p>
      </div>

      <!-- Grid -->
      <div v-else class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

        <!-- Card clickeable - MISMA VENTANA -->
        <Link
          v-for="p in products"
          :key="p.id"
          :href="route('catalogo.producto', p.id)"
          class="block bg-slate-950 border border-slate-800 rounded-2xl overflow-hidden
                 hover:border-lime-500/50 hover:-translate-y-[2px] transition"
          :title="`Ver detalle: ${p.name}`"
        >
          <div class="h-44 bg-slate-800">
            <img
              v-if="p.image_path"
              :src="p.image_path"
              :alt="p.name"
              class="w-full h-full object-cover"
            />
            <div
              v-else
              class="w-full h-full flex items-center justify-center text-gray-400 text-sm"
            >
              Sin imagen
            </div>
          </div>

          <div class="p-5 space-y-2">
            <h3 class="text-lg font-bold">
              {{ p.name }}
            </h3>

            <p class="text-sm text-gray-400 line-clamp-3">
              {{ p.description || 'Sin descripción.' }}
            </p>

            <div class="flex items-center justify-between pt-2">
              <p class="text-xl font-black text-lime-400">
                {{ money(p.price) }}
              </p>

              <span
                class="text-xs font-bold px-3 py-1 rounded-full border"
                :class="(p.stock ?? 0) > 0
                  ? 'text-lime-300 border-lime-500/40 bg-lime-500/10'
                  : 'text-red-300 border-red-500/40 bg-red-500/10'"
              >
                {{ (p.stock ?? 0) > 0 ? `Stock: ${p.stock}` : 'Sin stock' }}
              </span>
            </div>

            <div class="pt-3 text-xs text-slate-400">
              Click para ver más detalle del producto
            </div>
          </div>
        </Link>

      </div>
    </div>
  </div>
</template>