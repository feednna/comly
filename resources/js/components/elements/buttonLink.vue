<script setup type="ts">
import { Link } from '@inertiajs/vue3'
const props = defineProps(['text', 'size', 'typeButton', 'dot', 'type', 'to'])

</script>

<template>
  <Link :href="to" :class="['button', 'reset-link', typeButton, size, !!$slots.default && 'with-icon']" :type="type" >
    {{ text }}
    <span v-if="dot" class="button__dot"></span>
    <span v-else-if="!!$slots.default" class="button__icon">
        <slot></slot>
      </span>
  </Link>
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
