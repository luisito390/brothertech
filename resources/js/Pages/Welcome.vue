<script setup>
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    canLogin: { type: Boolean },
    canRegister: { type: Boolean },
});
</script>

<template>
    <Head title="Bienvenido" />

    <div class="min-h-screen bg-slate-900 text-white selection:bg-lime-500 selection:text-white">
        <!-- Navbar -->
        <nav class="absolute top-0 left-0 w-full z-50 px-6 py-4">
            <div class="max-w-7xl mx-auto flex items-center justify-between">
                <!-- Logo (solo imagen, sin texto para evitar superposición) -->
                <div class="flex items-center gap-3">
                    <img
                        src="/img/brands/logotipo.png"
                        alt="BrotherTech"
                        class="h-10 sm:h-11 w-auto shrink-0"
                    />
                </div>

                <!-- Auth Links (se mantiene) -->
                <div v-if="canLogin" class="flex items-center gap-4">
                    <Link
                        v-if="$page.props.auth.user"
                        :href="route('dashboard')"
                        class="text-sm font-semibold text-white hover:text-lime-400 transition"
                    >
                        Dashboard
                    </Link>

                    <template v-else>
                        <Link
                            :href="route('login')"
                            class="text-sm font-semibold text-white hover:text-lime-400 transition"
                        >
                            Iniciar Sesión
                        </Link>

                        <Link
                            v-if="canRegister"
                            :href="route('register')"
                            class="px-4 py-2 bg-lime-500 hover:bg-lime-400 text-slate-900 font-bold rounded-full transition text-sm"
                        >
                            Registrarse
                        </Link>
                    </template>
                </div>
            </div>
        </nav>

        <!-- Hero -->
        <div class="relative min-h-screen flex items-center justify-center overflow-hidden">
            <!-- Background -->
            <div class="absolute inset-0 z-0">
                <div class="absolute inset-0 bg-gradient-to-r from-slate-900 via-slate-900/90 to-slate-900/40 z-10"></div>
                <div
                    class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1551703599-6b3e8379aa8f?q=80&w=2070&auto=format&fit=crop')] bg-cover bg-center opacity-35"
                ></div>
            </div>

            <!-- Content -->
            <div class="relative z-20 max-w-7xl mx-auto px-6 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div class="space-y-8">
                    <h1 class="text-5xl md:text-7xl font-black leading-tight tracking-tight">
                        REDES Y SEGURIDAD <br>
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-lime-400 to-emerald-500">
                            PARA TU EMPRESA
                        </span>
                    </h1>

                    <p class="text-lg text-gray-300 max-w-xl leading-relaxed">
                        En BrotherTech implementamos redes, Wi-Fi, videovigilancia y soporte técnico.
                        Equipos, instalación y mantenimiento con enfoque profesional.
                    </p>

                    <div class="flex flex-col sm:flex-row gap-4">
                        <Link
                            :href="route('catalogo.index')"
                            class="px-8 py-4 bg-lime-500 hover:bg-lime-400 text-slate-900 font-bold rounded-lg transition text-center shadow-lg shadow-lime-500/20"
                        >
                            Ver Catálogo
                        </Link>

                        <Link
                            :href="route('login')"
                            class="px-8 py-4 bg-slate-800 hover:bg-slate-700 text-white font-bold rounded-lg transition text-center border border-slate-700"
                        >
                            Panel / Acceso
                        </Link>
                    </div>

                    <!-- Stats / categorías -->
                    <div class="grid grid-cols-3 gap-8 pt-8 border-t border-slate-800">
                        <div>
                            <p class="text-3xl font-bold text-white">Redes</p>
                            <p class="text-sm text-gray-400">Routers, switches, Wi-Fi</p>
                        </div>
                        <div>
                            <p class="text-3xl font-bold text-white">CCTV</p>
                            <p class="text-sm text-gray-400">Cámaras, NVR/DVR</p>
                        </div>
                        <div>
                            <p class="text-3xl font-bold text-white">Soporte</p>
                            <p class="text-sm text-gray-400">Mantenimiento y SLAs</p>
                        </div>
                    </div>
                </div>

                <!-- Card derecha -->
                <div class="hidden lg:block relative">
                    <div
                        class="relative z-10 rounded-2xl overflow-hidden shadow-2xl border border-slate-700 transform rotate-2 hover:rotate-0 transition duration-500"
                    >
                        <img
                            src="https://images.unsplash.com/photo-1580894732444-8ecded7900cd?q=80&w=2070&auto=format&fit=crop"
                            alt="Infraestructura"
                            class="w-full h-auto object-cover"
                        />
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-900/80 to-transparent"></div>
                        <div class="absolute bottom-6 left-6">
                            <p class="text-lime-400 font-bold text-sm tracking-wider uppercase mb-1">
                                Infraestructura
                            </p>
                            <h3 class="text-2xl font-bold text-white">Implementación y Optimización</h3>
                        </div>
                    </div>

                    <div class="absolute -top-10 -right-10 w-40 h-40 bg-lime-500/20 rounded-full blur-3xl"></div>
                    <div class="absolute -bottom-10 -left-10 w-40 h-40 bg-emerald-500/20 rounded-full blur-3xl"></div>
                </div>
            </div>
        </div>

        <!-- Servicios -->
        <div class="py-20 bg-slate-950">
            <div class="max-w-7xl mx-auto px-6">
                <div class="text-center mb-14">
                    <h2 class="text-3xl md:text-4xl font-bold mb-4">¿Qué hacemos?</h2>
                    <p class="text-gray-400 max-w-2xl mx-auto">
                        Soluciones completas: equipamiento, instalación y soporte.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="p-8 bg-slate-900 rounded-2xl border border-slate-800 hover:border-lime-500/50 transition">
                        <h3 class="text-xl font-bold mb-3">Redes & Wi-Fi</h3>
                        <p class="text-gray-400">
                            Diseño e instalación. VLANs, switches, routers, APs y cableado estructurado.
                        </p>
                    </div>

                    <div class="p-8 bg-slate-900 rounded-2xl border border-slate-800 hover:border-lime-500/50 transition">
                        <h3 class="text-xl font-bold mb-3">Cámaras & CCTV</h3>
                        <p class="text-gray-400">
                            Instalación, configuración, acceso remoto, grabación y mantenimiento.
                        </p>
                    </div>

                    <div class="p-8 bg-slate-900 rounded-2xl border border-slate-800 hover:border-lime-500/50 transition">
                        <h3 class="text-xl font-bold mb-3">Soporte & Mantenimiento</h3>
                        <p class="text-gray-400">
                            Diagnóstico, correcciones, monitoreo básico y planes preventivos.
                        </p>
                    </div>
                </div>

                <div class="mt-12 text-center">
                    <Link
                        :href="route('catalogo.index')"
                        class="inline-flex items-center justify-center px-8 py-4 bg-lime-500 hover:bg-lime-400 text-slate-900 font-bold rounded-lg transition shadow-lg shadow-lime-500/20"
                    >
                        Explorar Catálogo
                    </Link>
                </div>
            </div>
        </div>

        <!-- Marcas (logos) - estilo para PNG negros -->
        <div class="py-16 bg-slate-900 border-t border-slate-800">
            <div class="max-w-7xl mx-auto px-6">
                <div class="text-center mb-10">
                    <h2 class="text-2xl md:text-3xl font-bold">Marcas</h2>
                    <p class="text-gray-400 mt-2">Algunas marcas con las que trabajamos.</p>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-6 items-center">
                    <!-- Cada logo en tarjeta clara para que se vea aunque sea negro -->
                    <div
                        class="rounded-2xl p-4 flex items-center justify-center border border-slate-800 bg-white/95 shadow-sm"
                    >
                        <img src="/img/brands/dahua.png" alt="Dahua" class="h-9 w-auto" />
                    </div>

                    <div class="rounded-2xl p-4 flex items-center justify-center border border-slate-800 bg-white/95 shadow-sm">
                        <img src="/img/brands/cisco.png" alt="Cisco" class="h-9 w-auto" />
                    </div>

                    <div class="rounded-2xl p-4 flex items-center justify-center border border-slate-800 bg-white/95 shadow-sm">
                        <img src="/img/brands/huawei-ekit.png" alt="Huawei eKit" class="h-9 w-auto" />
                    </div>

                    <div class="rounded-2xl p-4 flex items-center justify-center border border-slate-800 bg-white/95 shadow-sm">
                        <img src="/img/brands/jbl.png" alt="JBL" class="h-9 w-auto" />
                    </div>

                    <div class="rounded-2xl p-4 flex items-center justify-center border border-slate-800 bg-white/95 shadow-sm">
                        <img src="/img/brands/ugreen.png" alt="Ugreen" class="h-9 w-auto" />
                    </div>

                    <div class="rounded-2xl p-4 flex items-center justify-center border border-slate-800 bg-white/95 shadow-sm">
                        <img src="/img/brands/zkteco.png" alt="ZKTeco" class="h-9 w-auto" />
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <footer class="bg-slate-950 border-t border-slate-900 py-10">
            <div class="max-w-7xl mx-auto px-6 text-center">
                <div class="flex items-center justify-center gap-3 mb-4">
                    <img src="/img/brands/logotipo.png" alt="BrotherTech" class="h-8 w-auto opacity-80" />
                    <span class="text-xl font-bold tracking-wider text-gray-400">BROTHERTECH</span>
                </div>
                <p class="text-gray-500 text-sm">
                    © {{ new Date().getFullYear() }} BrotherTech. Todos los derechos reservados.
                </p>
            </div>
        </footer>
    </div>
</template>
