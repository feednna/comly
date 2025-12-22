<script setup lang="ts">
import ButtonLink from "@/components/elements/buttonLink.vue";

import Arrow from '~/assets/icons/arrow-right.svg'

const { image, title, link } = defineProps(['image', 'title', 'link'])


</script>

<template>
  <div class="certificate">
    <img :src="image" alt="" class="certificate__img">
    <div class="certificate__content">
      <p class="certificate__title">{{ title }}</p>
      <div class="certificate__link">
        <ButtonLink :to="link"  typeButton="border" borderColor="blue" size="certificate__btn" text="Открыть сертификат">
          <Arrow />
        </ButtonLink>
      </div>
    </div>
  </div>
</template>

<style lang="sass">

@use '~/sass/styles/mixin'
@use '~/sass/styles/color'

.certificate
  width: 100%
  padding: 25px
  display: flex
  gap: 25px
  flex: 1 0 0
  background-color: color.$white
  box-sizing: border-box

.certificate__img
  width: 300px
  height: 200px
  object-fit: cover

.certificate__btn
  border: 1px solid color.$blue
  color: color.$blue
  @include mixin.font-styles('Manrope', 14px, 500, normal)
  text-transform: none
  padding: 8px 14px
  width: 100%
  gap: 4px
  height: fit-content
  @include mixin.hover
    color: color.$white
    background-color: color.$blue !important
    svg path
      fill: color.$white
  .button__icon, .button__icon svg
    width: 28px
    height: 28px
    min-width: 28px
    min-height: 28px

.certificate__link
  width: 207px
  @include mixin.resetText

.certificate__content
  display: flex
  flex-direction: column
  justify-content: space-between

.certificate__title
  @include mixin.font-styles('Manrope', 18px, 700, normal)

@include mixin.tablet
  .certificate
    flex: 0
    width: 100%
    box-sizing: border-box
    padding: 0
    flex-direction: column
    align-items: center
    background: transparent
    gap: 23px

  .certificate__img
    width: 300px
    height: 237px
    object-fit: cover

  .certificate__content
    gap: 12px
    align-items: center
    width: 300px

  .certificate__btn, .certificate__link
    width: 100%

</style>
