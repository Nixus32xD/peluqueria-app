<script setup>
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import { Link, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

const showingNavigationDropdown = ref(false);
const page = usePage();

const user = computed(() => page.props.auth.user);
const isAdmin = computed(() => Boolean(user.value?.is_admin));
const isBarber = computed(() => Boolean(user.value?.is_barber));
const userInitial = computed(() => user.value?.name?.slice(0, 1)?.toUpperCase() ?? 'M');

const navItems = computed(() => {
    const items = [];

    if (isAdmin.value) {
        items.push(
            {
                label: 'Resumen',
                href: route('admin.dashboard'),
                patterns: ['admin.dashboard'],
            },
            {
                label: 'Turnos',
                href: route('admin.appointments.index'),
                patterns: ['admin.appointments.*'],
            },
            {
                label: 'Servicios',
                href: route('admin.services.index'),
                patterns: ['admin.services.*'],
            },
            {
                label: 'Promos',
                href: route('admin.promotions.index'),
                patterns: ['admin.promotions.*'],
            },
            {
                label: 'Peluqueros',
                href: route('admin.barbers.index'),
                patterns: ['admin.barbers.*'],
            },
            {
                label: 'Sitio',
                href: route('admin.site.edit'),
                patterns: ['admin.site.*', 'admin.business-hours.*'],
            },
        );
    }

    if (isBarber.value) {
        items.push(
            {
                label: isAdmin.value ? 'Mi agenda' : 'Agenda',
                href: route('barber.dashboard'),
                patterns: ['barber.dashboard'],
            },
            {
                label: 'Disponibilidad',
                href: route('barber.availability.edit'),
                patterns: ['barber.availability.*'],
            },
        );
    }

    if (!isAdmin.value && !isBarber.value) {
        items.push(
            {
                label: 'Reservar',
                href: route('booking.index'),
                patterns: ['booking.*'],
            },
            {
                label: 'Mis turnos',
                href: route('customer.appointments.index'),
                patterns: ['customer.appointments.*'],
            },
        );
    }

    return items;
});

const roleLabel = computed(() => {
    if (isAdmin.value && isBarber.value) {
        return 'Administrador y peluquero';
    }

    if (isAdmin.value) {
        return 'Administrador';
    }

    if (isBarber.value) {
        return 'Peluquero';
    }

    return 'Cliente';
});

const linkClasses = (patterns) =>
    patterns.some((pattern) => route().current(pattern))
        ? 'rounded-full bg-stone-950 px-4 py-2 text-sm font-semibold text-amber-300 shadow-lg shadow-stone-950/10'
        : 'rounded-full px-4 py-2 text-sm font-semibold text-stone-800 transition hover:bg-white/90 hover:text-stone-950';
</script>

<template>
    <div class="min-h-screen bg-[linear-gradient(180deg,_#f8eedb_0%,_#f5efe4_24%,_#f2ebe0_100%)]">
        <nav class="sticky top-0 z-30 border-b border-stone-200/70 bg-[#f5efe4]/95 backdrop-blur">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex min-h-[5rem] items-center justify-between gap-6">
                    <div class="flex items-center gap-8">
                        <Link :href="user?.dashboard_route ?? route('dashboard')" class="shrink-0">
                            <ApplicationLogo compact />
                        </Link>

                        <div class="hidden flex-wrap items-center gap-2 lg:flex">
                            <Link
                                v-for="item in navItems"
                                :key="item.label"
                                :href="item.href"
                                :class="linkClasses(item.patterns)"
                            >
                                {{ item.label }}
                            </Link>
                        </div>
                    </div>

                    <div class="hidden items-center gap-4 lg:flex">
                        <div class="text-right">
                            <p class="text-xs font-semibold uppercase tracking-[0.24em] text-amber-700">{{ roleLabel }}</p>
                            <p class="mt-1 text-sm font-semibold text-stone-700">{{ user?.name }}</p>
                        </div>
                        <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-stone-950 text-sm font-black text-amber-300 shadow-lg shadow-stone-950/10">
                            {{ userInitial }}
                        </div>
                        <Link
                            :href="route('profile.edit')"
                            class="rounded-full border border-stone-300 bg-white/85 px-4 py-2 text-sm font-semibold text-stone-800 transition hover:bg-white"
                        >
                            Perfil
                        </Link>
                        <Link
                            :href="route('logout')"
                            method="post"
                            as="button"
                            class="rounded-full bg-amber-700 px-4 py-2 text-sm font-semibold text-white shadow-lg shadow-amber-900/10 transition hover:bg-amber-600"
                        >
                            Salir
                        </Link>
                    </div>

                    <button
                        type="button"
                        class="inline-flex items-center justify-center rounded-2xl border border-stone-300 bg-white/85 p-2 text-stone-800 transition hover:bg-white lg:hidden"
                        @click="showingNavigationDropdown = !showingNavigationDropdown"
                    >
                        <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                            <path
                                :class="{ hidden: showingNavigationDropdown, 'inline-flex': !showingNavigationDropdown }"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16"
                            />
                            <path
                                :class="{ hidden: !showingNavigationDropdown, 'inline-flex': showingNavigationDropdown }"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M6 18L18 6M6 6l12 12"
                            />
                        </svg>
                    </button>
                </div>

                <div v-if="showingNavigationDropdown" class="border-t border-stone-200/80 py-4 lg:hidden">
                    <div class="grid gap-2">
                        <Link
                            v-for="item in navItems"
                            :key="`${item.label}-mobile`"
                            :href="item.href"
                            :class="linkClasses(item.patterns)"
                        >
                            {{ item.label }}
                        </Link>
                    </div>

                    <div class="mt-4 rounded-[1.75rem] border border-stone-200 bg-white/90 p-4">
                        <div class="flex items-center justify-between gap-4">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-[0.24em] text-amber-700">{{ roleLabel }}</p>
                                <p class="mt-1 text-sm font-semibold text-stone-900">{{ user?.name }}</p>
                                <p class="text-sm text-stone-600">{{ user?.email }}</p>
                            </div>
                            <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-stone-950 text-sm font-black text-amber-300">
                                {{ userInitial }}
                            </div>
                        </div>

                        <div class="mt-4 flex flex-wrap gap-3">
                            <Link
                                :href="route('profile.edit')"
                                class="rounded-full border border-stone-300 bg-white px-4 py-2 text-sm font-semibold text-stone-800"
                            >
                                Perfil
                            </Link>
                            <Link
                                :href="route('logout')"
                                method="post"
                                as="button"
                                class="rounded-full bg-amber-700 px-4 py-2 text-sm font-semibold text-white"
                            >
                                Salir
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </nav>

        <header v-if="$slots.header" class="border-b border-stone-200/60 bg-white/35">
            <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
                <slot name="header" />
            </div>
        </header>

        <main class="pb-10">
            <slot />
        </main>
    </div>
</template>
