<script setup>
import SectionCard from '@/Components/SectionCard.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { ref, watch } from 'vue';

const props = defineProps({
    promotions: Array,
});

const selectedPromotion = ref(null);

const form = useForm({
    title: '',
    subtitle: '',
    body: '',
    starts_on: '',
    ends_on: '',
    image_url: '',
    cta_label: '',
    cta_url: '',
    is_active: true,
    sort_order: 0,
});

watch(selectedPromotion, (promotion) => {
    form.defaults({
        title: promotion?.title || '',
        subtitle: promotion?.subtitle || '',
        body: promotion?.body || '',
        starts_on: promotion?.starts_on || '',
        ends_on: promotion?.ends_on || '',
        image_url: promotion?.image_url || '',
        cta_label: promotion?.cta_label || '',
        cta_url: promotion?.cta_url || '',
        is_active: promotion?.is_active ?? true,
        sort_order: promotion?.sort_order || 0,
    });
    form.reset();
});

const submit = () => {
    if (selectedPromotion.value) {
        form.put(route('admin.promotions.update', selectedPromotion.value.id));
        return;
    }

    form.post(route('admin.promotions.store'));
};
</script>

<template>
    <Head title="Promociones" />

    <AuthenticatedLayout>
        <template #header>
            <div>
                <p class="mostache-kicker">Administracion</p>
                <h2 class="mt-2 font-serif text-3xl font-semibold text-stone-950">Promociones</h2>
            </div>
        </template>

        <div class="mx-auto grid max-w-7xl gap-8 px-4 py-8 sm:px-6 lg:grid-cols-[0.95fr_1.05fr] lg:px-8">
            <SectionCard>
                <p class="mostache-kicker">Listado</p>
                <div class="mt-6 space-y-4">
                    <button
                        type="button"
                        class="mostache-empty w-full border-dashed text-left font-semibold"
                        @click="selectedPromotion = null"
                    >
                        Crear nueva promocion
                    </button>
                    <button
                        v-for="promotion in promotions"
                        :key="promotion.id"
                        type="button"
                        class="mostache-option w-full px-4 py-4"
                        @click="selectedPromotion = promotion"
                    >
                        <h3 class="text-lg font-semibold text-stone-900">{{ promotion.title }}</h3>
                        <p class="mt-1 text-sm text-stone-600">{{ promotion.subtitle }}</p>
                    </button>
                </div>
            </SectionCard>

            <SectionCard>
                <p class="mostache-kicker">
                    {{ selectedPromotion ? 'Edicion' : 'Nueva' }}
                </p>
                <h3 class="mostache-title">Configurar promocion</h3>
                <div class="mt-6 grid gap-4">
                    <div>
                        <label class="mostache-label" for="promotion-title">Titulo</label>
                        <input id="promotion-title" v-model="form.title" type="text" class="mostache-input" placeholder="Titulo" />
                    </div>
                    <div>
                        <label class="mostache-label" for="promotion-subtitle">Subtitulo</label>
                        <input id="promotion-subtitle" v-model="form.subtitle" type="text" class="mostache-input" placeholder="Subtitulo" />
                    </div>
                    <div>
                        <label class="mostache-label" for="promotion-body">Detalle</label>
                        <textarea id="promotion-body" v-model="form.body" rows="4" class="mostache-textarea" placeholder="Detalle"></textarea>
                    </div>
                    <div class="grid gap-4 md:grid-cols-3">
                        <div>
                            <label class="mostache-label" for="promotion-starts-on">Desde</label>
                            <input id="promotion-starts-on" v-model="form.starts_on" type="date" class="mostache-input" />
                        </div>
                        <div>
                            <label class="mostache-label" for="promotion-ends-on">Hasta</label>
                            <input id="promotion-ends-on" v-model="form.ends_on" type="date" class="mostache-input" />
                        </div>
                        <div>
                            <label class="mostache-label" for="promotion-sort-order">Orden</label>
                            <input id="promotion-sort-order" v-model="form.sort_order" type="number" class="mostache-input" placeholder="Orden" />
                        </div>
                    </div>
                    <div>
                        <label class="mostache-label" for="promotion-cta-label">Texto CTA</label>
                        <input id="promotion-cta-label" v-model="form.cta_label" type="text" class="mostache-input" placeholder="Texto CTA" />
                    </div>
                    <div>
                        <label class="mostache-label" for="promotion-cta-url">URL CTA</label>
                        <input id="promotion-cta-url" v-model="form.cta_url" type="text" class="mostache-input" placeholder="URL CTA" />
                    </div>
                    <label class="flex items-center gap-3 text-sm text-stone-700">
                        <input v-model="form.is_active" type="checkbox" class="mostache-check rounded border-stone-300" />
                        Promocion activa
                    </label>
                </div>
                <button
                    type="button"
                    class="mostache-button-dark mt-6"
                    @click="submit"
                >
                    {{ selectedPromotion ? 'Guardar promocion' : 'Crear promocion' }}
                </button>
            </SectionCard>
        </div>
    </AuthenticatedLayout>
</template>
