<script setup lang="ts">
import {onMounted, ref} from 'vue'
import Video from "@/components/main/first/video.vue";
import AnimImage from '@/components/animation/image.vue'
import AnimText from '@/components/animation/text.vue'
// import Main from "@/components/models/main.vue";

const blockRef = ref(null)
const isVisible = ref(false)

const lines = [
  'Поможем расставить <span class="first-block__title_mob">все</span>',
  '<span class="first-block__title_des">все</span> <span class="first-block__title_blue">точки над IT</span>',
  '<span class="first-block__title_grey">в вашем бизнесе</span>'
]

onMounted(() => {
  const observer = new IntersectionObserver(
      ([entry]) => {
        if (entry.isIntersecting) {
          isVisible.value = true
        }
      },
      {threshold: 0.5}
  )
  if (blockRef.value) {
    observer.observe(blockRef.value)
  }
})
</script>

<template>
  <div ref="blockRef" class="first-block">
    <div class=" page-fit-block">
      <h1 hidden>Comly</h1>
      <p class="first-block__title page__title">
        <i class="first-block__title-dot first-block__title-dot_top"></i>
        <i class="first-block__title-dot first-block__title-dot_bottom"></i>
        <AnimText :isVisible="isVisible" :lines="lines"/>
      </p>
      <Video class="first-block__video"/>
      <p :class="{ 'visible': isVisible }" class="first-block__subtitle"><span>Превращаем внутренние процессы компаний в понятные, удобные и устойчивые цифровые решения.</span>
      </p>

    <!--    КАРТИНКА -->
    <AnimImage class="first-block__anim">
      <img alt="" src="@/../assets/images/abstraction.png">
    </AnimImage>
    <!--    КАРТИНКА -->

    <!--    3D АНИМАЦИЯ-->
<!--            <Main class="first-block__anim-model"/>-->
    <!--    3D АНИМАЦИЯ-->
    </div>
  </div>
</template>

<style lang="sass">
@use '~/sass/styles/color'
@use '~/sass/styles/mixin'

.first-block
  overflow: hidden
  display: flex
  flex-direction: column
  position: relative
  padding: 100px 0 120px

  .page-fit-block
    position: relative

.first-block__video
  position: absolute
  top: 42px
  left: 478px
  z-index: 0

.first-block__anim
  position: absolute
  top: -34px
  right: -120px
  pointer-events: none
  width: 480px
  height: 480px

  img
    width: 100%
    height: 100%

.first-block__anim-model
  position: absolute
  right: -120px
  top: -34px
  width: 500px
  height: 500px
  pointer-events: none

.first-block__title
  width: fit-content
  position: relative
  z-index: 1
  @include mixin.resetText

.first-block__title_blue
  color: color.$blue

.first-block__title_grey
  color: color.$secondary-colors-grey

.first-block__subtitle
  overflow: hidden
  @include mixin.resetText
  @include mixin.font-styles('Manrope', 20px, 500, normal)
  color: color.$dark
  margin-top: 133px
  max-width: 585px

  span
    display: inline-block
    @include mixin.transition
    transition-delay: 1.5s
    opacity: 0
    transform: translateY(100%)

.first-block__subtitle.visible span
  opacity: 1
  transform: translateY(0)

.first-block__title_mob
  display: none

@include mixin.tablet
  .first-block .page-fit-block
    padding: 0
  .first-block__anim
    display: none

  .first-block__video
    top: 21px
    left: auto
    right: 30px
  .first-block__subtitle
    margin-top: 200px

  .first-block
    padding: 20px 40px 0

@include mixin.mobile-mini
  .first-block
    padding: 0 10px
    align-items: center
  .first-block__video
    position: relative
    top: 0
    left: 0
    right: 0
    margin: 52px auto 34px
  .first-block__subtitle
    margin-top: 0
    @include mixin.font-styles('Manrope', 16px, 500, normal)
  .first-block__title_mob
    display: inline
  .first-block__title_des
    display: none

</style>
