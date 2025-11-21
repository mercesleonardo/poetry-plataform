import { defineStore } from 'pinia';
import http from '../services/http';
import router from '../router'; // Para redirecionar após login/logout

export const useAuthStore = defineStore('auth', {
    state: () => ({
        token: localStorage.getItem('token') || null,
        user: JSON.parse(localStorage.getItem('user')) || null
    }),

    getters: {
        isAuthenticated: (state) => !!state.token
    },

    actions: {
        // Ação de Login
        async login(email, password) {
            try {
                const response = await http.post('/auth/login', { email, password });

                // Salva token no estado e no LocalStorage
                this.token = response.data.token;
                localStorage.setItem('token', this.token);

                // Após login, vamos buscar os dados do usuário para guardar
                await this.fetchUser();

                // Redireciona para o Dashboard
                router.push('/dashboard');
                return true;
            } catch (error) {
                console.error(error);
                throw error.response?.data?.message || 'Erro ao fazer login';
            }
        },

        // Busca dados do usuário logado usando o token atual
        async fetchUser() {
            try {
                // Como temos o interceptor no http.js, o token vai automático
                const response = await http.get('/protected/user/profile');
                this.user = response.data.data;
                localStorage.setItem('user', JSON.stringify(this.user));
            } catch (error) {
                this.logout(); // Se der erro no token, desloga
            }
        },

        // Ação de Registro
        async register(userData) {
            try {
                await http.post('/auth/register', userData);
                // Após registrar, já faz o login automático ou manda pro login
                router.push('/login');
            } catch (error) {
                throw error.response?.data?.message || 'Erro ao registrar';
            }
        },

        // Logout
        logout() {
            this.token = null;
            this.user = null;
            localStorage.removeItem('token');
            localStorage.removeItem('user');
            router.push('/login');
        }
    }
});