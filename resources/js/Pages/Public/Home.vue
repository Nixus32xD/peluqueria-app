<script setup>
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import SectionCard from '@/Components/SectionCard.vue';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    canLogin: Boolean,
    canRegister: Boolean,
    settings: Object,
    services: Array,
    promotions: Array,
    barbers: Array,
});

const page = usePage();
const user = computed(() => page.props.auth.user);

const primaryAction = computed(() => {
    if (!user.value) {
        return {
            label: props.settings.booking_cta_text,
            href: route('booking.index'),
            external: false,
        };
    }

    if (user.value.primary_role === 'admin') {
        return {
            label: 'Revisar turnos',
            href: route('admin.appointments.index'),
            external: false,
        };
    }

    if (user.value.primary_role === 'barber') {
        return {
            label: 'Ver agenda',
            href: route('barber.dashboard'),
            external: false,
        };
    }

    return {
        label: 'Reservar turno',
        href: route('booking.index'),
        external: false,
    };
});

const secondaryAction = computed(() => {
    if (!user.value) {
        return {
            label: 'WhatsApp',
            href: props.settings.whatsapp_url,
            external: true,
        };
    }

    if (user.value.primary_role === 'admin') {
        return {
            label: 'Configurar sitio',
            href: route('admin.site.edit'),
            external: false,
        };
    }

    if (user.value.primary_role === 'barber') {
        return {
            label: 'Disponibilidad',
            href: route('barber.availability.edit'),
            external: false,
        };
    }

    return {
        label: 'Mis turnos',
        href: route('customer.appointments.index'),
        external: false,
    };
});

const activePromotions = computed(() => props.promotions.slice(0, 3));
</script>

