<script setup>
import SectionCard from '@/Components/SectionCard.vue';
import WeeklyHoursEditor from '@/Components/WeeklyHoursEditor.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';

const props = defineProps({
    settings: Object,
    businessHours: Array,
    dayExceptions: Array,
});

const businessHoursForm = useForm({
    hours: Array.from({ length: 7 }, (_, dayOfWeek) => ({
        day_of_week: dayOfWeek,
        intervals: props.businessHours
            .filter((item) => item.day_of_week === dayOfWeek)
            .map((item) => ({
                opens_at: item.opens_at.slice(0, 5),
                closes_at: item.closes_at.slice(0, 5),
            })),
    })),
});

const dayExceptionsForm = useForm({
    exceptions: props.dayExceptions.map((exception) => ({
        exception_date: String(exception.exception_date).slice(0, 10),
        is_closed: Boolean(exception.is_closed),
        opens_at: exception.opens_at ? exception.opens_at.slice(0, 5) : '',
        closes_at: exception.closes_at ? exception.closes_at.slice(0, 5) : '',
        reason: exception.reason || '',
    })),
});

const settingsForm = useForm({
    business_name: props.settings.business_name,
    tagline: props.settings.tagline || '',
    description: props.settings.description || '',
    address_line: props.settings.address_line,
    city: props.settings.city,
    state: props.settings.state,
    whatsapp_url: props.settings.whatsapp_url || '',
    instagram_url: props.settings.instagram_url || '',
    facebook_url: props.settings.facebook_url || '',
    map_url: props.settings.map_url || '',
    booking_cta_text: props.settings.booking_cta_text,
    landing_hero_title: props.settings.landing_hero_title,
    landing_hero_subtitle: props.settings.landing_hero_subtitle || '',
    landing_about_title: props.settings.landing_about_title || '',
    landing_about_body: props.settings.landing_about_body || '',
    slot_interval_minutes: props.settings.slot_interval_minutes,
    booking_horizon_days: props.settings.booking_horizon_days,
    min_notice_minutes: props.settings.min_notice_minutes,
    cancellation_notice_minutes: props.settings.cancellation_notice_minutes,
    auto_confirm_specific_barber: props.settings.auto_confirm_specific_barber,
    timezone: props.settings.timezone,
});

const saveSettings = () => {
    settingsForm.put(route('admin.site.update'));
};

const saveHours = () => {
    businessHoursForm.put(route('admin.business-hours.update'));
};

const addException = () => {
    dayExceptionsForm.exceptions.push({
        exception_date: '',
        is_closed: true,
        opens_at: '',
        closes_at: '',
        reason: '',
    });
};

const removeException = (index) => {
    dayExceptionsForm.exceptions.splice(index, 1);
};

const saveExceptions = () => {
    dayExceptionsForm.put(route('admin.day-exceptions.update'));
};
</script>

