<script setup>

const { image, name, position } = defineProps(['image', 'name', 'position'])

</script>

<template>
  <div class="team-card">
    <img :src="image" alt="" class="team-card__img">
    <div class="team-card__bottom">
      <p class="team-card__name">{{ name }}</p>
      <p class="team-card__position">{{ position }}</p>
    </div>
  </div>
</template>

<style scoped lang="sass">
@use '~/sass/styles/color'
@use '~/sass/styles/mixin'

.team-card
  user-select: none
  width: 278px
  padding: 25px
  display: flex
  flex-direction: column
  gap: 25px
  background-color: color.$lightest-grey
  box-sizing: border-box

.team-card__img
  width: 100%
  aspect-ratio: 1/1
  border-radius: 20px

.team-card__bottom
  margin-top: auto

.team-card__name
  @include mixin.resetText
  @include mixin.font-styles('Manrope', 18px, 700, normal)
  color: color.$dark

.team-card__position
  @include mixin.resetText
  @include mixin.font-styles('Manrope', 16px, 400, normal)
  color: color.$secondary-text-grey

@include mixin.tablet
  .team-card
    width: 240px
    height: 302px

</style>
