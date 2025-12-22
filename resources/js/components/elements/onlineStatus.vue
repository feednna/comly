<script setup>

const { online } = defineProps(['online'])

</script>

<template>
  <div :class="['online-status', online && 'online']">
    {{ online ? 'Онлайн' : 'Оффлайн' }}
    <span class="online-status__dot"></span>
  </div>
</template>

<style lang="sass" scoped>
@use '~/sass/styles/mixin'
@use '~/sass/styles/color'

.online-status
  padding: 4px 12px
  display: flex
  justify-content: center
  align-items: center
  width: fit-content
  gap: 5px
  height: 30px
  box-sizing: border-box
  transition: 0.35s
  background-color: color.$lightest-grey
  border-radius: 200px
  color: color.$dark
  text-transform: none
  @include mixin.font-styles('Manrope', 16px, 400, normal)
  &__dot
    display: block
    width: 3px
    height: 3px
    border-radius: 100px
    background-color: color.$dark
  &.online
    background-color: color.$green

</style>
