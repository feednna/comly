<script setup lang="ts">
import CustomLink from '@/components/elements/customLink.vue'
import Layout from "@/components/content/pages/layout.vue";
import AnimText from '@/components/animation/text.vue'

import {onMounted, ref} from "vue";

const visibleSub = ref(false)
onMounted(() => {
  setTimeout(() => {
    visibleSub.value = true
  }, 500)
})
</script>

<template>
  <Layout :title="['ОШИБКА 404!']" class="error-page">
    <template #filter>
      <div class="error__description">
        <img alt="Кажется, вы сбились с пути." class="error__description-gif" src="/src/assets/gifs/outOfWay.gif">
        <div class="error__description-overflow">
          <h2 class="error__description-text">
            <AnimText :isVisible="visibleSub" :lines="['Кажется, вы', 'сбились с пути.']"/>
          </h2>
        </div>
      </div>
      <div class="error__links">
        <CustomLink number="01." text="На главную" to="/"/>
        <CustomLink number="02." text="Обратная связь" to="/"/>
      </div>
    </template>
  </Layout>
</template>

<style lang="sass">
@use '~/sass/styles/color'
@use '~/sass/styles/mixin'

.error-page .page__title-block
  margin-top: 70px

.error
  max-width: 1440px
  margin: auto
  display: flex
  flex-direction: column
  gap: 20px

.error__title
  color: color.$dark
  @include mixin.font-styles('Cygre', 54px, 700, 110%)
  @include mixin.resetText

.error__description-overflow
  overflow: hidden

.error__description
  display: flex
  gap: 30px
  height: 177px
  align-items: center
  margin-top: -10px

.error__description-gif
  min-width: 298px
  height: 161px
  object-fit: cover

.error__description-text
  color: color.$secondary-colors-grey
  @include mixin.font-styles('Cygre', 54px, 700, 110%)
  @include mixin.resetText
  text-transform: uppercase
  animation: animation-title 1s forwards ease-out

.error__links
  display: flex
  gap: 30px
  margin-top: 93px

@include mixin.tablet
  .error
    gap: 20px
    max-width: 100%
    padding: 0 10px

    h1
      font-size: 36px

    h2
      font-size: 36px
  .error__description
    gap: 20px
    flex-direction: column
    width: 100%
    height: auto
    align-items: flex-start
    .error__description-text
      text-transform: none
  .error__description-gif
    min-width: 100%
  .error__links
    margin-top: 0px
    flex-direction: column
    gap: 0

    a:not(:first-child)
      margin-top: -1px

  .error__description-text
    @include mixin.font-styles('Cygre', 36px, 700, 98%)
</style>
