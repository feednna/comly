<script setup lang="ts">
import AnimText from '@/components/animation/text.vue'

import {onMounted, ref} from "vue";

const visibleSub = ref(false)
onMounted(() => {
  setTimeout(() => {
    visibleSub.value = true
  }, 0)
})
</script>

<template>
  <div class="server-error">
    <div class="server-error__main">
      <h1 class="server-error__title">
        <AnimText :isVisible="visibleSub" :lines="['СЕРВЕР ВРЕМЕННО', 'НЕДОСТУПЕН']"/>
      </h1>
      <img alt="Сервер недоступен" class="server-error__gif" src="/src/assets/gifs/serverError.gif">
    </div>
    <div class="server-error__connect">
      <p class="server-error__connect-text">Для связи воспользуйтесь <a class="server-error__connect-link"
                                                                        href="tel:84956788798">8 {495} 678 87 98</a> или
        <a class="server-error__connect-link" href="mailto:info@comly.ru">info@comly.ru</a></p>
    </div>
  </div>
</template>

<style lang="sass" scoped>
@use '~/sass/styles/color'
@use '~/sass/styles/mixin'

.server-error
  max-width: 595px
  margin: 50px auto
  display: flex
  flex-direction: column
  align-items: center
  gap: 30px

.server-error__main
  display: flex
  flex-direction: column
  gap: 20px
  align-items: center

.server-error__title
  @include mixin.resetText
  @include mixin.font-styles('Cygre', 54px, 700, 110%)
  color: color.$dark
  text-align: center
  animation: animation-title 1s forwards ease-out

.server-error__gif
  width: 298px
  height: 161px
  object-fit: cover

.server-error__connect-text
  @include mixin.resetText
  @include mixin.font-styles('Manrope', 20px, 400, normal)
  color: color.$dark

.server-error__connect-link
  @include mixin.resetText
  @include mixin.font-styles('Manrope', 20px, 400, normal)
  color: color.$blue
  text-wrap: nowrap

@include mixin.tablet
  .server-error
    max-width: 100%
    padding: 0 10px
  .server-error__title
    font-size: 36px
  .server-error__main
    width: 100%
  .server-error__gif
    width: 100%
    height: 173px
  .server-error__title
    text-align: left
</style>
