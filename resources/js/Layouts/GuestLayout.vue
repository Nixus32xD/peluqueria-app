<script setup>
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <div class="flex min-h-screen flex-col items-center bg-[radial-gradient(circle_at_top,_#f8edd4_0%,_#f5efe4_40%,_#efe6d8_100%)] px-4 pt-10 sm:justify-center sm:pt-0">
        <div>
            <Link href="/">
                <ApplicationLogo />
            </Link>
        </div>

        <div class="mt-6 w-full overflow-hidden rounded-[2rem] border border-stone-200/80 bg-white/92 px-6 py-6 shadow-[0_28px_70px_-52px_rgba(68,46,26,0.55)] sm:max-w-md">
            <slot />
        </div>
    </div>
</template>
