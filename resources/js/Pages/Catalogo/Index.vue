<script setup>
import { Head, Link } from '@inertiajs/vue3'
import { ref, computed, watch } from 'vue'

const props = defineProps({
  brands: { type: Array, default: () => [] },
  services: { type: Array, default: () => [] },
})

const activeTab = ref('products')

const coverFallback = (slug) => `/img/products/${slug}/cover.jpg`

const onImgError = (e) => {
  e.target.src = '/img/image.png'
}

const activeBrands = computed(() => props.brands.filter(b => b.is_active))
const activeServices = computed(() => props.services) // ya vienen filtrados por is_active desde backend

// --------------------
// BUSCADOR (Productos)
// --------------------
const search = ref('')
const searching = ref(false)
const results = ref([])
const open = ref(false)
let t = null

const doSearch = async () => {
  const q = search.value.trim()

  if (q.length < 2) {
    results.value = []
    open.value = false
    return
  }

  searching.value = true
  open.value = true

  try {
    const res = await fetch(route('catalogo.search') + '?q=' + encodeURIComponent(q), {
      headers: { Accept: 'application/json' },
    })
    const data = await res.json()
    results.value = data.data || []
  } catch (e) {
    results.value = []
  } finally {
    searching.value = false
  }
}

watch(search, () => {
  clearTimeout(t)
  t = setTimeout(doSearch, 250) // debounce
})

const openProduct = (id) => {
  window.open(route('catalogo.producto', id), '_blank', 'noopener')
  open.value = false
}

const clearSearch = () => {
  search.value = ''
  results.value = []
  open.value = false
}

const money = (v) => new Intl.NumberFormat('es-BO', { style: 'currency', currency: 'BOB' }).format(Number(v || 0))

const onEsc = () => {
  open.value = false
}
</script>

