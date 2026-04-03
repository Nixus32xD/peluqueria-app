<script setup>
import SectionCard from '@/Components/SectionCard.vue';
import StatusBadge from '@/Components/StatusBadge.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    stats: Object,
    nextAppointments: Array,
});

const statsCards = computed(() => [
    {
        key: 'today',
        label: 'Turnos de hoy',
        value: props.stats.today,
    },
    {
        key: 'pending',
        label: 'Pendientes',
        value: props.stats.pending,
    },
    {
        key: 'confirmed',
        label: 'Confirmados',
        value: props.stats.confirmed,
    },
    {
        key: 'barbers',
        label: 'Peluqueros activos',
        value: props.stats.barbers,
    },
    {
        key: 'services',
        label: 'Servicios',
        value: props.stats.services,
    },
    {
        key: 'promotions',
        label: 'Promociones',
        value: props.stats.promotions,
    },
]);

const quickActions = [
    {
        label: 'Revisar turnos',
        href: route('admin.appointments.index'),
        description: 'Ver pendientes, asignar y seguir la agenda del dia.',
    },
    {
        label: 'Editar servicios',
        href: route('admin.services.index'),
        description: 'Actualizar precios, duraciones y orden de la carta.',
    },
    {
        label: 'Gestionar promos',
        href: route('admin.promotions.index'),
        description: 'Mantener visible solo lo que realmente esta vigente.',
    },
    {
        label: 'Ajustar sitio',
        href: route('admin.site.edit'),
        description: 'Corregir textos, CTA y horarios visibles del sitio.',
    },
];
</script>

<template>
    <Head title="Admin" />

    <AuthenticatedLayout>
        <template #header>
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.24em] text-amber-700">Administracion</p>
                <h2 class="mt-2 text-3xl font-semibold text-stone-950">Panel de control</h2>
            </div>
        </template>

        <div class="mx-auto max-w-7xl space-y-6 px-4 py-8 sm:px-6 lg:px-8">
            <div class="grid gap-6 xl:grid-cols-[1.15fr_0.85fr]">
                <SectionCard class="overflow-hidden bg-stone-950 text-stone-50">
                    <p class="text-xs font-semibold uppercase tracking-[0.24em] text-amber-300">MOUSTACHE BARBER CLUB</p>
                    <h3 class="mt-3 text-3xl font-semibold text-white">Revision general del negocio</h3>
                    <p class="mt-4 max-w-2xl text-sm leading-7 mostache-muted-light-strong">
                        Como dueno entras directo a control y seguimiento: turnos, equipo, precios, promociones y contenido del sitio.
                    </p>
                    <div class="mt-8 grid gap-4 md:grid-cols-3">
                        <div
                            v-for="card in statsCards"
                            :key="card.key"
                            class="mostache-dark-card p-5"
                        >
                            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-stone-200">{{ card.label }}</p>
                            <p class="mt-3 text-3xl font-black text-white">{{ card.value }}</p>
                        </div>
                    </div>
                </SectionCard>

                <SectionCard>
                    <p class="text-xs font-semibold uppercase tracking-[0.24em] text-amber-700">Accesos rapidos</p>
                    <h3 class="mt-3 text-2xl font-semibold text-stone-950">Ir directo a lo importante</h3>
                    <div class="mt-6 space-y-3">
                        <Link
                            v-for="action in quickActions"
                            :key="action.label"
                            :href="action.href"
                            class="block rounded-[1.75rem] border border-stone-200 bg-stone-50/80 p-4 transition hover:border-amber-300 hover:bg-white"
                        >
                            <p class="text-sm font-semibold text-stone-950">{{ action.label }}</p>
                            <p class="mt-2 text-sm leading-6 text-stone-600">{{ action.description }}</p>
                        </Link>
                    </div>
                </SectionCard>
            </div>

            <SectionCard>
                <p class="text-xs font-semibold uppercase tracking-[0.24em] text-amber-700">Agenda</p>
                <h3 class="mt-3 text-2xl font-semibold text-stone-950">Proximos turnos</h3>
                <div class="mt-6 space-y-4">
                    <div
                        v-for="appointment in nextAppointments"
                        :key="appointment.id"
                        class="flex flex-col gap-3 rounded-2xl border border-stone-200 p-4 lg:flex-row lg:items-center lg:justify-between"
                    >
                        <div>
                            <div class="flex flex-wrap items-center gap-3">
                                <StatusBadge :status="appointment.status" />
                                <p class="text-sm font-semibold text-stone-700">
                                    {{ new Date(appointment.starts_at).toLocaleString('es-AR') }}
                                </p>
                            </div>
                            <h4 class="mt-3 text-lg font-semibold text-stone-950">{{ appointment.customer_name_snapshot }}</h4>
                            <p class="mt-1 text-sm text-stone-600">
                                {{ appointment.services.map((service) => service.service_name_snapshot).join(', ') }}
                            </p>
                        </div>
                        <p class="text-sm font-semibold text-stone-700">
                            {{ appointment.barber?.display_name || 'Sin asignar' }}
                        </p>
                    </div>
                </div>
                <p v-if="!nextAppointments.length" class="mt-4 text-sm text-stone-500">
                    No hay turnos cargados para mostrar en la agenda proxima.
                </p>
            </SectionCard>
        </div>
    </AuthenticatedLayout>
</template>
