<script setup lang="ts">
import Button from '@/components/elements/button.vue'
import AnimText from '@/components/animation/text.vue'
import {useProjectModalStore} from '@/store/header/projectModal.ts'
import {onMounted, ref, watch, onUnmounted} from "vue";

const projectModalStore = useProjectModalStore()
// const blockRef = ref(null)
const isVisible = ref(false)
const lines = [
  'Обсудим ваши задачи',
  'и найдём идеальное',
  'IT-решение'
]

const linesMob = [
  'Обсудим ваши',
  'задачи и найдём',
  'идеальное IT-',
  'решение'
]
const openModal = () => {
  document.body.classList.add('scroll-disabled')
  projectModalStore.toggleModal(true)
}

const blockRef = ref<HTMLElement | null>(null)
let observer: IntersectionObserver | null = null

watch(blockRef, (el) => {
  if (!el) return

  observer = new IntersectionObserver(
    ([entry]) => {
      if (entry.isIntersecting) {
        isVisible.value = true
      }
    },
    { threshold: 0.5 }
  )

  observer.observe(el)
})
onUnmounted(() => {
  observer?.disconnect()
})


import PenIcon from '~/assets/icons/stylus.svg'
</script>

<template>
  <div ref="blockRef" class="form-outer">
    <div class="form container page-fit-block">
      <div class="form__container">
        <div class="form__left">
          <div class="form__circle form__circle_big"></div>
          <div class="form__circle form__circle_small"></div>
          <p class="form__text">Проконсультируем и предложим оптимальный путь сотрудничества</p>
          <h2 class="form__title form__title_desk">
            <AnimText :isVisible="isVisible" :lines="lines"/>
          </h2>
          <h2 class="form__title form__title_mob">
            <AnimText :isVisible="isVisible" :lines="linesMob"/>
          </h2>
          <Button class="form__btn" size="big" text="Обсудить проект" typeButton="primary" @click="openModal">
            <PenIcon/>
          </Button>
        </div>


        <div class="form__right">
          <!--   КАРТИНКА   -->
          <img alt="" src="@/../assets/images/abstraction2.png">
          <!--  КАРТИНКА    -->

          <!--  3D АНИМАЦИЯ    -->
          <!--            <Footer />-->
          <!--   3D АНИМАЦИЯ   -->
        </div>
      </div>
    </div>
  </div>
</template>

<style lang="sass">

@use '~/sass/styles/mixin'
@use '~/sass/styles/color'

.form-outer
  position: relative
  overflow: hidden

.form__container
  position: relative

.form__right
  position: absolute
  right: -120px
  top: 0
  width: 500px
  height: 400px
  overflow: hidden
  pointer-events: none

  img

    object-fit: contain
    object-position: center
    width: 100%
    height: 100%

  @include mixin.tablet
    right: -60px
    width: 280px
    height: 280px
    top: 50%
    transform: translateY(-50%)
  @include mixin.mobile-mini
    display: none


.form__container
  padding: 38px 0 44px 0
  display: flex
  @include mixin.tablet
    padding: 20px 0
    justify-content: space-between
  @include mixin.mobile-mini
    padding: 0

.form__left
  position: relative
  width: 718px
  flex: none
  @include mixin.tablet
    width: 491px
  @include mixin.mobile-mini
    width: 100%

.form__circle
  position: absolute
  background-color: color.$green
  border-radius: 100px
  z-index: 2

  &_big
    width: 30px
    height: 30px
    top: 96px
    right: -30px
    @include mixin.tablet
      width: 28px
      height: 28px
      right: 28px
      top: 85px
    @include mixin.mobile-mini
      width: 30px
      height: 30px
      right: 0
      top: unset
      bottom: 123px

  &_small
    width: 20px
    height: 20px
    left: 360px
    bottom: 125px
    @include mixin.tablet
      width: 10px
      height: 10px
      bottom: 130px
      left: 208px
    @include mixin.tablet
      width: 20px
      height: 20px
      left: 0
      bottom: 78px

.form__text
  @include mixin.resetText
  @include mixin.font-styles('Manrope', 18px, 400, normal)
  @include mixin.mobile-mini
    @include mixin.font-styles('Manrope', 16px, 500, normal)

.form__title
  @include mixin.resetText
  @include mixin.font-styles('Cygre', 54px, 700, 110%)
  text-transform: uppercase
  margin-top: 6px
  @include mixin.tablet
    @include mixin.font-styles('Cygre', 40px, 700, 110%)
  @include mixin.mobile-mini
    @include mixin.font-styles('Cygre', 36px, 700, 98%)
    text-transform: none
    margin-top: 12px

.form__btn
  margin-top: 48px
  @include mixin.mobile-mini
    width: 100%

.form__title_mob
  display: none

@include mixin.tablet
  .form__title_mob
    display: block
  .form__title_desk
    display: none
</style>
