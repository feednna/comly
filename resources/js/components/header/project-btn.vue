<script setup>

import ArrowInCircle from '~/assets/icons/arrow-in-circle.svg'

import { useProjectModalStore } from '@/store/header/projectModal.ts'

const { showIconOnMobile } = defineProps(['showIconOnMobile'])

const proejctModalStore = useProjectModalStore()

const openModal = () => {
  document.body.classList.add('scroll-disabled')
  proejctModalStore.toggleModal(true)
}

</script>

<template>
  <a class="project-btn" @click="openModal">
    <span class="project-btn__text">
      Обсудить проект
    </span>
    <span :class="['project-btn__icon', showIconOnMobile && 'show']">
      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
        <path
          d="M17.073 12.6106H5.5C5.35767 12.6106 5.23875 12.5628 5.14325 12.4673C5.04775 12.3718 5 12.2529 5 12.1106C5 11.9682 5.04775 11.8493 5.14325 11.7538C5.23875 11.6583 5.35767 11.6106 5.5 11.6106H17.073L13.3385 7.87605C13.241 7.77855 13.19 7.6638 13.1855 7.5318C13.181 7.39964 13.232 7.27847 13.3385 7.1683C13.4487 7.05797 13.5676 7.00189 13.6953 7.00005C13.8228 6.99805 13.9417 7.05222 14.052 7.16255L18.4345 11.5451C18.5218 11.6324 18.5831 11.7216 18.6182 11.8126C18.6536 11.9036 18.6712 12.0029 18.6712 12.1106C18.6712 12.2182 18.6536 12.3176 18.6182 12.4086C18.5831 12.4996 18.5218 12.5887 18.4345 12.6761L14.052 17.0586C13.9545 17.1561 13.8387 17.2071 13.7048 17.2116C13.5708 17.2161 13.4487 17.1631 13.3385 17.0528C13.232 16.9426 13.1778 16.8247 13.176 16.6991C13.174 16.5734 13.2282 16.4554 13.3385 16.3451L17.073 12.6106Z"
          fill="white" />
      </svg>
    </span>
  </a>
</template>

<style lang="sass" scoped>

@use '~/sass/styles/mixin'
@use '~/sass/styles/color'

.project-btn
  display: flex
  gap: 14px
  align-items: flex-start
  cursor: pointer
  width: fit-content
  height: fit-content
  @include mixin.hover
    .project-btn__icon
      transform: scale(1.112)
    .project-btn__text
      border-bottom: 1px solid color.$white

.project-btn__icon
  display: flex
  justify-content: center
  align-items: center
  width: 36px
  height: 36px
  border-radius: 200px
  @include mixin.transition
  background-color: color.$blue
  &.show
    @include mixin.laptop
      display: flex
  @include mixin.laptop
    display: none

.project-btn__text
  height: 29px
  display: flex
  text-align: center
  align-items: flex-end
  @include mixin.font-styles('Cygre', 18px, 500, normal)
  margin: 0
  border-bottom: 1px solid color.$dark
  @include mixin.transition

</style>
