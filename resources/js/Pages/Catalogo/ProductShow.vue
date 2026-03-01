<script setup>
import { Head, Link } from '@inertiajs/vue3'

const props = defineProps({
  product: Object,
})

const money = (v) =>
  new Intl.NumberFormat('es-BO', { style: 'currency', currency: 'BOB' })
    .format(Number(v || 0))
</script>

<template>
  <Head :title="product.name" />

  <div class="min-h-screen bg-slate-900 text-white">
    <div class="max-w-6xl mx-auto px-6 py-10 space-y-8">

      <div class="flex items-center justify-between">
        <div>
          <div class="text-slate-300 text-sm">{{ product.brand_slug }}</div>
          <h1 class="text-4xl font-black">{{ product.name }}</h1>
        </div>

        <Link :href="route('catalogo.index')"
          class="px-4 py-2 rounded-lg bg-slate-800 hover:bg-slate-700 border border-slate-700">
          ← Volver al catálogo
        </Link>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <div class="rounded-2xl overflow-hidden border border-slate-700 bg-white">
          <img :src="product.image_path" class="w-full h-full object-cover" alt="Producto" />
        </div>

        <div class="rounded-2xl border border-slate-700 bg-slate-800/40 p-6 space-y-4">
          <div class="text-3xl font-black text-lime-400">{{ money(product.price) }}</div>

          <div>
            <span class="text-xs px-3 py-1 rounded-full border"
              :class="product.stock > 0 ? 'border-emerald-500 text-emerald-300' : 'border-red-500 text-red-300'">
              {{ product.stock > 0 ? `Stock disponible: ${product.stock}` : 'Sin stock' }}
            </span>
          </div>

          <div class="text-slate-200 leading-relaxed whitespace-pre-line">
            {{ product.description || 'Sin descripción.' }}
          </div>

          <div class="pt-4 text-sm text-slate-300">
            * Catálogo informativo (sin pagos online). Para cotización/compra, contáctanos al numero +591 75552523 o al correo sr.luisms@gmail.com.
          </div>
        </div>
      </div>

    </div>
  </div>
</template>