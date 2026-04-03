<script setup>
defineProps({
    barbers: {
        type: Array,
        required: true,
    },
    modelValue: {
        type: [Number, null],
        default: null,
    },
});

const emit = defineEmits(['update:modelValue']);
</script>

<template>
    <div class="grid gap-3 md:grid-cols-2">
        <button
            type="button"
            @click="emit('update:modelValue', null)"
            :class="modelValue === null ? 'mostache-option-active' : ''"
            class="mostache-option p-4"
        >
            <div class="font-semibold text-stone-900">Sin preferencia</div>
            <p class="mt-2 text-sm text-stone-600">
                El turno queda pendiente hasta que un peluquero disponible lo tome o el admin lo asigne.
            </p>
        </button>

        <button
            v-for="barber in barbers"
            :key="barber.id"
            type="button"
            @click="emit('update:modelValue', barber.id)"
            :class="modelValue === barber.id ? 'mostache-option-active' : ''"
            class="mostache-option p-4"
        >
            <div class="flex items-center gap-3">
                <span class="h-3 w-3 rounded-full" :style="{ backgroundColor: barber.color }"></span>
                <div class="font-semibold text-stone-900">{{ barber.display_name }}</div>
            </div>
            <p class="mt-2 text-sm text-stone-600">{{ barber.bio }}</p>
        </button>
    </div>
</template>
