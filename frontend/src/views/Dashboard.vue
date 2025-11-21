<script setup>
import { ref, reactive, onMounted } from 'vue';
import http from '../services/http';
// Importamos o Modal do Bootstrap JS para poder abrir/fechar via código
import { Modal } from 'bootstrap';

const poems = ref([]);
const loading = ref(true);
const saving = ref(false);
const errorMessage = ref('');

// Estado do Formulário
const isEditing = ref(false);
const currentId = ref(null);
const form = reactive({
    title: '',
    description: ''
});

// Referência ao elemento do DOM do modal
const modalElement = ref(null);
let modalInstance = null;

// 1. CARREGAR DADOS NA MONTAGEM
onMounted(async () => {
    modalInstance = new Modal(modalElement.value); // Inicializa o modal do Bootstrap
    await fetchMyPoems();
});

// Buscar poesias do usuário logado
const fetchMyPoems = async () => {
    loading.value = true;
    try {
        // Chama a rota específica "Minhas Poesias" que criamos no Backend
        const response = await http.get('/protected/poems/my');
        poems.value = response.data.data;
    } catch (error) {
        console.error(error);
    } finally {
        loading.value = false;
    }
};

// 2. ABRIR MODAL (Criar ou Editar)
const openModal = (poem = null) => {
    errorMessage.value = '';

    if (poem) {
        // Modo Edição: Preenche o formulário com os dados existentes
        isEditing.value = true;
        currentId.value = poem.id;
        form.title = poem.title;
        form.description = poem.description;
    } else {
        // Modo Criação: Limpa o formulário
        isEditing.value = false;
        currentId.value = null;
        form.title = '';
        form.description = '';
    }

    modalInstance.show();
};

// 3. SALVAR (POST ou PUT)
const savePoem = async () => {
    saving.value = true;
    errorMessage.value = '';

    try {
        if (isEditing.value) {
            // Atualizar (PUT)
            await http.put(`/protected/poems/${currentId.value}`, form);
        } else {
            // Criar (POST)
            await http.post('/protected/poems', form);
        }

        // Sucesso: Fecha modal e recarrega a lista
        modalInstance.hide();
        await fetchMyPoems();

    } catch (error) {
        errorMessage.value = error.response?.data?.message || 'Erro ao salvar.';
    } finally {
        saving.value = false;
    }
};

// 4. EXCLUIR (DELETE)
const deletePoem = async (id) => {
    if (!confirm("Tem certeza que deseja excluir esta poesia?")) return;

    try {
        await http.delete(`/protected/poems/${id}`);
        // Remove da lista localmente para não precisar bater na API de novo
        poems.value = poems.value.filter(p => p.id !== id);
    } catch (error) {
        alert(error.response?.data?.message || 'Erro ao excluir');
    }
};

// Helper de Data
const formatDate = (dateString) => {
    return new Date(dateString).toLocaleDateString('pt-BR');
};
</script>

<template>
    <div class="dashboard-container">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="text-white">Minhas Poesias</h2>
            <button class="btn btn-success" @click="openModal()">
                <i class="bi bi-plus-lg"></i> Nova Poesia
            </button>
        </div>

        <div v-if="loading" class="text-center">
            <div class="spinner-border text-primary" role="status"></div>
        </div>

        <div v-else class="table-responsive">
            <table class="table table-dark table-hover align-middle">
                <thead>
                    <tr>
                        <th scope="col">Título</th>
                        <th scope="col">Data</th>
                        <th scope="col" class="text-end">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="poem in poems" :key="poem.id">
                        <td>
                            <span class="fw-bold">{{ poem.title }}</span>
                            <div class="small text-muted text-truncate" style="max-width: 300px;">
                                {{ poem.description }}
                            </div>
                        </td>
                        <td>{{ formatDate(poem.created_at) }}</td>
                        <td class="text-end">
                            <button class="btn btn-sm btn-outline-info me-2" @click="openModal(poem)">
                                Editar
                            </button>
                            <button class="btn btn-sm btn-outline-danger" @click="deletePoem(poem.id)">
                                Excluir
                            </button>
                        </td>
                    </tr>

                    <tr v-if="poems.length === 0">
                        <td colspan="3" class="text-center py-4 text-muted">
                            Você ainda não publicou nenhuma poesia.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="modal fade" id="poemModal" tabindex="-1" aria-hidden="true" ref="modalElement">
            <div class="modal-dialog">
                <div class="modal-content bg-dark text-white border-secondary">
                    <div class="modal-header border-secondary">
                        <h5 class="modal-title">{{ isEditing ? 'Editar Poesia' : 'Nova Poesia' }}</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body">

                        <form @submit.prevent="savePoem">
                            <div class="mb-3">
                                <label for="title" class="form-label">Título</label>
                                <input v-model="form.title" type="text" class="form-control bg-dark text-white"
                                    id="title" required>
                            </div>
                            <div class="mb-3">
                                <label for="description" class="form-label">Poesia</label>
                                <textarea v-model="form.description" class="form-control bg-dark text-white"
                                    id="description" rows="6" required></textarea>
                            </div>

                            <div v-if="errorMessage" class="alert alert-danger mt-2">{{ errorMessage }}</div>

                            <div class="d-flex justify-content-end mt-4">
                                <button type="button" class="btn btn-secondary me-2"
                                    data-bs-dismiss="modal">Cancelar</button>
                                <button type="submit" class="btn btn-primary" :disabled="saving">
                                    {{ saving ? 'Salvando...' : 'Salvar' }}
                                </button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>

    </div>
</template>