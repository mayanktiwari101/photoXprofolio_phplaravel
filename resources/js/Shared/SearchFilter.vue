<template>
  <div class="d-flex align-items-center">
    <!-- Main White Container with Shadow & Rounded Corners -->
    <div class="d-flex w-100 bg-white rounded shadow-sm">
      <!-- Filter Dropdown -->

      <dropdown class="dropdown">
        <template #default>
        <button
          class="btn btn-white h-100 px-3 px-md-4 border-0 border-end rounded-0 rounded-start d-flex align-items-center text-secondary"
          type="button"
          data-bs-toggle="dropdown"
          data-bs-auto-close="outside"
          aria-expanded="false"
        >
          <span class="d-none d-md-inline text-dark">Filter</span>
          <svg
            class="ms-md-2"
            style="width: 8px; height: 8px; fill: #374151;"
            xmlns="http://www.w3.org/2000/svg"
            viewBox="0 0 961.243 599.998"
          >
            <path d="M239.998 239.999L0 0h961.243L721.246 240c-131.999 132-240.28 240-240.624 239.999-.345-.001-108.625-108.001-240.624-240z" />
          </svg>
        </button>
        </template>
        <template #dropdown>
        <div class="dropdown-menu mt-2 px-4 py-3 bg-white rounded shadow border-0" style="min-width: 260px;">
          <slot />
        </div>
        </template>
      </dropdown>

      <!-- Search Input -->
      <input
        :value="modelValue"
        @input="$emit('update:modelValue', $event.target.value)"
        type="text"
        name="search"
        class="form-control border-0 rounded-0 rounded-end px-4 py-2 shadow-none"
        autocomplete="off"
        placeholder="Search…"
      />
    </div>

    <!-- Reset Button -->
    <button
      type="button"
      class="btn btn-link text-decoration-none text-secondary ms-2 btn-sm"
      @click="$emit('reset')"
    >
      Reset
    </button>
  </div>
</template>

<script>
import Dropdown from '@/Shared/Dropdown.vue'
export default {
  components: {
    Dropdown,
  },
  props: {
    modelValue: String,
    maxWidth: {
      type: Number,
      default: 300,
    },
  },
  emits: ['update:modelValue', 'reset'],
}

</script>