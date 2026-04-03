<script setup>
defineProps({
    slots: {
        type: Array,
        required: true,
    },
    modelValue: {
        type: String,
        default: '',
    },
    loading: {
        type: Boolean,
        default: false,
    },
});

const emit = defineEmits(['update:modelValue']);
</script>

<template>
    <div class="space-y-4">
        <p v-if="loading" class="text-sm text-stone-500">Buscando horarios disponibles...</p>

        <div v-else-if="slots.length" class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4">
            <button
                v-for="slot in slots"
                :key="slot.starts_at"
                type="button"
                @click="emit('update:modelValue', slot.starts_at)"
                :class="
                    modelValue === slot.starts_at
                        ? 'mostache-option-active text-stone-950'
                        : 'text-stone-900'
                "
                class="mostache-option px-4 py-3"
            >
                <div class="text-sm font-semibold">{{ slot.label }}</div>
                <div class="mt-1 text-xs opacity-80">
                    {{ slot.available_barbers }} disponible(s)
                </div>
            </button>
        </div>

        <div v-else class="mostache-empty">
            No hay horarios disponibles para esa combinacion.
        </div>
    </div>
</template>
