<script setup>
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

defineProps({
    title: {
        type: String,
        default: '',
    },
});

const page = usePage();

const user = computed(() => page.props.auth.user);
const panelLabel = computed(() => {
    if (!user.value) {
        return null;
    }

    return user.value.primary_role === 'admin'
        ? 'Panel admin'
        : user.value.primary_role === 'barber'
          ? 'Mi agenda'
          : 'Mis turnos';
});
</script>

<template>
    <Head :title="title" />

    <div class="min-h-screen bg-[radial-gradient(circle_at_top,_#f8edd4_0%,_#f5efe4_40%,_#efe6d8_100%)] text-stone-900">
        <header class="sticky top-0 z-30 border-b border-stone-200/70 bg-[#f5efe4]/90 backdrop-blur">
            <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-6 py-5">
                <Link :href="route('home')" class="shrink-0">
                    <ApplicationLogo />
                </Link>

                <nav class="flex items-center gap-2">
                    <Link
                        v-if="user"
                        :href="user.dashboard_route"
                        class="rounded-full bg-stone-950 px-5 py-2.5 text-sm font-semibold text-amber-300 shadow-lg shadow-stone-950/10 transition hover:bg-stone-800"
                    >
                        {{ panelLabel }}
                    </Link>
                    <template v-else>
                        <Link
                            :href="route('login')"
                            class="rounded-full border border-stone-300 bg-white/70 px-5 py-2.5 text-sm font-semibold text-stone-700 transition hover:bg-white"
                        >
                            Ingresar
                        </Link>
                        <Link
                            :href="route('register')"
                            class="rounded-full bg-amber-700 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-amber-900/10 transition hover:bg-amber-600"
                        >
                            Crear cuenta
                        </Link>
                    </template>
                </nav>
            </div>
        </header>

        <main class="relative">
            <slot />
        </main>
    </div>
</template>
