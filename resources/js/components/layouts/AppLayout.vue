<script setup lang="ts">
import Header from '@/components/header/index.vue'
import Footer from '@/components/footer/index.vue'
import Cookies from '@/components/elements/cookies.vue'
</script>

<template>
    <Header />
    <Cookies />
    <main><slot /></main>
    <Footer />
</template>
