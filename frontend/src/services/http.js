import axios from 'axios';

const http = axios.create({
    baseURL: 'http://localhost:8080', // Endereço da nossa API Docker
    headers: {
        'Content-Type': 'application/json'
    }
});

// Interceptor: Adiciona o Token automaticamente em toda requisição se ele existir
// Isso atende ao requisito [cite: 61] "Axios com interceptors"
http.interceptors.request.use(
    (config) => {
        const token = localStorage.getItem('token');
        if (token) {
            config.headers.Authorization = `Bearer ${token}`;
        }
        return config;
    },
    (error) => {
        return Promise.reject(error);
    }
);

export default http;