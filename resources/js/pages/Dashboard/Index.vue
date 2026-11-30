<template>
    <div>
        <Head title="Dashboard" />
        <h1 class="display-2 fw-bold">Dashboard</h1>
        <p class="mb-8">Hey there! Welecome to PI CRM, a demo app designed to help illustrate</p>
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