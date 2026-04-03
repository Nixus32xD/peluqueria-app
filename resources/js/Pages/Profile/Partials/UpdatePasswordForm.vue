<script setup>
import InputError from '@/Components/InputError.vue';
import { useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

const passwordInput = ref(null);
const currentPasswordInput = ref(null);

const form = useForm({
    current_password: '',
    password: '',
    password_confirmation: '',
});

const updatePassword = () => {
    form.put(route('password.update'), {
        preserveScroll: true,
        onSuccess: () => form.reset(),
        onError: () => {
            if (form.errors.password) {
                form.reset('password', 'password_confirmation');
                passwordInput.value.focus();
            }
            if (form.errors.current_password) {
                form.reset('current_password');
                currentPasswordInput.value.focus();
            }
        },
    });
};
</script>

<template>
    <section>
        <header>
            <h2 class="font-serif text-2xl font-semibold text-stone-950">
                Seguridad
            </h2>

            <p class="mt-2 text-sm leading-7 text-stone-600">
                Cambia tu clave para mantener la cuenta protegida.
            </p>
        </header>

        <form @submit.prevent="updatePassword" class="mt-6 space-y-6">
            <div>
                <label class="mostache-label" for="current_password">Password actual</label>
                <input id="current_password" ref="currentPasswordInput" v-model="form.current_password" type="password" class="mostache-input" autocomplete="current-password" />

                <InputError
                    :message="form.errors.current_password"
                    class="mt-2"
                />
            </div>

            <div>
                <label class="mostache-label" for="password">Nueva password</label>
                <input id="password" ref="passwordInput" v-model="form.password" type="password" class="mostache-input" autocomplete="new-password" />

                <InputError :message="form.errors.password" class="mt-2" />
            </div>

            <div>
                <label class="mostache-label" for="password_confirmation">Confirmar password</label>
                <input id="password_confirmation" v-model="form.password_confirmation" type="password" class="mostache-input" autocomplete="new-password" />

                <InputError
                    :message="form.errors.password_confirmation"
                    class="mt-2"
                />
            </div>

            <div class="flex items-center gap-4">
                <button type="submit" class="mostache-button-dark" :disabled="form.processing">Actualizar password</button>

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
