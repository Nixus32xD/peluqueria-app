<script setup>
import InputError from '@/Components/InputError.vue';
import { Link, useForm, usePage } from '@inertiajs/vue3';

defineProps({
    mustVerifyEmail: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});

const user = usePage().props.auth.user;

const form = useForm({
    name: user.name,
    email: user.email,
});
</script>

<template>
    <section>
        <header>
            <h2 class="font-serif text-2xl font-semibold text-stone-950">
                Informacion del perfil
            </h2>

            <p class="mt-2 text-sm leading-7 text-stone-600">
                Actualiza tu nombre y email de acceso.
            </p>
        </header>

        <form
            @submit.prevent="form.patch(route('profile.update'))"
            class="mt-6 space-y-6"
        >
            <div>
                <label class="mostache-label" for="name">Nombre</label>
                <input id="name" v-model="form.name" type="text" class="mostache-input" required autofocus autocomplete="name" />

                <InputError class="mt-2" :message="form.errors.name" />
            </div>

            <div>
                <label class="mostache-label" for="email">Email</label>
                <input id="email" v-model="form.email" type="email" class="mostache-input" required autocomplete="username" />

                <InputError class="mt-2" :message="form.errors.email" />
            </div>

            <div v-if="mustVerifyEmail && user.email_verified_at === null">
                <p class="mt-2 text-sm text-stone-700">
                    Tu email todavia no esta verificado.
                    <Link
                        :href="route('verification.send')"
                        method="post"
                        as="button"
                        class="ml-1 text-sm font-semibold text-[#8d4c23] underline"
                    >
                        Reenviar verificacion
                    </Link>
                </p>

                <div
                    v-show="status === 'verification-link-sent'"
                    class="mt-2 text-sm font-medium text-emerald-700"
                >
                    Se envio un nuevo enlace de verificacion a tu correo.
                </div>
            </div>

            <div class="flex items-center gap-4">
                <button type="submit" class="mostache-button-dark" :disabled="form.processing">Guardar cambios</button>

                <Transition
                    enter-active-class="transition ease-in-out"
                    enter-from-class="opacity-0"
                    leave-active-class="transition ease-in-out"
                    leave-to-class="opacity-0"
                >
                    <p
                        v-if="form.recentlySuccessful"
                        class="text-sm text-stone-600"
                    >
                        Guardado.
                    </p>
                </Transition>
            </div>
        </form>
    </section>
</template>
