<script setup>
import BookingSummary from '@/Components/Booking/BookingSummary.vue';
import BarberSelect from '@/Components/Booking/BarberSelect.vue';
import ServiceMultiSelect from '@/Components/Booking/ServiceMultiSelect.vue';
import SlotGrid from '@/Components/Booking/SlotGrid.vue';
import SectionCard from '@/Components/SectionCard.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import axios from 'axios';
import { Head, useForm } from '@inertiajs/vue3';
import { computed, onMounted, ref, watch } from 'vue';

const props = defineProps({
    settings: Object,
    services: Array,
    barbers: Array,
    selectedServiceIds: Array,
    selectedBarberId: Number,
});

const tomorrow = new Date();
tomorrow.setDate(tomorrow.getDate() + 1);

const selectedDate = ref(tomorrow.toISOString().slice(0, 10));
const slots = ref([]);
const loadingSlots = ref(false);

const form = useForm({
    services: props.selectedServiceIds || [],
    requested_barber_id: props.selectedBarberId ?? null,
    starts_at: '',
    notes: '',
});

const compatibleBarbers = computed(() => {
    if (!form.services.length) {
        return props.barbers;
    }

    return props.barbers.filter((barber) =>
        form.services.every((serviceId) => barber.service_ids.includes(serviceId)),
    );
});

const selectedBarber = computed(() =>
    compatibleBarbers.value.find((barber) => barber.id === form.requested_barber_id) ?? null,
);

const loadSlots = async () => {
    form.starts_at = '';
    slots.value = [];

    if (!form.services.length || !selectedDate.value) {
        return;
    }

    loadingSlots.value = true;

    try {
        const { data } = await axios.get(route('booking.availability'), {
            params: {
                date: selectedDate.value,
                services: form.services,
                barber_id: form.requested_barber_id,
            },
        });

        slots.value = data.slots;
    } finally {
        loadingSlots.value = false;
    }
};

watch(
    () => form.services,
    () => {
        if (
            form.requested_barber_id &&
            !compatibleBarbers.value.some((barber) => barber.id === form.requested_barber_id)
        ) {
            form.requested_barber_id = null;
        }

        loadSlots();
    },
    { deep: true },
);

watch(() => form.requested_barber_id, loadSlots);
watch(selectedDate, loadSlots);

onMounted(loadSlots);

const submit = () => {
    form.post(route('appointments.store'));
};
</script>

<template>
    <Head title="Reservar turno" />

    <AuthenticatedLayout>
        <template #header>
            <div>
                <p class="mostache-kicker">Reserva online</p>
                <h2 class="mt-2 font-serif text-3xl font-semibold text-stone-950">Solicitar turno</h2>
                <p class="mt-3 max-w-2xl text-sm leading-7 text-stone-600">
                    Elegi servicio, peluquero y horario con una estetica mas alineada al local: sobria, calida y clara.
                </p>
            </div>
        </template>

        <div class="mx-auto grid max-w-7xl gap-8 px-4 py-8 sm:px-6 lg:grid-cols-[1.1fr_0.9fr] lg:px-8">
            <div class="space-y-6">
                <SectionCard>
                    <p class="mostache-kicker">Paso 1</p>
                    <h3 class="mostache-title">Elige servicios</h3>
                    <p class="mostache-lead mt-2">Puedes combinar varios servicios dentro del mismo turno.</p>
                    <div class="mt-6">
                        <ServiceMultiSelect v-model="form.services" :services="services" />
                        <p v-if="form.errors.services" class="mt-3 text-sm text-rose-700">{{ form.errors.services }}</p>
                    </div>
                </SectionCard>

                <SectionCard>
                    <p class="mostache-kicker">Paso 2</p>
                    <h3 class="mostache-title">Elige peluquero o deja sin preferencia</h3>
                    <div class="mt-6">
                        <BarberSelect v-model="form.requested_barber_id" :barbers="compatibleBarbers" />
                    </div>
                </SectionCard>

                <SectionCard>
                    <p class="mostache-kicker">Paso 3</p>
                    <h3 class="mostache-title">Fecha y horario</h3>
                    <div class="mt-6 space-y-6">
                        <div>
                            <label class="text-sm font-semibold text-stone-700">Fecha</label>
                            <input v-model="selectedDate" type="date" class="mostache-input mt-2" />
                        </div>
                        <SlotGrid v-model="form.starts_at" :slots="slots" :loading="loadingSlots" />
                        <p v-if="form.errors.starts_at" class="text-sm text-rose-700">{{ form.errors.starts_at }}</p>
                    </div>
                </SectionCard>

                <SectionCard>
                    <p class="mostache-kicker">Paso 4</p>
                    <h3 class="mostache-title">Notas</h3>
                    <textarea
                        v-model="form.notes"
                        rows="4"
                        class="mostache-textarea mt-6"
                        placeholder="Algo que quieras aclarar para el turno"
                    ></textarea>
                </SectionCard>
            </div>

            <div class="space-y-6">
                <BookingSummary
                    :services="services"
                    :selected-service-ids="form.services"
                    :selected-barber="selectedBarber"
                    :selected-slot="form.starts_at"
                />

                <SectionCard class="bg-stone-950 text-stone-50">
                    <p class="text-sm leading-7 mostache-muted-light-strong">
                        Si eliges un peluquero especifico y el horario esta libre, el turno queda confirmado. Si reservas sin preferencia, el turno queda pendiente hasta asignacion manual.
                    </p>
                    <button
                        type="button"
                        class="mostache-button-primary mt-6 w-full py-4"
                        :disabled="form.processing || !form.services.length || !form.starts_at"
                        @click="submit"
                    >
                        Confirmar solicitud
                    </button>
                </SectionCard>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
