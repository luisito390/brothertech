<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

const props = defineProps({
  brands: { type: Array, default: () => [] },
  products: { type: Array, default: () => [] },
});

const q = ref(''); // buscador simple

const brandName = (slug) => {
  const b = props.brands.find(x => x.slug === slug);
  return b ? b.name : slug;
};

const productsByBrand = computed(() => {
  // agrupa productos por brand_slug
  const map = {};
  for (const p of props.products) {
    const k = p.brand_slug || 'sin-marca';
    map[k] = map[k] || [];
    map[k].push(p);
  }

  // opcional: ordena por nombre
  Object.values(map).forEach(arr => arr.sort((a,b) => (a.name||'').localeCompare(b.name||'')));
  return map;
});

const filteredBrands = computed(() => {
  // muestra marcas aunque no tengan productos (como querías)
  // y permite buscar por nombre/slug
  const term = q.value.trim().toLowerCase();
  if (!term) return props.brands;

  return props.brands.filter(b =>
    (b.name || '').toLowerCase().includes(term) ||
    (b.slug || '').toLowerCase().includes(term)
  );
});

const destroyProduct = (id) => {
  if (!confirm('¿Eliminar este producto?')) return;
  router.delete(route('admin.catalog-products.destroy', id));
};
</script>

<template>
  <Head title="Catálogo · Productos" />

  <AuthenticatedLayout>
    <template #header>
      <div class="flex items-center justify-between">
        <div>
          <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">
            Catálogo · Productos
          </h2>
          <p class="text-sm text-gray-500 dark:text-gray-300">
            Crea, edita precios, stock, imagen y estado. Ahora organizado por marca.
          </p>
        </div>

        <Link :href="route('dashboard')" class="px-4 py-2 rounded-lg border border-gray-200 dark:border-slate-700">
          ← Volver
        </Link>
      </div>
    </template>

    <div class="py-8">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

        <!-- buscador -->
        <div class="bg-white dark:bg-slate-800 rounded-lg shadow-sm border border-gray-200 dark:border-slate-700 p-4">
          <input
            v-model="q"
            type="text"
            placeholder="Buscar marca (nombre o slug)..."
            class="w-full rounded-lg border-gray-300 dark:border-slate-600 dark:bg-slate-900 dark:text-white"
          />
        </div>

        <!-- Secciones por marca -->
        <div
          v-for="b in filteredBrands"
          :key="b.id"
          class="bg-white dark:bg-slate-800 rounded-lg shadow-sm border border-gray-200 dark:border-slate-700"
        >
          <div class="p-4 flex items-center justify-between">
            <div class="flex items-center gap-3">
              <div class="h-10 w-16 rounded-lg bg-slate-100 dark:bg-slate-900 flex items-center justify-center overflow-hidden">
                <img v-if="b.logo_path" :src="b.logo_path" class="max-h-10 object-contain" alt="logo" />
                <span v-else class="text-xs text-slate-500">Sin logo</span>
              </div>

              <div>
                <div class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                  {{ b.name }} <span class="text-sm text-gray-500">({{ b.slug }})</span>
                </div>
                <div class="text-sm text-gray-500 dark:text-gray-300">
                  Productos: {{ (productsByBrand[b.slug] || []).length }}
                </div>
              </div>
            </div>

            <!-- Crear producto PRESELECCIONANDO marca -->
            <Link
              :href="route('admin.catalog-products.create', { brand: b.slug })"
              class="px-4 py-2 rounded-lg bg-lime-600 hover:bg-lime-700 text-white font-semibold"
            >
              + Nuevo producto
            </Link>
          </div>

          <div class="p-4 pt-0">
            <div v-if="(productsByBrand[b.slug] || []).length" class="overflow-x-auto">
              <table class="w-full text-sm">
                <thead>
                  <tr class="text-left text-gray-500 dark:text-gray-300 border-b border-gray-200 dark:border-slate-700">
                    <th class="py-3">Producto</th>
                    <th class="py-3">Precio</th>
                    <th class="py-3">Stock</th>
                    <th class="py-3">Activo</th>
                    <th class="py-3 text-right">Acciones</th>
                  </tr>
                </thead>
                <tbody>
                  <tr
                    v-for="p in productsByBrand[b.slug]"
                    :key="p.id"
                    class="border-b border-gray-100 dark:border-slate-700/60"
                  >
                    <td class="py-3 font-medium text-gray-900 dark:text-gray-100">
                      {{ p.name }}
                    </td>
                    <td class="py-3">Bs {{ Number(p.price || 0).toFixed(2) }}</td>
                    <td class="py-3">{{ p.stock }}</td>
                    <td class="py-3">
                      <span
                        class="px-2 py-1 rounded-md text-xs"
                        :class="p.is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800'"
                      >
                        {{ p.is_active ? 'Sí' : 'No' }}
                      </span>
                    </td>
                    <td class="py-3 text-right space-x-2">
                      <Link
                        :href="route('admin.catalog-products.edit', p.id)"
                        class="px-3 py-2 rounded-lg bg-slate-900 text-white"
                      >
                        Editar
                      </Link>
                      <button
                        @click="destroyProduct(p.id)"
                        class="px-3 py-2 rounded-lg bg-red-600 text-white"
                      >
                        Eliminar
                      </button>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>

            <div v-else class="text-sm text-gray-500 dark:text-gray-300 py-4">
              Aún no hay productos en esta marca.
            </div>
          </div>
        </div>

        <div v-if="!filteredBrands.length" class="text-gray-500 dark:text-gray-300">
          No se encontraron marcas.
        </div>

      </div>
    </div>
  </AuthenticatedLayout>
</template>
