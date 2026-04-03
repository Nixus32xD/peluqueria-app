<script setup>
import { computed } from 'vue';

const props = defineProps({
    inverted: {
        type: Boolean,
        default: false,
    },
    compact: {
        type: Boolean,
        default: false,
    },
});

const markClasses = computed(() =>
    props.inverted
        ? 'bg-amber-300 text-stone-950 shadow-amber-950/10'
        : 'bg-stone-950 text-amber-300 shadow-stone-950/10',
);

const eyebrowClasses = computed(() => (props.inverted ? 'text-stone-300' : 'text-stone-500'));
const nameClasses = computed(() => (props.inverted ? 'text-white' : 'text-stone-950'));
</script>

<template>
    <div class="inline-flex items-center gap-3">
        <span
            :class="[
                'flex h-11 w-11 items-center justify-center rounded-2xl text-sm font-black uppercase tracking-[0.28em] shadow-lg',
                markClasses,
            ]"
        >
            M
        </span>
        <div v-if="!compact" class="leading-none">
            <p :class="['text-[0.65rem] font-semibold uppercase tracking-[0.34em]', eyebrowClasses]">Barber studio</p>
            <p :class="['mt-1 font-serif text-2xl font-semibold tracking-[0.08em]', nameClasses]">MOUSTACHE BARBER CLUB</p>
        </div>
    </div>
</template>
