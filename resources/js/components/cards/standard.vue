<script setup lang="ts">
const props = defineProps([
  'title',
  'text',
  'icon'
])
</script>

<template>
  <div class="card-standard">
      <img v-if="icon" :src="icon" alt="icon" class="card-standard__icon"/>
    <p v-if="title" class="card-standard__title">{{ title }}</p>
    <p class="card-standard__text">{{ text }}</p>
  </div>
</template>

<style lang="sass">
@use '~/sass/styles/color'
@use '~/sass/styles/mixin'

.card-standard
  display: flex
  padding: 25px
  flex-direction: column
  align-items: flex-start
  gap: 16px
  flex: 1 0 0
  box-sizing: border-box
  border: 1px solid color.$dark

.card-standard__icon
  height: 26px
  width: auto
  object-fit: contain
  object-position: left
  padding: 0 0 18px 0

.card-standard__title
  @include mixin.resetText
  @include mixin.font-styles('Manrope', 16px, 500, normal)
  color: color.$dark

.card-standard__text
  @include mixin.resetText
  @include mixin.font-styles('Manrope', 18px, 400, normal)
  color: color.$secondary-text-grey

@include mixin.tablet
  .card-standard
    gap: 8px
    padding: 16px
    flex: 0
  .card-standard__icon
    padding: 0
  .card-standard__title
    @include mixin.font-styles('Manrope', 18px, 400, normal)
</style>
