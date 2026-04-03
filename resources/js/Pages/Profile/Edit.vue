<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import SectionCard from '@/Components/SectionCard.vue';
import DeleteUserForm from './Partials/DeleteUserForm.vue';
import UpdatePasswordForm from './Partials/UpdatePasswordForm.vue';
import UpdateProfileInformationForm from './Partials/UpdateProfileInformationForm.vue';
import { Head } from '@inertiajs/vue3';

defineProps({
    mustVerifyEmail: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});
</script>

<template>
    <Head title="Perfil" />

    <AuthenticatedLayout>
        <template #header>
            <div>
                <p class="mostache-kicker">Cuenta</p>
                <h2 class="mt-2 font-serif text-3xl font-semibold text-stone-950">Perfil</h2>
                <p class="mt-3 max-w-2xl text-sm leading-7 text-stone-600">
                    Gestiona tus datos, seguridad y acceso con la misma estetica del resto del sistema.
                </p>
            </div>
        </template>

        <div class="mx-auto max-w-7xl space-y-6 px-4 py-8 sm:px-6 lg:px-8">
            <div class="grid gap-6 xl:grid-cols-[1.1fr_0.9fr]">
                <SectionCard class="mostache-panel-dark">
                    <p class="text-xs font-semibold uppercase tracking-[0.24em] text-[#d2b38c]">MOUSTACHE BARBER CLUB</p>
                    <h3 class="mt-3 font-serif text-3xl font-semibold text-white">Configuracion personal</h3>
                    <p class="mt-4 max-w-2xl text-sm leading-7 mostache-muted-light-strong">
                        Aqui puedes actualizar tus datos de contacto, cambiar la clave y cerrar la cuenta si hace falta.
                    </p>
                </SectionCard>

                <SectionCard class="bg-white/95">
                    <UpdateProfileInformationForm
                        :must-verify-email="mustVerifyEmail"
                        :status="status"
                    />
                </SectionCard>
            </div>

            <div class="grid gap-6 lg:grid-cols-[1fr_0.9fr]">
                <SectionCard>
                    <UpdatePasswordForm />
                </SectionCard>

                <SectionCard>
                    <DeleteUserForm />
                </SectionCard>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
