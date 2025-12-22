<script setup lang="ts">

import { ref, onMounted } from 'vue'

import Button from '@/components/elements/button.vue'

const isVisible = ref(true)

onMounted(() => {
    if (localStorage.getItem('cookiesAccepted') === 'true') {
        isVisible.value = false
    }
})

function acceptCookies() {
    localStorage.setItem('cookiesAccepted', 'true')
    isVisible.value = false
}
</script>

<template>
    <Transition name="cookies-transition">
        <div class="cookies" v-if="isVisible">
            <div class="cookies__container container">
                <p>
                    Этот сайт использует файлы cookie. Вы можете ознакомиться с
                    <a class="base-link_white" href="/" target="_blank">правилами использования файлов cookie</a>
                </p>
                <Button
                    text="Хорошо"
                    typeButton="on-primary"
                    @click="acceptCookies"
                />
            </div>
        </div>
    </Transition>
</template>

<style scoped lang="sass">

@use '~/sass/styles/color'
@use '~/sass/styles/mixin'

.cookies
  color: color.$white
  box-sizing: border-box
  background-color: color.$blue-95
  padding: 14px 0
  width: 100%
  position: fixed
  bottom: 0
  left: 0
  z-index: 100
  &__container
    display: flex
    align-items: center
    gap: 10px
    justify-content: space-between
    @include mixin.tablet
      align-items: start
      flex-direction: column
  button
    font-size: 16px
  p
    @include mixin.font-styles('Manrope', 16px, 400, normal)
    @include mixin.tablet
      font-size: 14px

.cookies-transition-enter-active,
.cookies-transition-leave-active
  transition: transform 0.35s ease-out, opacity 0.35s ease-out

.cookies-transition-enter-from
  transform: translateY(100%)
  opacity: 0

.cookies-transition-enter-to
  transform: translateY(0)
  opacity: 1

.cookies-transition-leave-from
  transform: translateY(0)
  opacity: 1

.cookies-transition-leave-to
  transform: translateY(100%)
  opacity: 0

</style>
