<script setup>
const {icon} = defineProps(['icon'])

</script>

<template>
  <div class="partner-card">
    <component v-if="icon.svg" :is="icon.data" class="partner-card__icon"/>
    <img alt="" v-else :src="icon.data" class="partner-card__icon"/>
  </div>
</template>

<style lang="sass" scoped>
@use '~/sass/styles/color'
@use '~/sass/styles/mixin'
.partner-card
  width: 175px
  height: 127px
  display: flex
  justify-content: center
  align-items: center
  border-radius: 20px
  background-color: color.$lightest-grey

  &__icon
    max-width: 130px
    max-height: 25px
    width: 100%
    height: 100%
    object-fit: contain
@include mixin.tablet
  .partner-card
    height: 75px
    width: 100%
    max-width: 101px
    &__icon
      max-width: 75px
      max-height: 20px
</style>
