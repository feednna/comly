<script setup type="ts">
import { Link } from "@inertiajs/vue3";

const { title, link, disabled } = defineProps(['title', 'link', 'disabled'])
</script>

<template>
  <Link
    :class="['menu__item', disabled && 'disabled']"
    :href="!disabled ? link : ''"
  >
    {{ title }}
  </Link>
</template>

<style scoped lang="sass">
@use '~/sass/styles/mixin'
@use '~/sass/styles/color'

.menu__item
  @include mixin.resetText
  @include mixin.font-styles('Cygre', 18px, 500, normal)
  color: color.$dark
  width: fit-content
  @include mixin.transition
  @include mixin.hover
    color: color.$blue
  &.disabled
    color: color.$secondary-colors-grey
    pointer-events: none
  @include mixin.tablet
    @include mixin.font-styles('Cygre', 18px, 500, 29px)

</style>
