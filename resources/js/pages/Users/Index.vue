<template>
  <div>
    <p class="lead">This is from the field.</p>
    <p class="lead">{{ $page.props.results[2]?.name }}</p>
  </div>
</template>

<script>
import { Head, Link, usePage } from '@inertiajs/vue3';
import Layout from '@/Shared/Layout.vue';

export default {
  components: {
    Head,
    Link,
  },
  layout: Layout,
  props: {
    auth: Object,
  },
  mounted() {
    console.log('Props for the user Result: ', usePage().props.results[0]?.name);
  }
}
</script>
