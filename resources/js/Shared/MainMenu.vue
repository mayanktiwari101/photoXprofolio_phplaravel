
<template>
  <div>
    <div class="mb-4">
      <Link
        class="d-flex align-items-center py-3 text-decoration-none"
        :class="isUrl('') ? 'text-white' : 'text-light-emphasis'"
        href="/"
      >
        <!-- <icon name="dashboard" class="me-2" /> -->
        <span>Dashboard</span>
      </Link>
    </div>

    <div class="mb-4">
      <Link
        class="d-flex align-items-center py-3 text-decoration-none"
        :class="isUrl('organizations') ? 'text-white' : 'text-light-emphasis'"
        href="/organizations"
      >
        <!-- <icon name="office" class="me-2" /> -->
        <span>Organizations</span>
      </Link>
    </div>

    <div class="mb-4">
      <Link
        class="d-flex align-items-center py-3 text-decoration-none"
        :class="isUrl('contacts') ? 'text-white' : 'text-light-emphasis'"
        href="/contacts"
      >
        <!-- <icon name="users" class="me-2" /> -->
        <span>Contacts</span>
      </Link>
    </div>

    <div class="mb-4">
      <Link
        class="d-flex align-items-center py-3 text-decoration-none"
        :class="isUrl('reports') ? 'text-white' : 'text-light-emphasis'"
        href="/reports"
      >
        <!-- <icon name="printer" class="me-2" /> -->
        <span>Reports</span>
      </Link>
    </div>
  </div>
</template>

<script>
import { Link } from '@inertiajs/vue3'
// import Icon from '@/Shared/Icon.vue'

export default {
  components: {
    // Icon,
    Link,
  },

  methods: {
    isUrl(...urls) {
      let currentUrl = this.$page.url.substr(1)

      if (urls[0] === '') {
        return currentUrl === ''
      }

      return urls.filter((url) => currentUrl.startsWith(url)).length
    },
  },
}
</script>

<style scoped>
a {
  color: #c7d2fe;
  transition: color 0.2s ease;
}

a:hover {
  color: #ffffff !important;
}

a.text-white {
  color: #ffffff !important;
}
</style>
