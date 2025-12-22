<script setup>

import LogoMobile from '~/assets/icons/logo-mobile.svg'

</script>

<template>
  <div class="second-step">
    <h3 class="second-step__title">
      Мы получили<br>ваш запрос.
    </h3>
    <div class="second-step__info">
      <img class="second-step__gif" src="@/../assets/gifs/project-gif.gif" alt="Description of GIF" />
      <p class="second-step__text">Свяжемся с вами в ближайшее время.</p>
    </div>
    <LogoMobile class="second-step__logo"/>
  </div>
</template>

<style lang="sass" scoped>

@use '~/sass/styles/color'
@use '~/sass/styles/mixin'

.second-step
  padding-right: 40px
  height: 100%
  position: relative
  @include mixin.tablet
    padding-right: 20px
  &__title
    @include mixin.font-styles('Cygre', 54px, 700, 110%)
    text-transform: uppercase
    @include mixin.tablet
      line-height: 98%
      font-size: 36px
  &__info
    display: flex
    gap: 20px
    margin: 30px 130px 0 0
    @include mixin.tablet
      flex-direction: column
  &__gif
    width: 171px
    height: 107px
  &__text
    @include mixin.font-styles('Manrope', 16px, 500, normal)
    color: color.$secondary-text-grey
    margin-top: auto
  &__logo
    position: absolute
    bottom: 0
    right: 20px
    display: none
    flex: none
    @include mixin.tablet
      display: block

</style>
