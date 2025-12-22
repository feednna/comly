<script setup>
const props = defineProps([
    'data'
])
</script>

<template>
<div class="card-subcontract">
  <img :src="data.image" alt="" class="card-subcontract__img">
  <p class="card-subcontract__title">{{data.title}}</p>
  <p class="card-subcontract__description">{{data.description}}</p>
</div>
</template>

<style lang="sass">
@use '~/sass/styles/color'
@use '~/sass/styles/mixin'

.card-subcontract
  display: flex
  width: 296px
  min-height: 506px
  padding: 45px 25px
  flex-direction: column
  align-items: flex-start
  gap: 20px
  box-sizing: border-box
  background-color: color.$white

.card-subcontract__img
  object-fit: cover
  object-position: center
  width: 100%
  height: 243px
  border-radius: 20px

.card-subcontract__title
  @include mixin.resetText
  @include mixin.font-styles('Cygre', 20px, 700, 115%)
  color: color.$dark

.card-subcontract__description
  @include mixin.resetText
  @include mixin.font-styles('Manrope', 16px, 500, normal)
  color: color.$secondary-text-grey

@include mixin.tablet
  .card-subcontract
    width: 100%
    min-height: fit-content
  .card-subcontract__img
    max-width: 270px
    margin: 0 auto
    height: auto
    aspect-ratio: 10 / 9
@include mixin.mobile-mini
  .card-subcontract__img
    max-width: 100%
    height: 100%
    aspect-ratio: 10 / 9
</style>
