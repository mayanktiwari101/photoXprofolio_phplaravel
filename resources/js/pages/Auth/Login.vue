
<template>
    <Head title="Login" />

    <div class="container">
        <div class="row justify-content-center align-items-center min-vh-100">

            <div class="col-md-6 col-lg-4">

                <div class="card shadow border-0">

                    <div class="card-body p-4">

                        <h2 class="text-center mb-2">
                            Welcome Back!
                        </h2>

                        <p class="text-center text-muted mb-4">
                            Please login to your account
                        </p>

                        <form @submit.prevent="login">

                            <!-- Email -->
                            <div class="mb-3">

                                <label for="email" class="form-label">
                                    Email Address
                                </label>

                                <input
                                    id="email"
                                    v-model="form.email"
                                    type="email"
                                    class="form-control"
                                    :class="{ 'is-invalid': form.errors.email }"
                                    placeholder="Enter your email"
                                    autocomplete="email"
                                    autofocus
                                    required
                                >

                                <div
                                    v-if="form.errors.email"
                                    class="invalid-feedback"
                                >
                                    {{ form.errors.email }}
                                </div>

                            </div>

                            <!-- Password -->
                            <div class="mb-3">

                                <label for="password" class="form-label">
                                    Password
                                </label>

                                <input
                                    id="password"
                                    v-model="form.password"
                                    type="password"
                                    class="form-control"
                                    :class="{ 'is-invalid': form.errors.password }"
                                    placeholder="Enter your password"
                                    autocomplete="current-password"
                                    required
                                >

                                <div
                                    v-if="form.errors.password"
                                    class="invalid-feedback"
                                >
                                    {{ form.errors.password }}
                                </div>

                            </div>

                            <!-- Remember & Forgot Password -->
                            <div class="d-flex justify-content-between mb-3">

                                <div class="form-check">

                                    <input
                                        id="remember"
                                        v-model="form.remember"
                                        type="checkbox"
                                        class="form-check-input"
                                    >

                                    <label
                                        class="form-check-label"
                                        for="remember"
                                    >
                                        Remember me
                                    </label>

                                </div>

                                <a
                                    href="/forgot-password"
                                    class="text-decoration-none"
                                >
                                    Forgot Password?
                                </a>

                            </div>

                            <!-- Login Button -->
                            <button
                                type="submit"
                                class="btn btn-primary w-100"
                                :disabled="form.processing"
                            >
                                <span
                                    v-if="form.processing"
                                    class="spinner-border spinner-border-sm me-2"
                                    role="status"
                                ></span>

                                {{ form.processing ? 'Logging in...' : 'Login' }}

                            </button>

                        </form>

                        <!-- Signup -->
                        <p class="text-center mt-4 mb-0">

                            Don't have an account?

                            <a
                                href="/register"
                                class="text-decoration-none"
                            >
                                Sign up
                            </a>

                        </p>

                    </div>

                </div>

            </div>

        </div>
    </div>

</template>

<script>
import { Head } from '@inertiajs/vue3'

export default {

    components: {
        Head
    },

    data() {
        return {

            form: this.$inertia.form({

                email: 'johndoe@example.com',

                password: 'secret',

                remember: false,

            })

        }
    },

    methods: {

        login() {

            this.form.post('/login')

        }

    }

}
</script>
