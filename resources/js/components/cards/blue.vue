<script setup>
const props = defineProps([
  'title',
  'number'
])
</script>

<template>
  <div class="card-blue">
    <p class="card-blue__title">{{ title }}</p>
    <p class="card-blue__number">0{{ number }}.</p>
  </div>
</template>

<style lang="sass">
@use '~/sass/styles/color'
@use '~/sass/styles/mixin'

.card-blue
  box-sizing: border-box
  height: 332px
  width: 277px
  padding: 35px 25px
  display: flex
  flex-direction: column
  justify-content: space-between
  align-items: flex-start
  border-radius: 40px
  background: color.$blue

.card-blue__title
  color: color.$white
  @include mixin.resetText
  @include mixin.font-styles('Cygre', 18px, 700, 115%)

.card-blue__number
  color: color.$white
  @include mixin.resetText
  @include mixin.font-styles('Cygre', 54px, 700, 98%)
  opacity: 0.15

@include mixin.tablet
  .card-blue
    height: fit-content
    width: 100%
    gap: 20px
</style>
