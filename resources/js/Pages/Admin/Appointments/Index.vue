<script setup>
import SectionCard from '@/Components/SectionCard.vue';
import StatusBadge from '@/Components/StatusBadge.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';

const props = defineProps({
    appointments: Array,
    pendingAppointments: Array,
    barbers: Array,
});

const assignForm = useForm({
    barber_id: null,
});

const assign = (appointmentId, barberId) => {
    assignForm.barber_id = barberId;
    assignForm.post(route('appointments.assign', appointmentId), {
        preserveScroll: true,
        onFinish: () => {
            assignForm.reset();
        },
    });
};
</script>

<template>
    <Head title="Turnos" />

    <AuthenticatedLayout>
        <template #header>
            <div>
                <p class="mostache-kicker">Administracion</p>
                <h2 class="mt-2 font-serif text-3xl font-semibold text-stone-950">Gestion de turnos</h2>
                <p class="mt-3 max-w-2xl text-sm leading-7 text-stone-600">
                    Priorizado para revision y asignacion, no para simular un flujo de cliente.
                </p>
            </div>
        </template>

        <div class="mx-auto max-w-7xl space-y-6 px-4 py-8 sm:px-6 lg:px-8">
            <SectionCard class="bg-stone-950 text-stone-50">
                <p class="text-xs font-semibold uppercase tracking-[0.24em] text-[#d2b38c]">Pendientes</p>
                <h3 class="mt-3 font-serif text-2xl font-semibold text-white">Turnos sin asignar</h3>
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
                        <div class="mt-4 flex flex-wrap gap-3">
                            <button
                                v-for="barber in barbers"
                                :key="barber.id"
                                type="button"
                                class="mostache-button-secondary px-4 py-2 text-xs"
                                @click="assign(appointment.id, barber.id)"
                            >
                                Asignar a {{ barber.display_name }}
                            </button>
                        </div>
                    </div>
                    <p v-if="!pendingAppointments.length" class="text-sm text-stone-300">No hay turnos pendientes.</p>
                </div>
            </SectionCard>

            <SectionCard>
                <p class="mostache-kicker">Historial</p>
                <h3 class="mostache-title">Todos los turnos</h3>
                <div class="mostache-table-wrap mt-6 overflow-x-auto">
                    <table class="mostache-table min-w-full text-left text-sm">
                        <thead>
                            <tr>
                                <th class="px-4 py-4">Cliente</th>
                                <th class="px-4 py-4">Fecha</th>
                                <th class="px-4 py-4">Servicios</th>
                                <th class="px-4 py-4">Peluquero</th>
                                <th class="px-4 py-4">Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="appointment in appointments" :key="appointment.id">
                                <td class="px-4 py-4 font-medium text-stone-900">{{ appointment.customer_name_snapshot }}</td>
                                <td class="px-4 py-4 text-stone-600">{{ new Date(appointment.starts_at).toLocaleString('es-AR') }}</td>
                                <td class="px-4 py-4 text-stone-600">
                                    {{ appointment.services.map((service) => service.service_name_snapshot).join(', ') }}
                                </td>
                                <td class="px-4 py-4 text-stone-600">
                                    {{ appointment.barber?.display_name || appointment.requested_barber?.display_name || 'Sin asignar' }}
                                </td>
                                <td class="px-4 py-4"><StatusBadge :status="appointment.status" /></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </SectionCard>
        </div>
    </AuthenticatedLayout>
</template>
