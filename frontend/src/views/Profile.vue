<script setup>
import { ref, reactive, onMounted } from 'vue';
import { useAuthStore } from '../stores/auth';
import http from '../services/http';

const auth = useAuthStore();
const loadingProfile = ref(false);
const loadingPass = ref(false);
const uploadingPhoto = ref(false);
const fileInput = ref(null);

// Form de Dados
const userForm = reactive({
    firstName: '',
    lastName: '',
    phone: ''
});

// Form de Senha
const passForm = reactive({
    current_password: '',
    new_password: ''
});

// Carregar dados ao abrir a tela
onMounted(() => {
    if (auth.user) {
        userForm.firstName = auth.user.firstName;
        userForm.lastName = auth.user.lastName;
        userForm.phone = auth.user.phone;
    }
});

// 1. Atualizar Perfil
const updateProfile = async () => {
    loadingProfile.value = true;
    try {
        await http.put('/protected/user/profile', userForm);
        alert('Dados atualizados com sucesso!');
        // Atualiza os dados no Pinia para refletir na Navbar
        await auth.fetchUser();
    } catch (error) {
        alert(error.response?.data?.message || 'Erro ao atualizar perfil');
    } finally {
        loadingProfile.value = false;
    }
};

const getImageUrl = (path) => {
    if (!path) return 'https://placehold.co/150?text=Foto';
    return `http://localhost:8080/${path}`;
};

const handleFileUpload = async (event) => {
    const file = event.target.files[0];
    if (!file) return;

    // Validação simples no front antes de enviar
    if (file.size > 2 * 1024 * 1024) {
        alert("A imagem é muito grande (Máx: 2MB).");
        return;
    }

    uploadingPhoto.value = true;

    // Para enviar arquivos, usamos FormData
    const formData = new FormData();
    formData.append('image', file); // 'image' deve bater com o nome esperado no Controller

    try {
        const response = await http.post('/protected/user/profile/image', formData, {
            headers: {
                'Content-Type': 'multipart/form-data'
            }
        });

        alert('Foto atualizada!');

        // Atualiza o usuário no Pinia para refletir a nova foto na Navbar instantaneamente
        await auth.fetchUser();

    } catch (error) {
        alert(error.response?.data?.message || 'Erro ao enviar imagem.');
    } finally {
        uploadingPhoto.value = false;
        // Limpa o input para permitir selecionar a mesma foto novamente se quiser
        if (fileInput.value) fileInput.value.value = '';
    }
};

// 2. Trocar Senha
const changePassword = async () => {
    loadingPass.value = true;
    try {
        await http.patch('/protected/user/profile/password', passForm);
        alert('Senha alterada com sucesso!');
        passForm.current_password = '';
        passForm.new_password = '';
    } catch (error) {
        alert(error.response?.data?.message || 'Erro ao trocar senha');
    } finally {
        loadingPass.value = false;
    }
};

// 3. Excluir Conta
const deleteAccount = async () => {
    const confirmacao = prompt('Para confirmar a exclusão, digite "DELETAR":');

    if (confirmacao === 'DELETAR') {
        try {
            await http.delete('/protected/user/profile');
            alert('Conta excluída. Sentiremos sua falta!');
            auth.logout(); // Desloga e manda pra Home
        } catch (error) {
            alert(error.response?.data?.message || 'Erro ao excluir conta');
        }
    }
};
</script>

<template>
    <div class="container mt-4">
        <h2 class="mb-4 text-warning">Meu Perfil</h2>

        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="card bg-dark border-secondary text-white h-100">
                    <div class="card-header border-secondary">Dados Pessoais</div>
                    <div class="card-body">
                        <form @submit.prevent="updateProfile">
                            <div class="text-center mb-4">
                                <img :src="getImageUrl(auth.user?.imageProfile)" alt="Perfil"
                                    class="rounded-circle border border-3 border-warning mb-3"
                                    style="width: 120px; height: 120px; object-fit: cover;">

                                <input type="file" ref="fileInput" class="d-none" accept="image/*"
                                    @change="handleFileUpload">

                                <div>
                                    <button type="button" class="btn btn-sm btn-outline-light"
                                        @click="$refs.fileInput.click()" :disabled="uploadingPhoto">
                                        <span v-if="uploadingPhoto" class="spinner-border spinner-border-sm"></span>
                                        {{ uploadingPhoto ? 'Enviando...' : 'Alterar Foto' }}
                                    </button>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nome</label>
                                    <input v-model="userForm.firstName" type="text"
                                        class="form-control bg-dark text-white" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Sobrenome</label>
                                    <input v-model="userForm.lastName" type="text"
                                        class="form-control bg-dark text-white" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Telefone</label>
                                <input v-model="userForm.phone" type="text" class="form-control bg-dark text-white"
                                    v-maska data-maska="(##) #####-####">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">E-mail</label>
                                <input :value="auth.user?.email" type="text"
                                    class="form-control bg-secondary text-white" disabled>
                                <div class="form-text text-light">O e-mail não pode ser alterado.</div>
                            </div>

                            <button type="submit" class="btn btn-primary" :disabled="loadingProfile">
                                {{ loadingProfile ? 'Salvando...' : 'Salvar Alterações' }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-6 mb-4">

                <div class="card bg-dark border-secondary text-white mb-4">
                    <div class="card-header border-secondary">Trocar Senha</div>
                    <div class="card-body">
                        <form @submit.prevent="changePassword">
                            <div class="mb-3">
                                <label class="form-label">Senha Atual</label>
                                <input v-model="passForm.current_password" type="password"
                                    class="form-control bg-dark text-white" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Nova Senha</label>
                                <input v-model="passForm.new_password" type="password"
                                    class="form-control bg-dark text-white" required minlength="6">
                            </div>
                            <button type="submit" class="btn btn-warning" :disabled="loadingPass">
                                {{ loadingPass ? 'Atualizando...' : 'Atualizar Senha' }}
                            </button>
                        </form>
                    </div>
                </div>

                <div class="card border-danger bg-transparent text-white">
                    <div class="card-header border-danger text-danger">Zona de Perigo</div>
                    <div class="card-body">
                        <p class="card-text small">
                            Ao excluir sua conta, todas as suas poesias serão removidas permanentemente. Essa ação não
                            pode ser desfeita.
                        </p>
                        <button @click="deleteAccount" class="btn btn-outline-danger w-100">
                            Excluir Minha Conta
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>
</template>