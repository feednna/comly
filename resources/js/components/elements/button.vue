<script setup>

const { typeButton, text, type, size } = defineProps(['text', 'size', 'typeButton', 'dot', 'type'])

</script>

<template>
  <button :class="['button', typeButton, size, !!$slots.default && 'with-icon']" :type="type">
    <template v-if="typeButton === 'play'">
      <svg xmlns="http://www.w3.org/2000/svg" width="20" height="23" viewBox="0 0 20 23" fill="none">
        <path fill-rule="evenodd" clip-rule="evenodd"
          d="M19.5765 12.049L1.12941 22.7784C0.658824 23.0607 0 22.6843 0 22.1195V0.754841C0 0.190135 0.658824 -0.186335 1.12941 0.0960178L19.5765 10.8254C20.1412 11.1078 20.1412 11.7666 19.5765 12.049Z"
          fill="white" />
      </svg>
    </template>
    <template v-else>
      {{ text }}
      <span v-if="dot" class="button__dot"></span>
      <span v-else-if="!!$slots.default" class="button__icon">
        <slot></slot>
      </span>
    </template>
  </button>
</template>

<style lang="sass">

@use '~/sass/styles/color'
@use '~/sass/styles/mixin'

.button
  display: flex
  flex: none
  padding: 20px 30px
  justify-content: center
  align-items: center
  gap: 8px
  border: none
  cursor: pointer
  box-sizing: border-box
  border-radius: 200px
  @include mixin.font-styles('Manrope', 18px, 400, normal)
  @include mixin.transition
  &__dot
    width: 6px
    height: 6px
    border-radius: 100px
    display: block
    background-color: color.$dark
    @include mixin.transition
  @include mixin.hover
    .button__dot
      background-color: color.$green
  svg
    path
      @include mixin.transition

.play
  width: 81px
  height: 81px
  padding: 0
  background: color.$blue
  &.big
    width: 100px
    height: 100px
  &.small
    width: 55px
    height: 55px
    svg
      width: 13px
      height: 15px
  svg
    transform: translateX(3px)
  @include mixin.hover
    transform: scale(1.24)


.on-primary
  padding: 10px 24px
  background-color: color.$white
  color: color.$blue
  @include mixin.hover
    background-color: color.$green
  .button__icon
    width: 28px
    height: 28px
    svg
      width: 28px
      height: 28px

.primary
  padding: 16px 24px
  height: 57px
  background-color: color.$blue
  color: color.$green
  @include mixin.hover
    background-color: color.$blue-hover
  &.big
    padding: 20px 30px
    height: 68px
  .button__icon
    width: 28px
    height: 28px
    svg
      width: 28px
      height: 28px

.button__icon
  flex: none
  display: flex
  align-items: center
  justify-content: center

.primary.with-icon
  @include mixin.hover
    background-color: color.$dark

.border
  padding: 14px 30px
  height: 47px
  border: 1px solid color.$dark
  background-color: transparent
  color: color.$dark
  text-transform: uppercase
  .button__icon
    width: 24px
    height: 24px
    svg
      width: 24px
      height: 24px
  @include mixin.hover
    color: color.$white
    background-color: color.$blue
    border: 1px solid color.$blue
</style>
