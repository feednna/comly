<script setup lang="ts">
import Menu from "@/components/header/menu/index.vue"
import ProjectBtn from '@/components/header/project-btn.vue'
import BurgerBtn from '@/components/header/burger-btn.vue'

import Project from '@/components/header/project/index.vue'
import BurgerMenu from '@/components/header/burger/index.vue'

import Logo from '~/assets/icons/logo.svg'
import LogoMobile from '~/assets/icons/logo-mobile.svg'
import { Link, usePage } from '@inertiajs/vue3'
import { computed } from 'vue'

// Доступ к текущему пути через inertia
const page = usePage()
const currentUrl = computed(() => page.url)

const isHome = computed(() => currentUrl.value === '/')
</script>

<template>
  <header class="header container">
      <component
          :is="isHome ? 'div' : Link"
          :href="!isHome ? '/' : undefined"
          class="header__icon"
      >
          <Logo class="header__icon_desktop"/>
          <LogoMobile class="header__icon_mobile"/>
      </component>
      <Menu />
    <ProjectBtn class="header__project-btn"/>
    <BurgerBtn />
    <Project />
    <BurgerMenu />
  </header>
</template>

<style lang="sass" scoped>
@use '~/sass/styles/mixin'

.header
  display: flex
  padding-top: 12px
  padding-bottom: 12px
  align-items: center
  @include mixin.tablet
    padding-top: 21px
    padding-bottom: 16px
  &__project-btn
    margin-left: auto
  &__icon
    display: flex
    align-items: center
    justify-content: center
    &_desktop
      @include mixin.mobile-mini
        display: none
    &_mobile
      display: none
      @include mixin.mobile-mini
        display: block

</style>
