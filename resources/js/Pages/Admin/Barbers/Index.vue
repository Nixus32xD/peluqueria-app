<script setup>
import SectionCard from '@/Components/SectionCard.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { ref, watch } from 'vue';

const props = defineProps({
    barbers: Array,
    services: Array,
});

const selectedBarber = ref(null);

const form = useForm({
    name: '',
    display_name: '',
    email: '',
    phone: '',
    bio: '',
    color: '#0f766e',
    accepts_pending_appointments: true,
    active: true,
    sort_order: 0,
    service_ids: [],
    password: '',
});

watch(selectedBarber, (barber) => {
    form.defaults({
        name: barber?.user?.name || '',
        display_name: barber?.display_name || '',
        email: barber?.user?.email || '',
        phone: barber?.user?.phone || '',
        bio: barber?.bio || '',
        color: barber?.color || '#0f766e',
        accepts_pending_appointments: barber?.accepts_pending_appointments ?? true,
        active: barber?.active ?? true,
        sort_order: barber?.sort_order || 0,
        service_ids: barber?.services?.map((service) => service.id) || [],
        password: '',
    });
    form.reset();
});

const submit = () => {
    if (selectedBarber.value) {
        form.put(route('admin.barbers.update', selectedBarber.value.id));
        return;
    }

    form.post(route('admin.barbers.store'));
};

const toggleService = (serviceId) => {
    form.service_ids = form.service_ids.includes(serviceId)
        ? form.service_ids.filter((id) => id !== serviceId)
        : [...form.service_ids, serviceId];
};
</script>

<template>
    <Head title="Barberos" />

    <AuthenticatedLayout>
        <template #header>
            <div>
                <p class="mostache-kicker">Administracion</p>
                <h2 class="mt-2 font-serif text-3xl font-semibold text-stone-950">Gestion de peluqueros</h2>
            </div>
        </template>

        <div class="mx-auto grid max-w-7xl gap-8 px-4 py-8 sm:px-6 lg:grid-cols-[0.95fr_1.05fr] lg:px-8">
            <SectionCard>
                <p class="mostache-kicker">Equipo</p>
                <div class="mt-6 space-y-4">
                    <button
                        type="button"
                        class="mostache-empty w-full border-dashed text-left font-semibold"
                        @click="selectedBarber = null"
                    >
                        Crear nuevo peluquero
                    </button>
                    <button
                        v-for="barber in barbers"
                        :key="barber.id"
                        type="button"
                        class="mostache-option w-full px-4 py-4"
                        @click="selectedBarber = barber"
                    >
                        <div class="flex items-center gap-3">
                            <span class="h-3 w-3 rounded-full" :style="{ backgroundColor: barber.color }"></span>
                            <div>
                                <h3 class="text-lg font-semibold text-stone-900">{{ barber.display_name }}</h3>
                                <p class="text-sm text-stone-600">{{ barber.user.email }}</p>
                            </div>
                        </div>
                    </button>
                </div>
            </SectionCard>

            <SectionCard>
                <p class="mostache-kicker">
                    {{ selectedBarber ? 'Edicion' : 'Nuevo' }}
                </p>
                <h3 class="mostache-title">Ficha del peluquero</h3>
                <div class="mt-6 grid gap-4 md:grid-cols-2">
                    <div>
                        <label class="mostache-label" for="barber-name">Nombre completo</label>
                        <input id="barber-name" v-model="form.name" type="text" class="mostache-input" placeholder="Nombre completo" />
                    </div>
                    <div>
                        <label class="mostache-label" for="barber-display-name">Nombre visible</label>
                        <input id="barber-display-name" v-model="form.display_name" type="text" class="mostache-input" placeholder="Nombre visible" />
                    </div>
                    <div>
                        <label class="mostache-label" for="barber-email">Email</label>
                        <input id="barber-email" v-model="form.email" type="email" class="mostache-input" placeholder="Email" />
                    </div>
                    <div>
                        <label class="mostache-label" for="barber-phone">Telefono</label>
                        <input id="barber-phone" v-model="form.phone" type="text" class="mostache-input" placeholder="Telefono" />
                    </div>
                    <div>
                        <label class="mostache-label" for="barber-color">Color</label>
                        <input id="barber-color" v-model="form.color" type="text" class="mostache-input" placeholder="Color" />
                    </div>
                    <div>
                        <label class="mostache-label" for="barber-sort-order">Orden</label>
                        <input id="barber-sort-order" v-model="form.sort_order" type="number" class="mostache-input" placeholder="Orden" />
                    </div>
                </div>
                <div class="mt-4">
                    <label class="mostache-label" for="barber-bio">Bio</label>
                    <textarea id="barber-bio" v-model="form.bio" rows="3" class="mostache-textarea block w-full" placeholder="Bio"></textarea>
                </div>
                <div class="mt-4">
                    <label class="mostache-label" for="barber-password">Password</label>
                    <input id="barber-password" v-model="form.password" type="password" class="mostache-input block w-full" placeholder="Password" />
                </div>

                <div class="mt-6">
                    <label class="mostache-label">Servicios habilitados</label>
                    <div class="mt-3 grid gap-3 md:grid-cols-2">
                        <button
                            v-for="service in services"
                            :key="service.id"
                            type="button"
                            @click="toggleService(service.id)"
                            :class="form.service_ids.includes(service.id) ? 'mostache-option-active' : ''"
                            class="mostache-option px-4 py-3"
                        >
                            <div class="font-semibold text-stone-900">{{ service.name }}</div>
                            <div class="text-sm text-stone-600">${{ service.price }}</div>
                        </button>
                    </div>
                </div>

                <div class="mt-6 flex flex-wrap gap-4">
                    <label class="flex items-center gap-3 text-sm text-stone-700">
                        <input v-model="form.accepts_pending_appointments" type="checkbox" class="mostache-check rounded border-stone-300" />
                        Toma pendientes
                    </label>
                    <label class="flex items-center gap-3 text-sm text-stone-700">
                        <input v-model="form.active" type="checkbox" class="mostache-check rounded border-stone-300" />
                        Activo
                    </label>
                </div>

                <button
                    type="button"
                    class="mostache-button-dark mt-6"
                    @click="submit"
                >
                    {{ selectedBarber ? 'Guardar cambios' : 'Crear peluquero' }}
                </button>
            </SectionCard>
        </div>
    </AuthenticatedLayout>
</template>
