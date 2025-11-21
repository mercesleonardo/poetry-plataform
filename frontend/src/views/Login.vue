<script setup>
import { ref } from 'vue';
import { useAuthStore } from '../stores/auth';

const auth = useAuthStore()
const email = ref('')
const password = ref()
const loading = ref(false)
const errorMessage = ref('')

const handleLogin = async () => {
    loading.value = true
    errorMessage.value = ''

    try {
        await auth.login(email.value, password.value)
    } catch (error) {
        errorMessage.value = error
    } finally {
        loading.value = false
    }
}
</script>

<template>
    <div class="row justify-content-center mt-5">
        <div class="col-md-4">
            <div class="card shadow-lg border-0">
                <div class="card-body p-4">
                    <h2 class="text-center mb-4">Login</h2>

                    <div v-if="errorMessage" class="alert alert-danger" role="alert">{{ errorMessage }}</div>

                    <form @submit.prevent="handleLogin">
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input v-model="email" type="email" class="form-control" required
                                placeholder="seu@email.com">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Senha</label>
                            <input v-model="password" type="password" class="form-control" required
                                placeholder="******">
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary" :disabled="loading">
                                <span v-if="loading" class="spinner-border spinner-border-sm"></span>
                                <span v-else>Entrar</span>
                            </button>
                        </div>
                    </form>

                    <div class="text-center mt-3">
                        <small>Não tem conta? <router-link to="/register">Cadastre-se</router-link></small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>