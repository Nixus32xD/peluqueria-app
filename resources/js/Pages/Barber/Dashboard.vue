<script setup>
import SectionCard from '@/Components/SectionCard.vue';
import StatusBadge from '@/Components/StatusBadge.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, router } from '@inertiajs/vue3';

defineProps({
    barber: Object,
    appointments: Array,
    pendingAppointments: Array,
});

const assignAppointment = (appointmentId) => {
    router.post(route('appointments.assign', appointmentId), {}, { preserveScroll: true });
};

const updateOutcome = (appointmentId, status) => {
    router.patch(
        route('appointments.complete', appointmentId),
        { status },
        { preserveScroll: true },
    );
};
</script>

<template>
    <Head title="Panel barber" />

    <AuthenticatedLayout>
        <template #header>
            <div>
                <p class="mostache-kicker">Peluquero</p>
                <h2 class="mt-2 font-serif text-3xl font-semibold text-stone-950">{{ barber.display_name }}</h2>
                <p class="mt-3 max-w-2xl text-sm leading-7 text-stone-600">
                    Agenda sobria, foco en turnos del dia y pendientes compatibles.
                </p>
            </div>
        </template>

        <div class="mx-auto grid max-w-7xl gap-8 px-4 py-8 sm:px-6 lg:grid-cols-[1.05fr_0.95fr] lg:px-8">
            <div class="space-y-6">
                <SectionCard>
                    <p class="mostache-kicker">Agenda</p>
                    <h3 class="mostache-title">Proximos turnos</h3>
                    <div class="mt-6 space-y-4">
                        <div
                            v-for="appointment in appointments"
                            :key="appointment.id"
                            class="rounded-[1.75rem] border border-stone-200 bg-stone-50/80 p-4"
                        >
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
                            <div
                                v-if="appointment.status === 'confirmed'"
                                class="mt-4 flex flex-wrap gap-2"
                            >
                                <button
                                    type="button"
                                    class="mostache-button-success"
                                    @click="updateOutcome(appointment.id, 'completed')"
                                >
                                    Completar
                                </button>
                                <button
                                    type="button"
                                    class="mostache-button-danger"
                                    @click="updateOutcome(appointment.id, 'no_show')"
                                >
                                    No asistio
                                </button>
                            </div>
                        </div>
                        <p v-if="!appointments.length" class="text-sm text-stone-500">No tienes turnos proximos.</p>
                    </div>
                </SectionCard>
            </div>

            <div class="space-y-6">
                <SectionCard class="bg-stone-950 text-stone-50">
                    <p class="text-xs font-semibold uppercase tracking-[0.24em] text-[#d2b38c]">Pendientes</p>
                    <h3 class="mt-3 font-serif text-2xl font-semibold text-white">Turnos para tomar</h3>
                    <div class="mt-6 space-y-4">
                        <div
                            v-for="appointment in pendingAppointments"
                            :key="appointment.id"
                            class="rounded-[1.75rem] border border-white/10 bg-white/10 p-4"
                        >
                            <div class="flex flex-wrap items-center gap-3">
                                <StatusBadge :status="appointment.status" />
                                <p class="text-sm font-semibold text-stone-200">
                                    {{ new Date(appointment.starts_at).toLocaleString('es-AR') }}
                                </p>
                            </div>
                            <h4 class="mt-3 text-lg font-semibold text-white">{{ appointment.customer_name_snapshot }}</h4>
                            <p class="mt-1 text-sm text-stone-300">
                                {{ appointment.services.map((service) => service.service_name_snapshot).join(', ') }}
                            </p>
                            <button
                                type="button"
                                class="mostache-button-primary mt-4"
                                @click="assignAppointment(appointment.id)"
                            >
                                Tomar turno
                            </button>
                        </div>
                        <p v-if="!pendingAppointments.length" class="text-sm text-stone-300">
                            No hay pendientes compatibles por ahora.
                        </p>
                    </div>
                </SectionCard>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
