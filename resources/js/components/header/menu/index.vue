<script setup lang="ts">
import Item from "@/components/header/menu/item.vue"
import { ref, onMounted } from 'vue'

interface MenuItem {
    title: string
    link: string
}

const menuData = ref<MenuItem[]>([])

onMounted(async () => {
    const res = await fetch('/api/menu')
    menuData.value = await res.json()
})


</script>

<template>
  <nav class="header__menu menu">
    <Item
      v-for="(item, index) in menuData"
      :title="item.title"
      :link="item.link"
    />
  </nav>
</template>

<style lang="sass" scoped>

@use '~/sass/styles/mixin'

.menu
  display: flex
  gap: 48px
  align-items: center
  margin-left: 201px
  @include mixin.tablet
    display: none
    margin-left: 0

</style>
