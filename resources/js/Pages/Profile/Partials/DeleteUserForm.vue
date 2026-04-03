<script setup>
import InputError from '@/Components/InputError.vue';
import Modal from '@/Components/Modal.vue';
import { useForm } from '@inertiajs/vue3';
import { nextTick, ref } from 'vue';

const confirmingUserDeletion = ref(false);
const passwordInput = ref(null);

const form = useForm({
    password: '',
});

const confirmUserDeletion = () => {
    confirmingUserDeletion.value = true;

    nextTick(() => passwordInput.value.focus());
};

const deleteUser = () => {
    form.delete(route('profile.destroy'), {
        preserveScroll: true,
        onSuccess: () => closeModal(),
        onError: () => passwordInput.value.focus(),
        onFinish: () => form.reset(),
    });
};

const closeModal = () => {
    confirmingUserDeletion.value = false;

    form.clearErrors();
    form.reset();
};
</script>

<template>
    <section class="space-y-6">
        <header>
            <h2 class="font-serif text-2xl font-semibold text-stone-950">
                Cerrar cuenta
            </h2>

            <p class="mt-2 text-sm leading-7 text-stone-600">
                Esta accion elimina tu cuenta y sus datos asociados. Usala solo si realmente quieres salir del sistema.
            </p>
        </header>

        <button type="button" class="mostache-button-danger" @click="confirmUserDeletion">Eliminar cuenta</button>

        <Modal :show="confirmingUserDeletion" @close="closeModal">
            <div class="p-6">
                <h2 class="font-serif text-2xl font-semibold text-stone-950">
                    Confirmar eliminacion
                </h2>

                <p class="mt-3 text-sm leading-7 text-stone-600">
                    Ingresa tu password para confirmar que quieres eliminar la cuenta de forma permanente.
                </p>

                <div class="mt-6">
                    <label class="mostache-label" for="password">Password</label>
                    <input id="password" ref="passwordInput" v-model="form.password" type="password" class="mostache-input" placeholder="Password" @keyup.enter="deleteUser" />

                    <InputError :message="form.errors.password" class="mt-2" />
                </div>

                <div class="mt-6 flex justify-end">
                    <button type="button" class="mostache-button-secondary" @click="closeModal">Cancelar</button>

                    <button
                        type="button"
                        class="mostache-button-danger ms-3"
                        :class="{ 'opacity-25': form.processing }"
                        :disabled="form.processing"
                        @click="deleteUser"
                    >
                        Eliminar cuenta
                    </button>
                </div>
            </div>
        </Modal>
    </section>
</template>
