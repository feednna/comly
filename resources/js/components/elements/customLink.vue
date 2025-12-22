<script setup type="ts">
import { Link } from '@inertiajs/vue3'
import arrowBlue from '~/assets/icons/arrow-blue.svg'

defineProps(['to', 'number', 'text'])
</script>

<template>
  <Link class="custom-link" :href="to">
    <div class="custom-link__text" v-if="text || number">
      <p v-if="number">{{number}}</p>
      <p v-if="text">{{text}}</p>
    </div>
    <arrowBlue/>
  </Link>
</template>

<style scoped lang="sass">
@use '~/sass/styles/color'
@use '~/sass/styles/mixin'

.custom-link
  @include mixin.resetText
  display: flex
  padding: 10px 0
  border-top: 1px solid color.$dark
  border-bottom: 1px solid color.$dark
  //text-wrap: nowrap
  align-items: center
  max-width: 100%
  width: 100%
  justify-content: space-between
  svg
    min-width: 36px
    min-height: 36px
    width: 36px
    height: 36px
    @include mixin.transition
  p
    color: color.$dark
    @include mixin.font-styles('Manrope', 20px, 400, normal)
    @include mixin.resetText

.custom-link__text
  display: flex
  gap: 8px


.custom-link
  @include mixin.hover
    svg
      rotate: -45deg


</style>
