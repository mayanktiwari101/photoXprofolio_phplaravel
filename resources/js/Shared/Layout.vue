
<template>
  <div class="min-h-screen flex flex-col">

    <!-- Header -->
    <header class="bg-blue-900 text-white p-4">
      <h2>My Laravel Application</h2>
    </header>

    <!-- Sidebar + Main Content -->
    <div class="flex flex-1">

      <!-- Sidebar -->
      <aside class="w-56 bg-gray-800 text-white p-6">
        <ul class="space-y-4">
          <li><Link href="/home">Dashboard</Link></li>
          <li><Link href="/home">Users</Link></li>
          <li><Link href="/home">Settings</Link></li>
        </ul>
      </aside>

      <!-- Main Content -->
      <main class="flex-1 p-8 bg-gray-100">
        <main-menu />
        <!-- Page Content -->
        <slot />

      </main>

    </div>

  </div>
</template>

<script>
import { Link } from '@inertiajs/vue3';
import MainMenu from '@/Shared/MainMenu.vue';

export default {
  components: {
    Link,
    MainMenu,
  },
}
</script>
