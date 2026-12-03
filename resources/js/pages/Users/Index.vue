<template>
  <div>
    <Head title="Users" />
    <h1 class="mb-4 fw-bold fs-2">Users</h1>

    <div class="d-flex align-items-center justify-content-between mb-4">
<search-filter
  v-model="form.search"
  class="me-3 w-100"
  style="max-width: 28rem;"
  @reset="reset"
>
  <label class="form-label text-secondary">Status:</label>
<label class="form-label text-secondary">Role:</label>
<select v-model="form.role" class="form-select mt-1 w-100">
  <option :value="null">All</option>
  <option value="user">User</option>
  <option value="owner">Owner</option>
</select>

<label class="form-label mt-3 text-secondary">Trashed:</label>
<select v-model="form.trashed" class="form-select mt-1 w-100">
  <option :value="null">All</option>
  <option value="with">With Trashed</option>
  <option value="only">Only Trashed</option>
</select></search-filter>

      <Link class="btn btn-primary text-nowrap" href="/users/create">
        <span>Create</span>
        <span class="d-none d-md-inline">&nbsp;User</span>
      </Link>
    </div>

    <div class="bg-white rounded shadow-sm table-responsive">
      <table class="table table-hover align-middle mb-0 text-nowrap">
        <thead>
          <tr class="text-start fw-bold">
            <th class="pt-4 pb-3 px-4">Name</th>
            <th class="pt-4 pb-3 px-4">Email</th>
            <th class="pt-4 pb-3 px-4" colspan="2">Role</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="user in users" :key="user.id">
            <td class="p-0">
              <Link
                class="d-flex align-items-center px-4 py-3 text-decoration-none text-dark"
                :href="`/users/${user.id}/edit`"
              >
                <img
                  v-if="user.photo"
                  class="d-block my-n1 me-2 rounded-circle object-fit-cover"
                  style="width: 20px; height: 20px;"
                  :src="user.photo"
                  alt=""
                />
                <span>{{ user.name }}</span>
                <icon
                  v-if="user.deleted_at"
                  name="trash"
                  class="flex-shrink-0 ms-2 text-secondary"
                  style="width: 12px; height: 12px; fill: currentColor;"
                />
              </Link>
            </td>

            <td class="p-0">
              <Link
                class="d-flex align-items-center px-4 py-3 text-decoration-none text-dark"
                :href="`/users/${user.id}/edit`"
                tabindex="-1"
              >
                {{ user.email }}
              </Link>
            </td>

            <td class="p-0">
              <Link
                class="d-flex align-items-center px-4 py-3 text-decoration-none text-dark"
                :href="`/users/${user.id}/edit`"
                tabindex="-1"
              >
                {{ user.owner ? 'Owner' : 'User' }}
              </Link>
            </td>

            <td class="p-0" style="width: 1%;">
              <Link
                class="d-flex align-items-center px-3 py-3 text-decoration-none text-secondary"
                :href="`/users/${user.id}/edit`"
                tabindex="-1"
              >
                <icon
                  name="cheveron-right"
                  class="d-block"
                  style="width: 24px; height: 24px; fill: currentColor;"
                />
              </Link>
            </td>
          </tr>

          <tr v-if="users.length === 0">
            <td class="px-4 py-3 text-muted" colspan="4">No users found.</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<script>
import { Head, Link, usePage } from '@inertiajs/vue3'
// import Icon from '@/Shared/Icon.vue'
import pickBy from 'lodash/pickBy'
import Layout from '@/Shared/Layout.vue'
import throttle from 'lodash/throttle'
import mapValues from 'lodash/mapValues'
import SearchFilter from '@/Shared/SearchFilter.vue'

export default {
  components: {
    Head,
    // Icon,
    Link,
    SearchFilter,
  },
  layout: Layout,
  props: {
    filters: Object,
    users: Array,
  },
  mounted() {
    console.log('Props from users index: ', usePage().props);
  },
  data() {
    return {
      form: {
        search: this.filters?.search || null,
        role: this.filters?.role || null,
        trashed: this.filters?.trashed || null,
      },
    }
  },
watch: {
  form: {
    deep: true,
    handler: throttle(function () {
      this.$inertia.get('/users', pickBy(this.form), {
        preserveState: true,
        onSuccess: (page) => {
          console.log('Updated filters from server in user/index:', page.props.filters)
        },
      })
    }, 150),
  },
},
  methods: {
    reset() {
      this.form = mapValues(this.form, () => null)
    },
  },
}
</script>
