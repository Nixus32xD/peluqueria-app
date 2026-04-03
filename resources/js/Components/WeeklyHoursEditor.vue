<script setup>
const props = defineProps({
    modelValue: {
        type: Array,
        required: true,
    },
    fieldNames: {
        type: Object,
        default: () => ({
            start: 'opens_at',
            end: 'closes_at',
        }),
    },
});

const emit = defineEmits(['update:modelValue']);

const days = [
    { value: 0, label: 'Domingo' },
    { value: 1, label: 'Lunes' },
    { value: 2, label: 'Martes' },
    { value: 3, label: 'Miercoles' },
    { value: 4, label: 'Jueves' },
    { value: 5, label: 'Viernes' },
    { value: 6, label: 'Sabado' },
];

const update = (nextValue) => emit('update:modelValue', nextValue);

const addInterval = (dayOfWeek) => {
    update(
        props.modelValue.map((day) =>
            day.day_of_week === dayOfWeek
                ? {
                      ...day,
                      intervals: [
                          ...(day.intervals || []),
                          {
                              [props.fieldNames.start]: '09:00',
                              [props.fieldNames.end]: '18:00',
                          },
                      ],
                  }
                : day,
        ),
    );
};

const removeInterval = (dayOfWeek, index) => {
    update(
        props.modelValue.map((day) =>
            day.day_of_week === dayOfWeek
                ? {
                      ...day,
                      intervals: day.intervals.filter((_, intervalIndex) => intervalIndex !== index),
                  }
                : day,
        ),
    );
};

const updateInterval = (dayOfWeek, index, key, value) => {
    update(
        props.modelValue.map((day) =>
            day.day_of_week === dayOfWeek
                ? {
                      ...day,
                      intervals: day.intervals.map((interval, intervalIndex) =>
                          intervalIndex === index ? { ...interval, [key]: value } : interval,
                      ),
                  }
                : day,
        ),
    );
};
</script>

<template>
    <div class="space-y-4">
        <div
            v-for="day in days"
            :key="day.value"
            class="rounded-[1.75rem] border border-stone-200 bg-stone-50/80 p-4"
        >
            <div class="flex items-center justify-between gap-4">
                <div class="font-semibold text-stone-900">{{ day.label }}</div>
                <button
                    type="button"
                    class="mostache-button-outline"
                    @click="addInterval(day.value)"
                >
                    Agregar
                </button>
            </div>

            <div class="mt-4 space-y-3">
                <div
                    v-for="(interval, index) in modelValue.find((entry) => entry.day_of_week === day.value)?.intervals || []"
                    :key="`${day.value}-${index}`"
                    class="flex flex-col gap-3 rounded-[1.25rem] bg-white/90 p-3 md:flex-row md:items-center"
                >
                    <input
                        :value="interval[fieldNames.start]"
                        type="time"
                        class="mostache-input"
                        @input="updateInterval(day.value, index, fieldNames.start, $event.target.value)"
                    />
                    <span class="text-sm text-stone-500">a</span>
                    <input
                        :value="interval[fieldNames.end]"
                        type="time"
                        class="mostache-input"
                        @input="updateInterval(day.value, index, fieldNames.end, $event.target.value)"
                    />
                    <button
                        type="button"
                        class="mostache-button-danger"
                        @click="removeInterval(day.value, index)"
                    >
                        Quitar
                    </button>
                </div>
                <p
                    v-if="!(modelValue.find((entry) => entry.day_of_week === day.value)?.intervals || []).length"
                    class="text-sm text-stone-500"
                >
                    Sin horarios configurados.
                </p>
            </div>
        </div>
    </div>
</template>
