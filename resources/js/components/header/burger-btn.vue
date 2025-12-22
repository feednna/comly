<script setup>

import { useBurgerMenuStore } from '@/store/header/burgerMenu.js'

const burgerMenuStore = useBurgerMenuStore()

const openMenu = () => {
  document.body.classList.add('scroll-disabled')
  burgerMenuStore.toggleMenu(true)
}

</script>

<template>
  <button class="burger-menu" @click="openMenu">
    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
      <mask id="mask0_103_4312" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="24" height="24">
        <rect width="24" height="24" fill="#D9D9D9" />
      </mask>
      <g mask="url(#mask0_103_4312)">
        <path d="M3.5 7V5.5H20.5V7H3.5ZM3.5 18.5V17H20.5V18.5H3.5ZM3.5 12.75V11.25H20.5V12.75H3.5Z" fill="white" />
      </g>
    </svg>
  </button>
</template>

<style lang="sass" scoped>

@use '~/sass/styles/mixin'
@use '~/sass/styles/color'

.burger-menu
  cursor: pointer
  border: none
  background-color: color.$blue
  width: 36px
  height: 36px
  display: none
  align-items: center
  justify-content: center
  border-radius: 200px
  @include mixin.laptop
    display: flex
    margin-left: 20px

</style>
