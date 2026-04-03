<script setup>
import SectionCard from '@/Components/SectionCard.vue';
import StatusBadge from '@/Components/StatusBadge.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';

defineProps({
    appointments: Array,
});

const cancelForm = useForm({
    reason: '',
});

const cancelAppointment = (appointmentId) => {
    cancelForm.patch(route('appointments.cancel', appointmentId), {
        preserveScroll: true,
        onFinish: () => cancelForm.reset(),
    });
};
</script>

<template>
    <Head title="Mis turnos" />

    <AuthenticatedLayout>
        <template #header>
            <div>
                <p class="mostache-kicker">Cliente</p>
                <h2 class="mt-2 font-serif text-3xl font-semibold text-stone-950">Mis turnos</h2>
                <p class="mt-3 max-w-2xl text-sm leading-7 text-stone-600">
                    Un seguimiento limpio de tu agenda, con el mismo tono sobrio del local.
                </p>
            </div>
        </template>

        <div class="mx-auto max-w-7xl space-y-6 px-4 py-8 sm:px-6 lg:px-8">
            <SectionCard v-if="appointments.length" class="bg-stone-950 text-stone-50">
                <div class="grid gap-4 md:grid-cols-3">
                    <div class="mostache-stat-card">
                        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#d2b38c]">Total</p>
                        <p class="mt-3 text-3xl font-black text-white">{{ appointments.length }}</p>
                    </div>
                    <div class="mostache-stat-card">
                        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#d2b38c]">Activos</p>
                        <p class="mt-3 text-3xl font-black text-white">
                            {{ appointments.filter((appointment) => ['pending', 'confirmed'].includes(appointment.status)).length }}
                        </p>
                    </div>
                    <div class="mostache-stat-card">
                        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#d2b38c]">Completados</p>
                        <p class="mt-3 text-3xl font-black text-white">
                            {{ appointments.filter((appointment) => appointment.status === 'completed').length }}
                        </p>
                    </div>
                </div>
            </SectionCard>

            <SectionCard v-for="appointment in appointments" :key="appointment.id">
                <div class="flex flex-col gap-4 rounded-[1.75rem] bg-stone-50/70 p-1 lg:flex-row lg:items-start lg:justify-between">
                    <div class="space-y-3">
                        <div class="flex flex-wrap items-center gap-3">
                            <StatusBadge :status="appointment.status" />
                            <p class="text-sm font-semibold text-stone-700">
                                {{ new Date(appointment.starts_at).toLocaleString('es-AR') }}
                            </p>
                        </div>
                        <h3 class="text-xl font-semibold text-stone-950">
                            {{ appointment.services.map((service) => service.service_name_snapshot).join(', ') }}
                        </h3>
                        <p class="text-sm text-stone-600">
                            Peluquero:
                            {{
                                appointment.barber?.display_name
                                    || appointment.requested_barber?.display_name
                                    || 'Sin asignar'
                            }}
                        </p>
                        <p class="text-sm text-stone-600">Total: ${{ appointment.total_price }}</p>
                    </div>

                    <div class="flex flex-wrap gap-3">
                        <button
                            v-if="['pending', 'confirmed'].includes(appointment.status)"
                            type="button"
                            class="mostache-button-danger"
                            @click="cancelAppointment(appointment.id)"
                        >
                            Cancelar
                        </button>
                    </div>
                </div>
            </SectionCard>

            <SectionCard v-if="!appointments.length">
                <div class="mostache-empty">
                    Aun no tienes turnos cargados.
                </div>
            </SectionCard>
        </div>
    </AuthenticatedLayout>
</template>