<template>
  <Head title="Catálogo" />

  <div class="min-h-screen bg-slate-900 text-white">
    <div class="max-w-7xl mx-auto px-6 py-10 space-y-8">

      <div class="flex items-center justify-between">
        <div>
          <h1 class="text-4xl font-bold">Catálogo</h1>
          <p class="text-slate-300 mt-2">Productos por brand y servicios disponibles.</p>
        </div>

        <Link :href="route('welcome')" class="text-slate-200 hover:text-white">
          ← Inicio
        </Link>
      </div>

      <!-- Tabs -->
      <div class="flex gap-3">
        <button
          @click="activeTab = 'products'; clearSearch()"
          :class="activeTab === 'products'
            ? 'px-6 py-2 rounded-lg bg-lime-500 text-black font-semibold'
            : 'px-6 py-2 rounded-lg bg-slate-800 border border-slate-700 text-white'"
        >
          Productos
        </button>

        <button
          @click="activeTab = 'services'; clearSearch()"
          :class="activeTab === 'services'
            ? 'px-6 py-2 rounded-lg bg-lime-500 text-black font-semibold'
            : 'px-6 py-2 rounded-lg bg-slate-800 border border-slate-700 text-white'"
        >
          Servicios
        </button>
      </div>

      <!-- BUSCADOR (solo en Productos) -->
      <div v-if="activeTab === 'products'" class="relative max-w-2xl">
        <label class="block text-sm font-semibold text-slate-200 mb-2">
          Buscar productos
        </label>

        <div class="relative">
          <input
            v-model="search"
            type="text"
            placeholder="Ej: cámara, router, switch, mikrotik, zkteco..."
            class="w-full rounded-xl bg-slate-800 border border-slate-700 text-white px-4 py-3
                   focus:border-lime-500 focus:ring-lime-500 outline-none"
            @focus="open = true"
            @keydown.esc.prevent="onEsc"
          />

          <button
            v-if="search.trim().length"
            type="button"
            class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-300 hover:text-white"
            @click="clearSearch"
            title="Limpiar"
          >
            ✕
          </button>
        </div>

        <!-- dropdown resultados -->
        <div
          v-if="open && (search.trim().length >= 2)"
          class="absolute z-50 mt-2 w-full rounded-xl border border-slate-700 bg-slate-950 overflow-hidden shadow-lg"
        >
          <div class="px-4 py-2 text-xs text-slate-400 border-b border-slate-800">
            <span v-if="searching">Buscando...</span>
            <span v-else>Resultados</span>
          </div>

          <button
            v-for="r in results"
            :key="r.id"
            type="button"
            class="w-full text-left px-4 py-3 hover:bg-slate-900 transition flex gap-3 items-center"
            @click="openProduct(r.id)"
          >
            <div class="w-10 h-10 rounded-lg bg-slate-800 overflow-hidden flex-shrink-0">
              <img v-if="r.image_path" :src="r.image_path" class="w-full h-full object-cover" @error="onImgError" />
              <div v-else class="w-full h-full flex items-center justify-center text-[10px] text-slate-400">
                Sin img
              </div>
            </div>

            <div class="min-w-0">
              <div class="text-sm font-bold text-white truncate">{{ r.name }}</div>
              <div class="text-xs text-slate-400 truncate">
                {{ r.brand_slug }} • Stock: {{ r.stock ?? 0 }}
              </div>
            </div>

            <div class="ml-auto text-sm font-black text-lime-400 whitespace-nowrap">
              {{ money(r.price) }}
            </div>
          </button>

          <div v-if="!searching && results.length === 0" class="px-4 py-4 text-sm text-slate-400">
            No se encontraron productos.
          </div>

          <div class="px-4 py-2 text-[11px] text-slate-500 border-t border-slate-800">
            Selecciona un resultado para abrir el detalle en una nueva pestaña.
          </div>
        </div>

        <p class="text-xs text-slate-400 mt-2">
          Tip: escribe mínimo 2 letras.
        </p>
      </div>

      <!-- PRODUCTOS (Marcas) -->
      <div v-if="activeTab === 'products'">
        <div v-if="activeBrands.length" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
          <div
            v-for="b in activeBrands"
            :key="b.id"
            class="rounded-2xl overflow-hidden bg-slate-800/40 border border-slate-700 shadow-lg"
          >
            <div class="h-48 bg-slate-950/40 flex items-center justify-center">
              <img
                :src="b.cover_path ? b.cover_path : coverFallback(b.slug)"
                class="h-full w-full object-cover"
                @error="onImgError"
                alt="cover"
              />
            </div>

            <div class="p-5 space-y-3">
              <div class="flex items-center gap-3">
                <div class="h-10 w-20 bg-white/5 rounded-lg flex items-center justify-center overflow-hidden">
                  <img
                    v-if="b.logo_path"
                    :src="b.logo_path"
                    class="max-h-10 object-contain"
                    @error="onImgError"
                    alt="logo"
                  />
                  <span v-else class="text-xs text-slate-300">Sin logo</span>
                </div>

                <div>
                  <p class="text-xl font-bold">{{ b.name }}</p>
                  <p class="text-slate-300 text-sm">Marca</p>
                </div>
              </div>

              <Link
                :href="route('catalogo.brand', b.slug)"
                class="block w-full text-center bg-lime-500 hover:bg-lime-400 text-black font-semibold rounded-xl py-3"
              >
                Ver productos
              </Link>
            </div>
          </div>
        </div>

        <div v-else class="text-slate-300">
          No hay marcas activas aún.
        </div>
      </div>

      <!-- SERVICIOS -->
      <div v-else>
        <div v-if="activeServices.length" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
          <div
            v-for="s in activeServices"
            :key="s.id"
            class="rounded-2xl bg-slate-800/40 border border-slate-700 shadow-lg p-5"
          >
            <div class="flex items-start justify-between gap-4">
              <div>
                <p class="text-xl font-bold">{{ s.name }}</p>
                <p v-if="s.brand_slug" class="text-slate-300 text-sm mt-1">
                  Marca: <span class="font-semibold">{{ s.brand_slug }}</span>
                </p>
              </div>

              <div class="px-3 py-1 rounded-lg bg-lime-500 text-black font-semibold whitespace-nowrap">
                Bs {{ Number(s.price).toFixed(2) }}
              </div>
            </div>

            <p v-if="s.description" class="text-slate-300 text-sm mt-3">
              {{ s.description }}
            </p>

            <p v-else class="text-slate-400 text-sm mt-3">
              Sin descripción.
            </p>
          </div>
        </div>

        <div v-else class="text-slate-300">
          No hay servicios disponibles.
        </div>
      </div>

    </div>
  </div>
</template>