
<template>
  <div>
    <div id="dropdown"></div>

    <div class="d-md-flex flex-md-column">
      <div class="d-md-flex flex-md-column min-vh-100">

        <!-- Header -->
        <div class="d-md-flex flex-md-shrink-0">

          <!-- Logo and Mobile Menu -->
          <div class="d-flex align-items-center justify-content-between px-4 py-3 bg-indigo-900 flex-shrink-0 flex-md-justify-content-center"
               style="background-color: #312e81;">

            <Link class="mt-1" href="/">
              <logo class="fill-white" width="120" height="28" />
            </Link>

            <!-- Mobile Dropdown -->
            <dropdown class="d-md-none" placement="bottom-end">
              <template #default>
                <svg class="text-white"
                     style="width: 24px; height: 24px; fill: white;"
                     xmlns="http://www.w3.org/2000/svg"
                     viewBox="0 0 20 20">
                  <path d="M0 3h20v2H0V3zm0 6h20v2H0V9zm0 6h20v2H0v-2z" />
                </svg>
              </template>

              <template #dropdown>
                <div class="mt-2 px-4 py-3 rounded shadow-lg"
                     style="background-color: #3730a3;">
                  <main-menu />
                </div>
              </template>
            </dropdown>

          </div>

          <!-- Top Navigation -->
          <div class="d-flex align-items-center justify-content-between p-3 w-100 bg-white border-bottom">

            <div class="me-4 mt-1">
              {{ auth.name }}
            </div>

            <!-- User Dropdown -->
            <dropdown class="mt-1" placement="bottom-end">

              <template #default>
                <div class="d-flex align-items-center user-dropdown"
                     style="cursor: pointer; user-select: none;">

                  <div class="me-1 text-secondary text-nowrap">
                    <span>{{ auth.name }}</span>
                    <span class="d-none d-md-inline">
                      &nbsp;{{ auth.name }}
                    </span>
                  </div>

                  <icon
                    class="text-secondary"
                    name="cheveron-down"
                  />

                </div>
              </template>

              <template #dropdown>
                <div class="mt-2 py-2 bg-white rounded shadow">

                  <Link
                    class="dropdown-item px-4 py-2"
                    :href="`/users/${auth.user.id}/edit`">
                    My Profile
                  </Link>

                  <Link
                    class="dropdown-item px-4 py-2"
                    href="/users">
                    Manage Users
                  </Link>

                  <Link
                    class="dropdown-item px-4 py-2 w-100 text-start"
                    href="/logout"
                    method="delete"
                    as="button">
                    Logout
                  </Link>

                </div>
              </template>

            </dropdown>
          </div>

        </div>

        <!-- Main Layout -->
        <div class="d-md-flex flex-grow-1 overflow-hidden">

          <!-- Sidebar -->
          <main-menu
            class="d-none d-md-block flex-shrink-0 p-4 overflow-auto"
            style="width: 224px; background-color: #3730a3;"
          />

          <!-- Main Content -->
          <div
            class="flex-grow-1 px-3 py-4 p-md-5 overflow-auto"
            scroll-region
          >
            <flash-messages />
            <slot />
          </div>

        </div>

      </div>
    </div>
  </div>
</template>

<script>
import { Link } from '@inertiajs/vue3';
import MainMenu from '@/Shared/MainMenu.vue';
import {usePage} from '@inertiajs/vue3';
import Dropdown from '@/Shared/Dropdown.vue';

export default {
  components: {
    Link,
    MainMenu,
    Dropdown,
  },

  props: {
    auth: Object,
  },

  mounted() {
    console.log('All Inertia Props:', usePage().props);
  }
}
</script>