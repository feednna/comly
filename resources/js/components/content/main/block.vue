<script setup>
const props = defineProps([
  'title'
])
</script>

<template>
  <div class="content-block">
    <div class="content-block__title-block">
      <h2 class="content-block__title">{{ title }}</h2>
      <div class="content-block__button-desktop">
        <slot name="button"></slot>
      </div>
    </div>
    <div class="content-block__content">
      <slot name="content"></slot>
    </div>
    <div class="content-block__button-mobile">
      <slot name="button"></slot>
    </div>
  </div>
</template>

<style lang="sass">
@use '~/sass/styles/color'
@use '~/sass/styles/mixin'

.content-block
  display: flex
  flex-direction: column
  gap: 40px
  box-sizing: border-box

.content-block__title
  color: color.$dark
  @include mixin.resetText
  @include mixin.font-styles('Cygre', 48px, 700, 100%)

.content-block__content
  display: flex
  flex-direction: row
  gap: 29px

.content-block__title-block
  display: flex
  flex-direction: row
  justify-content: space-between
  align-items: center

.content-block__button-mobile
  display: none

@include mixin.tablet
  .content-block__title
    @include mixin.font-styles('Cygre', 34px, 700, 115%)
  .content-block
    gap: 24px
    //padding: 0 10px

  .content-block__content
    flex-direction: column


@include mixin.mobile-mini
  .content-block__button-desktop
    display: none

  .content-block__button-mobile
    display: block
</style>
