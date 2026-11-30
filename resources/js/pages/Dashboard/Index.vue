<template>
    <div>
        <Head title="Dashboard" />
        <h1 class="display-2 fw-bold">Hey there! Welcome to pi</h1>
    </div>
</template>

<script>
import { Head } from '@inertiajs/vue3';
import Layout from '@/Shared/Layout.vue';
export default {
    components: {
        Head,
    },
    layout: Layout,
}

</script>