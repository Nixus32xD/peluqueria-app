<script setup>
import SectionCard from '@/Components/SectionCard.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { ref, watch } from 'vue';

const props = defineProps({
    services: Array,
});

const selectedService = ref(null);

const form = useForm({
    name: '',
    description: '',
    duration_minutes: 30,
    buffer_minutes: 0,
    price: 0,
    is_active: true,
    sort_order: 0,
});

watch(selectedService, (service) => {
    form.defaults({
        name: service?.name || '',
        description: service?.description || '',
        duration_minutes: service?.duration_minutes || 30,
        buffer_minutes: service?.buffer_minutes || 0,
        price: service?.price || 0,
        is_active: service?.is_active ?? true,
        sort_order: service?.sort_order || 0,
    });
    form.reset();
});

const submit = () => {
    if (selectedService.value) {
        form.put(route('admin.services.update', selectedService.value.id));
        return;
    }

    form.post(route('admin.services.store'));
};
</script>

<template>
    <Head title="Servicios" />

    <AuthenticatedLayout>
        <template #header>
            <div>
                <p class="mostache-kicker">Administracion</p>
                <h2 class="mt-2 font-serif text-3xl font-semibold text-stone-950">Servicios y precios</h2>
            </div>
        </template>

        <div class="mx-auto grid max-w-7xl gap-8 px-4 py-8 sm:px-6 lg:grid-cols-[0.95fr_1.05fr] lg:px-8">
            <SectionCard>
                <p class="mostache-kicker">Catalogo</p>
                <div class="mt-6 space-y-4">
                    <button
                        type="button"
                        class="mostache-empty w-full border-dashed text-left font-semibold"
                        @click="selectedService = null"
                    >
                        Crear nuevo servicio
                    </button>
                    <button
                        v-for="service in services"
                        :key="service.id"
                        type="button"
                        class="mostache-option w-full px-4 py-4"
                        @click="selectedService = service"
                    >
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <h3 class="text-lg font-semibold text-stone-900">{{ service.name }}</h3>
                                <p class="mt-1 text-sm text-stone-600">{{ service.description }}</p>
                            </div>
                            <span class="rounded-full bg-stone-950 px-3 py-1 text-xs font-semibold text-[#f1dfc7]">${{ service.price }}</span>
                        </div>
                    </button>
                </div>
            </SectionCard>

            <SectionCard>
                <p class="mostache-kicker">
                    {{ selectedService ? 'Edicion' : 'Nuevo' }}
                </p>
                <h3 class="mostache-title">
                    {{ selectedService ? selectedService.name : 'Crear servicio' }}
                </h3>
                <div class="mt-6 grid gap-4">
                    <div>
                        <label class="mostache-label" for="service-name">Nombre del servicio</label>
                        <input id="service-name" v-model="form.name" type="text" class="mostache-input" placeholder="Nombre" />
                    </div>
                    <div>
                        <label class="mostache-label" for="service-description">Descripcion</label>
                        <textarea id="service-description" v-model="form.description" rows="3" class="mostache-textarea" placeholder="Descripcion"></textarea>
                    </div>
                    <div class="grid gap-4 md:grid-cols-4">
                        <div>
                            <label class="mostache-label" for="service-duration">Duracion</label>
                            <input id="service-duration" v-model="form.duration_minutes" type="number" class="mostache-input" placeholder="Duracion" />
                        </div>
                        <div>
                            <label class="mostache-label" for="service-buffer">Buffer</label>
                            <input id="service-buffer" v-model="form.buffer_minutes" type="number" class="mostache-input" placeholder="Buffer" />
                        </div>
                        <div>
                            <label class="mostache-label" for="service-price">Precio</label>
                            <input id="service-price" v-model="form.price" type="number" class="mostache-input" placeholder="Precio" />
                        </div>
                        <div>
                            <label class="mostache-label" for="service-sort-order">Orden</label>
                            <input id="service-sort-order" v-model="form.sort_order" type="number" class="mostache-input" placeholder="Orden" />
                        </div>
                    </div>
                    <label class="flex items-center gap-3 text-sm text-stone-700">
                        <input v-model="form.is_active" type="checkbox" class="mostache-check rounded border-stone-300" />
                        Servicio activo
                    </label>
                </div>
                <button
                    type="button"
                    class="mostache-button-dark mt-6"
                    @click="submit"
                >
                    {{ selectedService ? 'Guardar cambios' : 'Crear servicio' }}
                </button>
            </SectionCard>
        </div>
    </AuthenticatedLayout>
</template>
