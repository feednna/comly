<script setup>

import { onMounted, onUnmounted } from 'vue'

import CloseCircle from '@/components/icons/close-circle.vue'
import ProjectBtn from '@/components/header/project-btn.vue'

import MobileMenu from '@/components/header/mobileMenu/index.vue'

import { useProjectModalStore } from '@/store/header/projectModal.ts'
import { useBurgerMenuStore } from '@/store/header/burgerMenu.js'

const projectModalStore = useProjectModalStore()
const burgerMenuStore = useBurgerMenuStore()

const closeMenu = () => {
  document.body.classList.remove('scroll-disabled')
  burgerMenuStore.toggleMenu(false)
}

const onResize = (e) => {
  if (window.innerWidth >= 1199) {
    closeMenu()
  }
}

onMounted(() => {
  window.addEventListener('resize', onResize)
})

onUnmounted(() => {
  window.removeEventListener('resize', onResize)
})

</script>

<template>
  <div :class="['burger-menu', burgerMenuStore.isVisible && 'visible']">
    <div class="burger-menu__container">
      <button class="burger-menu__close" @click="closeMenu">
        <CloseCircle />
      </button>
      <div  class="burger-menu__scroll">
        <MobileMenu/>
        <ProjectBtn :showIconOnMobile="true" class="burger-menu__project-btn"/>
      </div>

    </div>
  </div>
</template>

<style lang="sass" scoped>

@use '~/sass/styles/color'
@use '~/sass/styles/mixin'

.burger-menu
  position: fixed
  pointer-events: none
  z-index: 8
  display: flex
  top: 0
  left: 0
  width: 100%
  height: 100%
  @include mixin.transition
  background-color: rgba(31, 38, 48, 0.60)
  opacity: 0
  &.visible
    opacity: 1
    pointer-events: all
    .burger-menu__container
      transform: translateX(0%)
  &__close
    background-color: transparent
    width: 40px
    height: 40px
    border-radius: 100px
    cursor: pointer
    border: none
    display: flex
    padding: 0
    margin-left: auto
  &__container
    position: relative
    display: flex
    flex-direction: column
    gap: 20px
    overflow: hidden
    padding: 24px 20px
    width: 100%
    margin: 0
    transition: transform 0.35s ease-out, opacity 0.5s ease-out
    transform: translateX(100%)
    box-sizing: border-box
    background-color: color.$white
    @include mixin.tablet
      padding: 24px 20px
      width: 100%
      margin: 0
  &__project-btn
    margin: auto 0 0 0
.burger-menu__scroll
  height: 100%
  display: flex
  flex-direction: column
  justify-content: space-between
  gap: 20px
  overflow: auto
</style>
