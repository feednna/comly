<script setup lang="ts">
import { Link } from '@inertiajs/vue3'
const props = defineProps([
    'data'
])

import Arrow from '~/assets/icons/arrow-in-circle.svg'
</script>

<template>
    <Link :href="data.url" class="breadcrumb breadcrumb_desk">{{data.title}}</Link>
    <Link :href="data.url" class="breadcrumb breadcrumb_mobile"><Arrow/> {{data.titleMobile}}</Link>
</template>

<style lang="sass">
@use '~/sass/styles/color'
@use '~/sass/styles/mixin'

.breadcrumb
  @include mixin.resetText
  @include mixin.font-styles('Manrope', 14px, 400, normal)
  color: color.$black
  width: fit-content
.breadcrumb_mobile
  display: none
@include mixin.mobile-mini
  .breadcrumb_mobile
    display: flex
    align-items: center
    gap: 4px
    svg
      transform: scaleX(-1)
      width: 24px
      height: 24px

  .breadcrumb_desk
    display: none
</style>