<template>
    <PublicLayout title="MOUSTACHE BARBER CLUB">
        <section class="relative overflow-hidden">
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_top,_rgba(180,83,9,0.16),_transparent_42%)]"></div>
            <div class="mx-auto grid max-w-7xl items-start gap-12 px-6 py-20 lg:grid-cols-[1.05fr_0.95fr]">
                <div class="relative">
                    <div class="inline-flex rounded-full border border-amber-200/80 bg-white/70 px-4 py-2 text-xs font-semibold uppercase tracking-[0.24em] text-amber-900 shadow-sm">
                        Tropero Sosa, Maipu, Mendoza
                    </div>
                    <h1 class="mt-8 max-w-3xl font-serif text-5xl leading-tight text-stone-950 md:text-6xl">
                        {{ props.settings.landing_hero_title }}
                    </h1>
                    <p class="mt-6 max-w-2xl text-lg leading-8 text-stone-700">
                        {{ props.settings.landing_hero_subtitle }}
                    </p>
                    <div class="mt-10 flex flex-wrap gap-4">
                        <component
                            :is="primaryAction.external ? 'a' : Link"
                            :href="primaryAction.href"
                            :target="primaryAction.external ? '_blank' : undefined"
                            rel="noreferrer"
                            class="rounded-full bg-stone-950 px-7 py-4 text-sm font-semibold uppercase tracking-[0.18em] text-amber-300 shadow-lg shadow-stone-950/10 transition hover:bg-stone-800"
                        >
                            {{ primaryAction.label }}
                        </component>
                        <component
                            :is="secondaryAction.external ? 'a' : Link"
                            :href="secondaryAction.href"
                            :target="secondaryAction.external ? '_blank' : undefined"
                            rel="noreferrer"
                            class="rounded-full border border-stone-300 bg-white/70 px-7 py-4 text-sm font-semibold uppercase tracking-[0.18em] text-stone-700 transition hover:bg-white"
                        >
                            {{ secondaryAction.label }}
                        </component>
                    </div>

                    <div class="mt-10 grid gap-4 sm:grid-cols-3">
                        <div class="rounded-[1.75rem] border border-stone-200/80 bg-white/75 p-5 shadow-sm">
                            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-stone-500">Servicios</p>
                            <p class="mt-2 text-3xl font-black text-stone-950">{{ props.services.length }}</p>
                            <p class="mt-2 text-sm text-stone-600">Precios visibles y actualizables.</p>
                        </div>
                        <div class="rounded-[1.75rem] border border-stone-200/80 bg-white/75 p-5 shadow-sm">
                            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-stone-500">Equipo</p>
                            <p class="mt-2 text-3xl font-black text-stone-950">{{ props.barbers.length }}</p>
                            <p class="mt-2 text-sm text-stone-600">Peluqueros con agenda variable.</p>
                        </div>
                        <div class="rounded-[1.75rem] border border-stone-200/80 bg-white/75 p-5 shadow-sm">
                            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-stone-500">Reserva</p>
                            <p class="mt-2 text-3xl font-black text-stone-950">Online</p>
                            <p class="mt-2 text-sm text-stone-600">Con peluquero o sin preferencia.</p>
                        </div>
                    </div>
                </div>

                <div class="relative flex items-center">
                    <div class="relative w-full overflow-hidden rounded-[2.25rem] bg-stone-950 p-8 text-stone-50 shadow-[0_40px_100px_-55px_rgba(28,25,23,0.75)]">
                        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,_rgba(245,158,11,0.18),_transparent_38%)]"></div>
                        <div class="relative">
                            <ApplicationLogo inverted />
                            <div class="mt-10 grid gap-4 sm:grid-cols-2">
                                <div class="rounded-[1.75rem] bg-white/10 p-5">
                                    <p class="text-xs uppercase tracking-[0.24em] text-stone-400">Horarios</p>
                                    <p class="mt-2 text-lg font-semibold">Lun a Mie cortado</p>
                                    <p class="text-stone-300">09:00-13:00 / 16:00-20:00</p>
                                </div>
                                <div class="rounded-[1.75rem] bg-white/10 p-5">
                                    <p class="text-xs uppercase tracking-[0.24em] text-stone-400">Horarios</p>
                                    <p class="mt-2 text-lg font-semibold">Jue a Sab corrido</p>
                                    <p class="text-stone-300">09:00-19:00</p>
                                </div>
                            </div>
                            <div class="mt-4 rounded-[1.75rem] bg-white/10 p-5">
                                <p class="text-xs uppercase tracking-[0.24em] text-stone-400">Direccion</p>
                                <p class="mt-2 text-lg font-semibold">
                                    {{ props.settings.address_line }}, {{ props.settings.city }}, {{ props.settings.state }}
                                </p>
                            </div>
                            <div class="mt-4 rounded-[1.75rem] bg-amber-300 p-5 text-stone-950">
                                <p class="text-xs font-semibold uppercase tracking-[0.24em] text-stone-700">
                                    {{ props.settings.business_name }}
                                </p>
                                <p class="mt-2 text-2xl font-semibold">Un acceso claro para cada rol.</p>
                                <p class="mt-3 text-sm leading-7 text-stone-800">
                                    El cliente reserva, el peluquero gestiona su agenda y el dueno revisa el negocio desde su panel.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="mx-auto max-w-7xl px-6 py-8">
            <div class="grid gap-6 lg:grid-cols-[1.15fr_0.85fr]">
                <SectionCard class="overflow-hidden">
                    <p class="text-xs font-semibold uppercase tracking-[0.24em] text-amber-700">Servicios</p>
                    <div class="mt-4 flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
                        <div>
                            <h2 class="text-3xl font-semibold text-stone-950">Precios claros y faciles de actualizar</h2>
                            <p class="mt-3 max-w-2xl text-sm leading-7 text-stone-600">
                                La landing muestra servicios reales, duracion total y un precio administrable desde el panel.
                            </p>
                        </div>
                        <span class="rounded-full bg-amber-100 px-4 py-2 text-xs font-semibold uppercase tracking-[0.18em] text-amber-900">
                            Lista dinamica
                        </span>
                    </div>
                    <div class="mt-8 grid gap-4 md:grid-cols-2">
                        <div
                            v-for="service in props.services"
                            :key="service.id"
                            class="rounded-[1.75rem] border border-stone-200 bg-stone-50/80 p-5"
                        >
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <h3 class="text-lg font-semibold text-stone-900">{{ service.name }}</h3>
                                    <p class="mt-2 text-sm leading-6 text-stone-600">{{ service.description }}</p>
                                </div>
                                <span class="rounded-full bg-stone-900 px-3 py-1 text-xs font-semibold text-amber-300">
                                    ${{ service.price }}
                                </span>
                            </div>
                            <p class="mt-4 text-xs uppercase tracking-[0.16em] text-stone-500">
                                {{ service.duration_minutes + service.buffer_minutes }} min
                            </p>
                        </div>
                    </div>
                </SectionCard>

                <SectionCard class="bg-stone-950 text-stone-50">
                    <p class="text-xs font-semibold uppercase tracking-[0.24em] text-amber-300">Promociones</p>
                    <h2 class="mt-4 text-3xl font-semibold text-white">Lo que esta activo hoy</h2>
                    <div class="mt-6 space-y-4">
                        <div
                            v-for="promotion in activePromotions"
                            :key="promotion.id"
                            class="rounded-[1.75rem] bg-white/10 p-5"
                        >
                            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-amber-300">
                                {{ promotion.subtitle || 'Promo vigente' }}
                            </p>
                            <h3 class="mt-2 text-lg font-semibold text-white">{{ promotion.title }}</h3>
                            <p class="mt-2 text-sm leading-6 text-stone-300">{{ promotion.body }}</p>
                        </div>
                        <p v-if="!activePromotions.length" class="text-sm text-stone-300">
                            No hay promociones activas por ahora.
                        </p>
                    </div>
                </SectionCard>
            </div>
        </section>

        <section class="mx-auto max-w-7xl px-6 py-8">
            <div class="grid gap-6 lg:grid-cols-[0.85fr_1.15fr]">
                <SectionCard class="bg-white/95">
                    <p class="text-xs font-semibold uppercase tracking-[0.24em] text-amber-700">
                        {{ props.settings.business_name }}
                    </p>
                    <h2 class="mt-4 text-3xl font-semibold text-stone-950">{{ props.settings.landing_about_title }}</h2>
                    <p class="mt-4 leading-7 text-stone-700">{{ props.settings.landing_about_body }}</p>
                </SectionCard>

                <SectionCard>
                    <p class="text-xs font-semibold uppercase tracking-[0.24em] text-amber-700">Equipo</p>
                    <h2 class="mt-4 text-3xl font-semibold text-stone-950">Peluqueros con agenda flexible</h2>
                    <div class="mt-8 grid gap-4 md:grid-cols-3">
                        <div
                            v-for="barber in props.barbers"
                            :key="barber.id"
                            class="rounded-[1.75rem] border border-stone-200 bg-stone-50/80 p-5"
                        >
                            <div class="flex items-center gap-3">
                                <span class="h-3 w-3 rounded-full" :style="{ backgroundColor: barber.color }"></span>
                                <h3 class="text-lg font-semibold text-stone-900">{{ barber.display_name }}</h3>
                            </div>
                            <p class="mt-3 text-sm leading-6 text-stone-600">{{ barber.bio }}</p>
                            <Link
                                :href="`${route('booking.index')}?barber_id=${barber.id}`"
                                class="mt-5 inline-flex rounded-full bg-white px-4 py-2 text-sm font-semibold text-amber-800 shadow-sm"
                            >
                                Reservar con {{ barber.display_name }}
                            </Link>
                        </div>
                    </div>
                </SectionCard>
            </div>
        </section>
    </PublicLayout>
</template>
