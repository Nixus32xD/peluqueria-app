<script setup>
import { computed } from 'vue';

const props = defineProps({
    services: {
        type: Array,
        required: true,
    },
    selectedServiceIds: {
        type: Array,
        required: true,
    },
    selectedBarber: {
        type: Object,
        default: null,
    },
    selectedSlot: {
        type: String,
        default: '',
    },
});

const selectedServices = computed(() =>
    props.services.filter((service) => props.selectedServiceIds.includes(service.id)),
);

const totalPrice = computed(() =>
    selectedServices.value.reduce((sum, service) => sum + Number(service.price), 0),
);

const totalMinutes = computed(() =>
    selectedServices.value.reduce(
        (sum, service) => sum + Number(service.duration_minutes) + Number(service.buffer_minutes),
        0,
    ),
);
</script>

<template>
    <div class="mostache-panel-dark space-y-4">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.25em] text-[#d2b38c]">Resumen</p>
            <h3 class="mt-2 font-serif text-2xl font-semibold text-white">Tu reserva</h3>
        </div>

        <div class="space-y-2 text-sm text-stone-300">
            <div class="flex items-center justify-between gap-4">
                <span>Servicios</span>
                <span class="text-right">{{ selectedServices.map((service) => service.name).join(', ') || 'Sin seleccionar' }}</span>
            </div>
            <div class="flex items-center justify-between gap-4">
                <span>Peluquero</span>
                <span>{{ selectedBarber?.display_name || 'Sin preferencia' }}</span>
            </div>
            <div class="flex items-center justify-between gap-4">
                <span>Horario</span>
                <span>{{ selectedSlot ? new Date(selectedSlot).toLocaleString('es-AR') : 'Sin elegir' }}</span>
            </div>
            <div class="flex items-center justify-between gap-4">
                <span>Duracion total</span>
                <span>{{ totalMinutes }} min</span>
            </div>
        </div>

        <div class="rounded-[1.75rem] border border-white/10 bg-white/10 px-4 py-4">
            <p class="text-xs uppercase tracking-[0.2em] text-[#d2b38c]">Total estimado</p>
            <p class="mt-1 text-3xl font-black text-[#f1dfc7]">${{ totalPrice }}</p>
        </div>
    </div>
</template>
