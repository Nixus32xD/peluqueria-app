<script setup>
import { computed } from 'vue';

const props = defineProps({
    status: {
        type: String,
        required: true,
    },
});

const classes = computed(() => {
    return {
        pending: 'border border-[#d7b489] bg-[#f1dfc7] text-[#8d4c23]',
        confirmed: 'border border-[#9bb5a7] bg-[#dce6df] text-[#365948]',
        cancelled: 'border border-stone-300 bg-stone-200 text-stone-700',
        completed: 'border border-[#c7ad88] bg-[#ede3d3] text-stone-800',
        rejected: 'border border-[#d3a79d] bg-[#f3ddd8] text-[#8e5143]',
        no_show: 'border border-[#d3a79d] bg-[#efe1db] text-[#7a4a3e]',
    }[props.status] ?? 'border border-stone-300 bg-stone-200 text-stone-700';
});

const label = computed(() => {
    return {
        pending: 'Pendiente',
        confirmed: 'Confirmado',
        cancelled: 'Cancelado',
        completed: 'Completado',
        rejected: 'Rechazado',
        no_show: 'No asistio',
    }[props.status] ?? props.status;
});
</script>

<template>
    <span :class="classes" class="inline-flex rounded-full px-3 py-1 text-xs font-semibold uppercase tracking-[0.2em]">
        {{ label }}
    </span>
</template>
