<script setup lang="ts">
import { Link } from "@inertiajs/vue3";
const { title, link, disabled } = defineProps(['title', 'link', 'disabled'])

</script>

<template>
  <Link
    :class="['footer__nav-item', disabled && 'disabled']"
    :href="!disabled ? link : ''"
  >
    {{ title }}
  </Link>
</template>

<style scoped lang="sass">
@use '~/sass/styles/mixin'
@use '~/sass/styles/color'

.footer__nav-item
  height: 46px
  @include mixin.resetText
  @include mixin.transition
  @include mixin.font-styles('Manrope', 16px, 500, normal)
  display: flex
  align-items: center
  color: color.$dark
  @include mixin.hover
    color: color.$blue
  &.disabled
    color: color.$secondary-colors-grey
    pointer-events: none
  @include mixin.mobile-mini
    height: 44px

</style>
