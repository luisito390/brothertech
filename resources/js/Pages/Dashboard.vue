<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, usePage, Link } from '@inertiajs/vue3';
import { computed } from 'vue';

const page = usePage();
const user = computed(() => page.props.auth.user);

const props = defineProps({
    stats: Object,
    charts: Object, // se deja por compatibilidad
});

// Mensaje de bienvenida según rol (solo Admin/Cliente)
const welcomeMessage = computed(() => {
    if (user.value?.is_propietario) return 'Panel de Control - Administrador';
    if (user.value?.is_clientes) return 'Mi Panel';
    return 'Dashboard';
});
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">
                {{ welcomeMessage }}
            </h2>
        </template>

        <div class="py-8">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

                <div class="flex items-center justify-end gap-3">
                    <Link
                        :href="route('welcome')"
                        class="px-4 py-2 rounded-lg bg-slate-800 text-white border border-slate-700 hover:bg-slate-700 transition"
                    >
                        ← Inicio
                    </Link>

                    <Link
                        :href="route('catalogo.index')"
                        class="px-4 py-2 rounded-lg bg-lime-500 text-black font-semibold hover:bg-lime-400 transition"
                    >
                        Ver Catálogo
                    </Link>
                </div>

                <!-- Mensaje de Bienvenida -->
                <div
                    class="bg-gradient-to-r from-slate-700 to-slate-900 dark:from-slate-800 dark:to-slate-950 rounded-lg shadow-lg p-6 text-white"
                >
                    <div class="flex items-center justify-between">
                        <div>
                            <h1 class="text-2xl font-bold mb-2">
                                ¡Bienvenido, {{ user?.nombre || user?.name }}!
                            </h1>
                            <p class="text-slate-200 dark:text-slate-300">
                                <template v-if="user?.is_propietario">
                                    Administra el catálogo de productos, servicios y marcas desde aquí.
                                </template>
                                <template v-else-if="user?.is_clientes">
                                    Explora el catálogo de productos y servicios disponibles.
                                </template>
                                <template v-else>
                                    Accede a las opciones disponibles en tu cuenta.
                                </template>
                            </p>
                        </div>

                        <div class="hidden md:block">
                            <svg class="w-20 h-20 text-white opacity-30" fill="none" stroke="currentColor"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- ADMIN -->
                <template v-if="user?.is_propietario">
                    <!-- Acciones de Catálogo -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                        <Link
                            :href="route('admin.catalog-products.index')"
                            class="flex items-center gap-3 p-4 bg-gray-50 dark:bg-slate-700/50 rounded-lg hover:bg-gray-100 dark:hover:bg-slate-700 transition border border-gray-200 dark:border-slate-600"
                        >
                            <svg class="w-6 h-6 text-slate-600 dark:text-slate-400" fill="none" stroke="currentColor"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13l-1.5 7H19M7 13l.4-2M10 21a1 1 0 100-2 1 1 0 000 2zm8 0a1 1 0 100-2 1 1 0 000 2z" />
                            </svg>
                            <span class="font-medium text-gray-900 dark:text-gray-100">Administrar Productos</span>
                        </Link>

                        <Link
                            :href="route('admin.catalog-services.index')"
                            class="flex items-center gap-3 p-4 bg-gray-50 dark:bg-slate-700/50 rounded-lg hover:bg-gray-100 dark:hover:bg-slate-700 transition border border-gray-200 dark:border-slate-600"
                        >
                            <svg class="w-6 h-6 text-slate-600 dark:text-slate-400" fill="none" stroke="currentColor"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M9 12h6m-6 4h6M7 4h10a2 2 0 012 2v12a2 2 0 01-2 2H7a2 2 0 01-2-2V6a2 2 0 012-2z" />
                            </svg>
                            <span class="font-medium text-gray-900 dark:text-gray-100">Administrar Servicios</span>
                        </Link>

                        <Link
                            :href="route('admin.catalog-brands.index')"
                            class="flex items-center gap-3 p-4 bg-gray-50 dark:bg-slate-700/50 rounded-lg hover:bg-gray-100 dark:hover:bg-slate-700 transition border border-gray-200 dark:border-slate-600"
                        >
                            <svg class="w-6 h-6 text-slate-600 dark:text-slate-400" fill="none" stroke="currentColor"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M7 7h10l2 5-7 7-7-7 2-5z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 11h4" />
                            </svg>
                            <span class="font-medium text-gray-900 dark:text-gray-100">Administrar Marcas</span>
                        </Link>

                        <Link
                            :href="route('usuarios.index')"
                            class="flex items-center gap-3 p-4 bg-gray-50 dark:bg-slate-700/50 rounded-lg hover:bg-gray-100 dark:hover:bg-slate-700 transition border border-gray-200 dark:border-slate-600"
                        >
                            <svg class="w-6 h-6 text-slate-600 dark:text-slate-400" fill="none" stroke="currentColor"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                            <span class="font-medium text-gray-900 dark:text-gray-100">Gestionar Usuarios</span>
                        </Link>
                    </div>

                    <!-- Estadísticas (nuevo modelo catálogo) -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                        <!-- Usuarios -->
                        <div class="bg-white dark:bg-slate-800 rounded-lg shadow-sm border border-gray-200 dark:border-slate-700 p-6">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Usuarios (Clientes)</p>
                                    <p class="text-3xl font-bold text-gray-900 dark:text-gray-100 mt-2">
                                        {{ (stats?.totalUsuarios ?? 0) }}
                                    </p>
                                </div>
                                <div class="p-3 bg-blue-100 dark:bg-blue-900/30 rounded-lg">
                                    <svg class="w-8 h-8 text-blue-600 dark:text-blue-400" fill="none"
                                         stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <!-- Marcas -->
                        <div class="bg-white dark:bg-slate-800 rounded-lg shadow-sm border border-gray-200 dark:border-slate-700 p-6">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Marcas</p>
                                    <p class="text-3xl font-bold text-gray-900 dark:text-gray-100 mt-2">
                                        {{ (stats?.totalMarcas ?? 0) }}
                                    </p>
                                </div>
                                <div class="p-3 bg-purple-100 dark:bg-purple-900/30 rounded-lg">
                                    <svg class="w-8 h-8 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M7 7h10l2 5-7 7-7-7 2-5z" />
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <!-- Productos -->
                        <div class="bg-white dark:bg-slate-800 rounded-lg shadow-sm border border-gray-200 dark:border-slate-700 p-6">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Productos</p>
                                    <p class="text-3xl font-bold text-gray-900 dark:text-gray-100 mt-2">
                                        {{ (stats?.totalProductos ?? 0) }}
                                    </p>
                                </div>
                                <div class="p-3 bg-amber-100 dark:bg-amber-900/30 rounded-lg">
                                    <svg class="w-8 h-8 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <!-- Servicios -->
                        <div class="bg-white dark:bg-slate-800 rounded-lg shadow-sm border border-gray-200 dark:border-slate-700 p-6">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Servicios</p>
                                    <p class="text-3xl font-bold text-gray-900 dark:text-gray-100 mt-2">
                                        {{ (stats?.totalServicios ?? 0) }}
                                    </p>
                                </div>
                                <div class="p-3 bg-emerald-100 dark:bg-emerald-900/30 rounded-lg">
                                    <svg class="w-8 h-8 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Reportes -->
                    <Link
                        :href="route('reportes.index')"
                        class="bg-white dark:bg-slate-800 rounded-lg shadow-sm border border-gray-200 dark:border-slate-700 p-6 hover:bg-gray-50 dark:hover:bg-slate-700/50 transition block"
                    >
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Reportes</p>
                                <p class="text-lg font-semibold text-gray-900 dark:text-gray-100 mt-2">
                                    Ver reportes disponibles
                                </p>
                            </div>
                            <div class="p-3 bg-slate-100 dark:bg-slate-900/30 rounded-lg">
                                <svg class="w-8 h-8 text-slate-600 dark:text-slate-400" fill="none"
                                     stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                            </div>
                        </div>
                    </Link>
                </template>

                <!-- CLIENTE -->
                <template v-else-if="user?.is_clientes">
                    <div class="bg-white dark:bg-slate-800 rounded-lg shadow-sm border border-gray-200 dark:border-slate-700 p-6">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">
                            Accesos Rápidos
                        </h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            <Link
                                :href="route('catalogo.index')"
                                class="flex items-center gap-3 p-4 bg-gray-50 dark:bg-slate-700/50 rounded-lg hover:bg-gray-100 dark:hover:bg-slate-700 transition border border-gray-200 dark:border-slate-600"
                            >
                                <svg class="w-6 h-6 text-slate-600 dark:text-slate-400" fill="none"
                                     stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                <span class="font-medium text-gray-900 dark:text-gray-100">Ver Catálogo</span>
                            </Link>

                            <Link
                                :href="route('profile.edit')"
                                class="flex items-center gap-3 p-4 bg-gray-50 dark:bg-slate-700/50 rounded-lg hover:bg-gray-100 dark:hover:bg-slate-700 transition border border-gray-200 dark:border-slate-600"
                            >
                                <svg class="w-6 h-6 text-slate-600 dark:text-slate-400" fill="none"
                                     stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                </svg>
                                <span class="font-medium text-gray-900 dark:text-gray-100">Mi Perfil</span>
                            </Link>
                        </div>
                    </div>
                </template>

            </div>
        </div>
    </AuthenticatedLayout>
</template>