<template>
    <Head title="Sitio" />

    <AuthenticatedLayout>
        <template #header>
            <div>
                <p class="mostache-kicker">Administracion</p>
                <h2 class="mt-2 font-serif text-3xl font-semibold text-stone-950">Sitio y negocio</h2>
            </div>
        </template>

        <div class="mx-auto max-w-7xl space-y-6 px-4 py-8 sm:px-6 lg:px-8">
            <SectionCard>
                <p class="mostache-kicker">Landing</p>
                <h3 class="mostache-title">Contenido visible</h3>
                <div class="mt-6 grid gap-4 md:grid-cols-2">
                    <div>
                        <label class="mostache-label" for="site-business-name">Nombre del negocio</label>
                        <input id="site-business-name" v-model="settingsForm.business_name" type="text" class="mostache-input" placeholder="Nombre" />
                    </div>
                    <div>
                        <label class="mostache-label" for="site-tagline">Bajada</label>
                        <input id="site-tagline" v-model="settingsForm.tagline" type="text" class="mostache-input" placeholder="Bajada" />
                    </div>
                    <div>
                        <label class="mostache-label" for="site-address">Direccion</label>
                        <input id="site-address" v-model="settingsForm.address_line" type="text" class="mostache-input" placeholder="Direccion" />
                    </div>
                    <div>
                        <label class="mostache-label" for="site-city">Ciudad</label>
                        <input id="site-city" v-model="settingsForm.city" type="text" class="mostache-input" placeholder="Ciudad" />
                    </div>
                    <div>
                        <label class="mostache-label" for="site-state">Provincia</label>
                        <input id="site-state" v-model="settingsForm.state" type="text" class="mostache-input" placeholder="Provincia" />
                    </div>
                    <div>
                        <label class="mostache-label" for="site-cta">CTA principal</label>
                        <input id="site-cta" v-model="settingsForm.booking_cta_text" type="text" class="mostache-input" placeholder="CTA" />
                    </div>
                    <div>
                        <label class="mostache-label" for="site-whatsapp">WhatsApp URL</label>
                        <input id="site-whatsapp" v-model="settingsForm.whatsapp_url" type="url" class="mostache-input" placeholder="WhatsApp URL" />
                    </div>
                    <div>
                        <label class="mostache-label" for="site-instagram">Instagram URL</label>
                        <input id="site-instagram" v-model="settingsForm.instagram_url" type="url" class="mostache-input" placeholder="Instagram URL" />
                    </div>
                </div>
                <div class="mt-4">
                    <label class="mostache-label" for="site-hero-title">Titulo principal</label>
                    <textarea id="site-hero-title" v-model="settingsForm.landing_hero_title" rows="2" class="mostache-textarea block w-full" placeholder="Titulo principal"></textarea>
                </div>
                <div class="mt-4">
                    <label class="mostache-label" for="site-hero-subtitle">Subtitulo</label>
                    <textarea id="site-hero-subtitle" v-model="settingsForm.landing_hero_subtitle" rows="3" class="mostache-textarea block w-full" placeholder="Subtitulo"></textarea>
                </div>
                <div class="mt-4">
                    <label class="mostache-label" for="site-about-body">Descripcion</label>
                    <textarea id="site-about-body" v-model="settingsForm.landing_about_body" rows="4" class="mostache-textarea block w-full" placeholder="Descripcion"></textarea>
                </div>
                <div class="mt-4 grid gap-4 md:grid-cols-4">
                    <div>
                        <label class="mostache-label" for="site-slot-interval">Intervalo</label>
                        <input id="site-slot-interval" v-model="settingsForm.slot_interval_minutes" type="number" class="mostache-input" placeholder="Intervalo" />
                    </div>
                    <div>
                        <label class="mostache-label" for="site-horizon">Horizonte</label>
                        <input id="site-horizon" v-model="settingsForm.booking_horizon_days" type="number" class="mostache-input" placeholder="Horizonte" />
                    </div>
                    <div>
                        <label class="mostache-label" for="site-min-notice">Anticipacion minima</label>
                        <input id="site-min-notice" v-model="settingsForm.min_notice_minutes" type="number" class="mostache-input" placeholder="Anticipacion minima" />
                    </div>
                    <div>
                        <label class="mostache-label" for="site-cancel-notice">Cancelacion minima</label>
                        <input id="site-cancel-notice" v-model="settingsForm.cancellation_notice_minutes" type="number" class="mostache-input" placeholder="Cancelacion minima" />
                    </div>
                </div>
                <label class="mt-4 flex items-center gap-3 text-sm text-stone-700">
                    <input v-model="settingsForm.auto_confirm_specific_barber" type="checkbox" class="mostache-check rounded border-stone-300" />
                    Auto confirmar si el cliente eligio peluquero especifico
                </label>
                <button
                    type="button"
                    class="mostache-button-dark mt-6"
                    @click="saveSettings"
                >
                    Guardar contenido
                </button>
            </SectionCard>

            <SectionCard>
                <p class="mostache-kicker">Horarios</p>
                <h3 class="mostache-title">Horario general del local</h3>
                <div class="mt-6">
                    <WeeklyHoursEditor v-model="businessHoursForm.hours" />
                </div>
                <button
                    type="button"
                    class="mostache-button-primary mt-6"
                    @click="saveHours"
                >
                    Guardar horarios
                </button>
            </SectionCard>

            <SectionCard>
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <p class="mostache-kicker">Excepciones</p>
                        <h3 class="mostache-title">Dias especiales del local</h3>
                        <p class="mostache-lead mt-2">
                            Sirve para feriados, cierres extraordinarios o aperturas especiales que no siguen el horario semanal.
                        </p>
                    </div>
                    <button
                        type="button"
                        class="mostache-button-outline"
                        @click="addException"
                    >
                        Agregar fecha
                    </button>
                </div>

                <div class="mt-6 space-y-4">
                    <div
                        v-for="(exception, index) in dayExceptionsForm.exceptions"
                        :key="`${exception.exception_date || 'new'}-${index}`"
                        class="grid gap-3 rounded-[1.5rem] border border-stone-200 bg-stone-50/80 p-4 md:grid-cols-[1fr_auto_1fr_1fr_1.2fr_auto]"
                    >
                        <input
                            v-model="exception.exception_date"
                            type="date"
                            class="mostache-input"
                        />
                        <label class="flex items-center gap-2 text-sm font-medium text-stone-700">
                            <input
                                v-model="exception.is_closed"
                                type="checkbox"
                                class="mostache-check rounded border-stone-300"
                            />
                            Cerrado
                        </label>
                        <input
                            v-model="exception.opens_at"
                            type="time"
                            class="mostache-input"
                            :disabled="exception.is_closed"
                        />
                        <input
                            v-model="exception.closes_at"
                            type="time"
                            class="mostache-input"
                            :disabled="exception.is_closed"
                        />
                        <input
                            v-model="exception.reason"
                            type="text"
                            class="mostache-input"
                            placeholder="Motivo"
                        />
                        <button
                            type="button"
                            class="mostache-button-danger"
                            @click="removeException(index)"
                        >
                            Quitar
                        </button>
                    </div>

                    <div v-if="!dayExceptionsForm.exceptions.length" class="mostache-empty">
                        No hay excepciones configuradas.
                    </div>
                </div>

                <button
                    type="button"
                    class="mostache-button-primary mt-6"
                    @click="saveExceptions"
                >
                    Guardar excepciones
                </button>
            </SectionCard>
        </div>
    </AuthenticatedLayout>
</template>
