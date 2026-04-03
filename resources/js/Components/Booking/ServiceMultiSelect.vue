<script setup>
defineProps({
    services: {
        type: Array,
        required: true,
    },
    modelValue: {
        type: Array,
        required: true,
    },
});

const emit = defineEmits(['update:modelValue']);
</script>

<template>
    <div class="grid gap-3 md:grid-cols-2">
        <button
            v-for="service in services"
            :key="service.id"
            type="button"
            @click="
                emit(
                    'update:modelValue',
                    modelValue.includes(service.id)
                        ? modelValue.filter((id) => id !== service.id)
                        : [...modelValue, service.id],
                )
            "
            :class="
                modelValue.includes(service.id)
                    ? 'mostache-option-active'
                    : ''
            "
            class="mostache-option p-4"
        >
            <div class="flex items-start justify-between gap-3">
                <div>
                    <h3 class="font-semibold text-stone-900">{{ service.name }}</h3>
                    <p class="mt-1 text-sm text-stone-600">{{ service.description }}</p>
                </div>
                <span class="rounded-full bg-stone-950 px-3 py-1 text-xs font-semibold text-[#f1dfc7]">
                    ${{ service.price }}
                </span>
            </div>
            <p class="mt-4 text-xs font-semibold uppercase tracking-[0.18em] text-stone-500">
                {{ service.duration_minutes + service.buffer_minutes }} min
            </p>
        </button>
    </div>
</template>
