<template>

<div class="d-flex align-items-center">
  <div class="d-flex w-100 bg-white rounded shadow">

    <!-- Filter Dropdown -->
    <div class="dropdown">
      <button
        class="btn btn-light d-flex align-items-baseline px-3 px-md-4 border-end rounded-start"
        type="button"
        data-bs-toggle="dropdown"
        data-bs-auto-close="outside"
        aria-expanded="false"
      >
        <span class="d-none d-md-inline text-secondary">Filter</span>

        <svg
          class="ms-2"
          width="8"
          height="8"
          fill="currentColor"
          viewBox="0 0 961.243 599.998"
          xmlns="http://www.w3.org/2000/svg"
        >
          <path d="M239.998 239.999L0 0h961.243L721.246 240c-131.999 132-240.28 240-240.624 239.999-.345-.001-108.625-108.001-240.624-240z" />
        </svg>
      </button>

      <div
        class="dropdown-menu mt-2 p-4 shadow-lg bg-white rounded"
        :style="{ width: '100vw', maxWidth: maxWidth + 'px' }"
      >
        <slot />
      </div>
    </div>

    <!-- Search Input -->
    <input
      class="form-control border-0 px-4 py-3 rounded-0 rounded-end"
      autocomplete="off"
      type="text"
      name="search"
      placeholder="Search..."
      :value="modelValue"
      @input="$emit('update:modelValue', $event.target.value)"
    />

  </div>

  <!-- Reset Button -->
  <button
    class="btn btn-link text-secondary text-decoration-none ms-3 p-0 small"
    type="button"
    @click="$emit('reset')"
  >
    Reset
  </button>
</div>

</template>

<script>
import Dropdown from '@/Shared/Dropdown.vue';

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
    emits: ['update:modelvalue', 'reset'],
}
</script>