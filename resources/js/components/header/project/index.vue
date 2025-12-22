<script setup>
import FirstStep from './first-step.vue'
import SecondStep from './second-step.vue'
import CloseCircle from '@/components/icons/close-circle.vue'

import { useProjectModalStore } from '@/store/header/projectModal.ts'
import { ref } from "vue";

const projectModalStore = useProjectModalStore()
const isClosing = ref(false)
const isSwitching = ref(false)
const nextStep = ref(null)

function closeModal(event) {
  document.body.classList.remove('scroll-disabled')
  isClosing.value = true
  setTimeout(() => {
    projectModalStore.toggleModal(false)
    isClosing.value = false
  }, 600)
}

function goToStep(step) {
  isSwitching.value = true
  nextStep.value = step
  setTimeout(() => {
    projectModalStore.isLastStep = step === 'second'
    isSwitching.value = false
  }, 600)
}
</script>

<template>
  <div v-show="!projectModalStore.isLastStep"
       :class="['project-modal',
                projectModalStore.isVisible && !isClosing ? 'visible' : '',
                isClosing ? 'closing' : '']"
       @click="closeModal">
    <div class="project-modal__container" @click.stop>
      <button class="project-modal__close" @click="closeModal">
        <CloseCircle />
      </button>
        <div
          class="animate-container"
          :key="'first-step'"
        >
          <FirstStep/>
        </div>
    </div>
  </div>

  <div v-show="projectModalStore.isLastStep"
       :class="['project-modal',
                projectModalStore.isVisible && !isClosing ? 'visible' : '',
                isClosing ? 'closing' : '']"
       @click="closeModal">
  <div class="project-modal__container" @click.stop>
      <button class="project-modal__close" @click="closeModal">
        <CloseCircle />
      </button>
      <div
          class="animate-container"
          :key="'second-step'"
      >
        <SecondStep/>
      </div>
    </div>
  </div>
</template>

<style lang="sass" scoped>

@use '~/sass/styles/color'
@use '~/sass/styles/mixin'

.project-modal
  position: fixed
  pointer-events: none
  z-index: 10
  display: flex
  top: 0
  left: 0
  width: 100%
  height: 100%
  @include mixin.transition
  background-color: rgba(31, 38, 48, 0.60)
  opacity: 0
  cursor: pointer
  &.visible
    opacity: 1
    pointer-events: all
    .project-modal__container
      animation: bounceIn 0.6s ease forwards
  &.closing
    pointer-events: none
    opacity: 1
    .project-modal__container
      animation: bounceOut 0.6s ease forwards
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
    cursor: default
    position: relative
    overflow: hidden
    padding: 24px 40px 84px
    margin: auto 0 auto auto
    width: 632px
    max-height: 671px
    height: 100%
    transition: transform 0.35s ease-out
    animation: bounceOut 0.6s ease forwards
    box-sizing: border-box
    background-color: color.$white
    display: flex
    flex-direction: column
    @include mixin.tablet
      padding: 24px 20px
      width: 100%
      margin: 0
      max-height: 100%
.animate-container
  height: 100%
  overflow: auto
  box-sizing: border-box
  @include mixin.tablet
    padding-top: 20px
@keyframes bounceIn
  0%
    transform: translateX(100%)
  80%
    transform: translateX(-30px)
  100%
    transform: translateX(0)

@keyframes bounceOut
  0%
    transform: translateX(0)
  20%
    transform: translateX(-30px)
  100%
    transform: translateX(100%)

</style>
