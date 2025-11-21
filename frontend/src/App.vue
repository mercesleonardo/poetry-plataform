<script setup>
import Navbar from './components/Navbar.vue';
import Footer from './components/Footer.vue'; // <--- Importar
</script>

<template>
  <div class="d-flex flex-column min-vh-100">

    <Navbar />

    <div class="container mt-4 flex-grow-1">
      <router-view v-slot="{ Component }">
        <transition name="fade" mode="out-in">
          <component :is="Component" />
        </transition>
      </router-view>
    </div>

    <Footer />
  </div>
</template>

<style>
/* Transição suave entre páginas */
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.2s ease;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}
</style>