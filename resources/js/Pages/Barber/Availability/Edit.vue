<script setup>
import SectionCard from '@/Components/SectionCard.vue';
import WeeklyHoursEditor from '@/Components/WeeklyHoursEditor.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';

const props = defineProps({
    barber: Object,
});

const normalizeHours = () =>
    Array.from({ length: 7 }, (_, dayOfWeek) => ({
        day_of_week: dayOfWeek,
        intervals: props.barber.availabilities
            .filter((item) => item.day_of_week === dayOfWeek)
            .map((item) => ({
                starts_at: item.starts_at.slice(0, 5),
                ends_at: item.ends_at.slice(0, 5),
            })),
    }));

const form = useForm({
    hours: normalizeHours(),
    blocks: props.barber.blocks.map((block) => ({
        starts_at: block.starts_at.slice(0, 16),
        ends_at: block.ends_at.slice(0, 16),
        reason: block.reason || '',
    })),
});

const addBlock = () => {
    form.blocks.push({
        starts_at: '',
        ends_at: '',
        reason: '',
    });
};

const removeBlock = (index) => {
    form.blocks.splice(index, 1);
};

const submit = () => {
    form.put(route('barber.availability.update'));
};
</script>

<template>
    <Head title="Mi disponibilidad" />

    <AuthenticatedLayout>
        <template #header>
            <div>
                <p class="mostache-kicker">Peluquero</p>
                <h2 class="mt-2 font-serif text-3xl font-semibold text-stone-950">Mi disponibilidad</h2>
            </div>
        </template>

        <div class="mx-auto max-w-7xl space-y-6 px-4 py-8 sm:px-6 lg:px-8">
            <SectionCard>
                <p class="mostache-kicker">Semana</p>
                <h3 class="mostache-title">Horarios habituales</h3>
                <div class="mt-6">
                    <WeeklyHoursEditor
                        v-model="form.hours"
                        :field-names="{ start: 'starts_at', end: 'ends_at' }"
                    />
                </div>
            </SectionCard>

            <SectionCard>
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <p class="mostache-kicker">Bloqueos</p>
                        <h3 class="mostache-title">Fechas no disponibles</h3>
                    </div>
                    <button
                        type="button"
                        class="mostache-button-outline"
                        @click="addBlock"
                    >
                        Agregar bloqueo
                    </button>
                </div>

                <div class="mt-6 space-y-4">
                    <div
                        v-for="(block, index) in form.blocks"
                        :key="index"
                        class="grid gap-3 rounded-[1.5rem] border border-stone-200 bg-stone-50/80 p-4 md:grid-cols-[1fr_1fr_1.4fr_auto]"
                    >
                        <input v-model="block.starts_at" type="datetime-local" class="mostache-input" />
                        <input v-model="block.ends_at" type="datetime-local" class="mostache-input" />
                        <input v-model="block.reason" type="text" class="mostache-input" placeholder="Motivo" />
                        <button
                            type="button"
                            class="mostache-button-danger"
                            @click="removeBlock(index)"
                        >
                            Quitar
                        </button>
                    </div>
                    <p v-if="!form.blocks.length" class="text-sm text-stone-500">No hay bloqueos cargados.</p>
                </div>

                <button
                    type="button"
                    class="mostache-button-dark mt-6"
                    @click="submit"
                >
                    Guardar disponibilidad
                </button>
            </SectionCard>
        </div>
    </AuthenticatedLayout>
</template>
