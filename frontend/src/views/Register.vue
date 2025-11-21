<script setup>
import { ref, reactive } from 'vue';
import { useAuthStore } from '../stores/auth';

const auth = useAuthStore();
const loading = ref(false);
const errorMessage = ref('');

const form = reactive({
    firstName: '',
    lastName: '',
    email: '',
    password: '',
    phone: ''
});

const handleRegister = async () => {
    loading.value = true;
    errorMessage.value = '';

    try {
        await auth.register(form);
        // Redirecionamento ocorre no store ou aqui
    } catch (error) {
        errorMessage.value = error;
    } finally {
        loading.value = false;
    }
};
</script>

<template>
    <div class="row justify-content-center mt-5">
        <div class="col-md-6">
            <div class="card shadow-lg border-0">
                <div class="card-body p-4">
                    <h2 class="text-center mb-4">Criar Conta</h2>

                    <div v-if="errorMessage" class="alert alert-danger">{{ errorMessage }}</div>

                    <form @submit.prevent="handleRegister">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nome</label>
                                <input v-model="form.firstName" type="text" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Sobrenome</label>
                                <input v-model="form.lastName" type="text" class="form-control" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">E-mail</label>
                            <input v-model="form.email" type="email" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Telefone</label>
                            <input v-model="form.phone" type="text" class="form-control" v-maska
                                data-maska="(##) #####-####" placeholder="(99) 99999-9999">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Senha</label>
                            <input v-model="form.password" type="password" class="form-control" required minlength="6">
                            <div class="form-text">Mínimo de 6 caracteres.</div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-success" :disabled="loading">
                                {{ loading ? 'Cadastrando...' : 'Registrar' }}
                            </button>
                        </div>
                    </form>

                    <div class="text-center mt-3">
                        <small>Já possui conta? <router-link to="/login">Faça Login</router-link></small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>