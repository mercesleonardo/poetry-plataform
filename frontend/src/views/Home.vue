<script setup>
import { ref, onMounted, computed } from 'vue';
import http from '../services/http';

const poems = ref([]);
const loading = ref(true);
const searchQuery = ref('');

// Helper de Imagem (Mesma lógica da Navbar)
const getImageUrl = (path) => {
    if (!path) return 'https://placehold.co/40?text=User';
    return `http://localhost:8080/${path}`;
};

const filteredPoems = computed(() => {
    if (!searchQuery.value) {
        return poems.value;
    }

    const term = searchQuery.value.toLowerCase();

    return poems.value.filter(poem => {
        // Verifica se o termo existe no Título OU no Nome do Autor OU no Sobrenome
        return poem.title.toLowerCase().includes(term) ||
            poem.first_name.toLowerCase().includes(term) ||
            poem.last_name.toLowerCase().includes(term);
    });
});

onMounted(async () => {
    try {
        const response = await http.get('/poems');
        poems.value = response.data.data;
    } catch (error) {
        console.error("Erro ao buscar poesias:", error);
    } finally {
        loading.value = false;
    }
});

const formatDate = (dateString) => {
    if (!dateString) return '';
    return new Date(dateString).toLocaleDateString('pt-BR');
};
</script>

<template>
    <div class="home-container">
        <div class="text-center mb-5">
            <h1 class="display-4 fw-bold text-warning">Mural de Poesias</h1>
            <p class="lead text-secondary">Explore as obras da nossa comunidade</p>

            <div class="row justify-content-center mt-4">
                <div class="col-md-6">
                    <div class="input-group input-group-lg">
                        <span class="input-group-text bg-dark border-secondary text-secondary">
                            <i class="bi bi-search"></i> 🔍
                        </span>
                        <input v-model="searchQuery" type="text"
                            class="form-control bg-dark text-white border-secondary"
                            placeholder="Busque por título ou autor...">
                    </div>
                </div>
            </div>
        </div>

        <div v-if="loading" class="text-center mt-5">
            <div class="spinner-border text-primary" role="status"></div>
        </div>

        <div v-else class="row">
            <div v-for="poem in filteredPoems" :key="poem.id" class="col-md-6 col-lg-4 mb-4">
                <div class="card h-100 shadow-sm hover-effect bg-dark border-secondary text-white">
                    <div class="card-body">
                        <h5 class="card-title text-info fw-bold">{{ poem.title }}</h5>

                        <div class="d-flex align-items-center mb-3">
                            <img :src="getImageUrl(poem.image_profile)" alt="Autor"
                                class="rounded-circle border border-secondary me-2"
                                style="width: 30px; height: 30px; object-fit: cover;">
                            <h6 class="card-subtitle text-muted fst-italic m-0">
                                por {{ poem.first_name }} {{ poem.last_name }}
                            </h6>
                        </div>

                        <p class="card-text poem-body text-light">
                            {{ poem.description.substring(0, 150) }}...
                        </p>
                    </div>
                    <div class="card-footer bg-transparent border-secondary text-end">
                        <small class="text-secondary">Postado em {{ formatDate(poem.created_at) }}</small>
                    </div>
                </div>
            </div>

            <div v-if="poems.length === 0" class="col-12 text-center text-muted">
                <p>Nenhuma poesia encontrada. Seja o primeiro a publicar!</p>
            </div>
        </div>
    </div>
</template>

<style scoped>
.hover-effect {
    transition: transform 0.2s, box-shadow 0.2s;
}

.hover-effect:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.3);
}

.poem-body {
    white-space: pre-line;
}
</style>