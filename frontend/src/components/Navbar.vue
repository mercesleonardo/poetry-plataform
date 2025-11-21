<script setup>
import { ref, onMounted, onUnmounted } from 'vue';
import { useAuthStore } from '../stores/auth';

const auth = useAuthStore();
const isDropdownOpen = ref(false);

const getImageUrl = (path) => {
    if (!path) return 'https://placehold.co/40?text=User';
    return `http://localhost:8080/${path}`;
};

// Alternar abrir/fechar
const toggleDropdown = () => {
    isDropdownOpen.value = !isDropdownOpen.value;
};

// Forçar fechamento
const closeDropdown = () => {
    isDropdownOpen.value = false;
};

// Logout + Fechar menu
const handleLogout = () => {
    auth.logout();
    closeDropdown();
};

// Detectar clique fora para fechar o menu (UX Padrão)
const handleClickOutside = (event) => {
    // Se o menu está aberto E o clique NÃO foi dentro do elemento .dropdown
    if (isDropdownOpen.value && !event.target.closest('.nav-item.dropdown')) {
        isDropdownOpen.value = false;
    }
};

// Adiciona e remove o "ouvinte" de cliques globais
onMounted(() => {
    document.addEventListener('click', handleClickOutside);
});

onUnmounted(() => {
    document.removeEventListener('click', handleClickOutside);
});
</script>

<template>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark border-bottom border-secondary">
        <div class="container">
            <router-link class="navbar-brand fw-bold text-warning" to="/">PoetryPlat</router-link>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <router-link class="nav-link" to="/">Home</router-link>
                    </li>

                    <template v-if="!auth.isAuthenticated">
                        <li class="nav-item">
                            <router-link class="nav-link" to="/login">Login</router-link>
                        </li>
                        <li class="nav-item">
                            <router-link class="nav-link btn btn-outline-light ms-2" to="/register">Criar
                                Conta</router-link>
                        </li>
                    </template>

                    <template v-else>
                        <li class="nav-item">
                            <router-link class="nav-link" to="/dashboard">Dashboard</router-link>
                        </li>

                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button"
                                :class="{ show: isDropdownOpen }" @click.prevent="toggleDropdown">
                                <img :src="getImageUrl(auth.user?.imageProfile)"
                                    class="rounded-circle me-2 border border-secondary"
                                    style="width: 30px; height: 30px; object-fit: cover;">
                                {{ auth.user?.firstName }}
                            </a>

                            <ul class="dropdown-menu dropdown-menu-end" :class="{ show: isDropdownOpen }">
                                <li>
                                    <router-link class="dropdown-item" to="/profile" @click="closeDropdown">
                                        Meu Perfil
                                    </router-link>
                                </li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li>
                                    <button class="dropdown-item text-danger" @click="handleLogout">
                                        Sair
                                    </button>
                                </li>
                            </ul>
                        </li>
                    </template>
                </ul>
            </div>
        </div>
    </nav>
</template>