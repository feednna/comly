<script setup lang="ts">
import { Link } from '@inertiajs/vue3'
import Tag from '@/components/elements/tag.vue'

const props = defineProps([
  'data',
  'idx'
])

import Arrow from '~/assets/icons/arrow-blue.svg'
</script>

<template>
  <Link :class="[idx % 2 !== 0 && 'case-card_reverse' ]" :href="data.url" class="case-card">
    <div class="case-card__content">
      <p class="case-card__name">{{ data.name }}</p>
      <p class="case-card__title">{{ data.title }}</p>
      <div class="case-card__tags">
        <Tag v-for="(t, idx) in data.tags" :key="idx" :link="t.url" :text="t.title"/>
      </div>
      <Arrow class="case-card__arrow"/>
    </div>
    <div class="case-card__img-block">
      <div class="case-card__img-block-inner">
        <img :src="data.img" alt="" class="case-card__img" draggable="false">
      </div>
    </div>
  </Link>
</template>

<style lang="sass">
@use '~/sass/styles/color'
@use '~/sass/styles/mixin'

.case-card
  display: flex
  flex-direction: row
  text-decoration: none
  border-top: 1px solid color.$dark
  height: fit-content
  width: 100%


.case-card:last-child
  border-bottom: 1px solid color.$dark

.case-card__content, .case-card__img-block
  display: flex
  padding: 25px
  flex-direction: column
  align-items: flex-start
  flex: 1 0 0
  box-sizing: border-box
  aspect-ratio: 421 / 400
  //max-width: 470px
  max-width: 100%


.case-card__content
  border-right: 1px solid color.$dark

.case-card__img
  width: 100%
  height: 100%
  object-fit: cover
  @include mixin.transition
  object-position: center

.case-card__img-block, .case-card__img-block-inner
  overflow: hidden

.case-card__img-block-inner
  width: 100%
  height: 100%
  box-sizing: border-box

.case-card__name
  @include mixin.resetText
  @include mixin.font-styles('Manrope', 18px, 400, normal)
  color: color.$secondary-text-grey

.case-card__title
  @include mixin.resetText
  @include mixin.font-styles('Cygre', 24px, 700, 115%)
  color: color.$black
  @include mixin.transition
  margin: 20px 0 24px

.case-card__tags
  display: flex
  flex-direction: row
  flex-wrap: wrap
  gap: 6px

.case-card__arrow
  width: 36px
  height: 36px
  min-height: 36px
  min-width: 36px
  margin-top: auto
  transform: rotate(-45deg)
  @include mixin.transition

.case-card_reverse
  flex-direction: row-reverse

  .case-card__content
    border-right: none
  .case-card__img-block
    border-right: 1px solid color.$dark

.case-card
  @include mixin.hover
    .case-card__arrow
      transform: rotate(0)

    .case-card__title
      color: color.$blue

    .case-card__img
      transform: scale(1.2)


@include mixin.tablet
  .case-card
    height: 450px

  .case-card__content, .case-card__img-block
    aspect-ratio: auto
@include mixin.mobile-mini
  .case-card
    height: fit-content
    flex-direction: column
    padding: 20px
    gap: 20px
    box-sizing: border-box
  .case-card__content, .case-card__img-block
    flex: 0
    padding: 0
    border: none !important
    *
      -webkit-user-select: none
      -moz-user-select: none
      user-select: none !important
  .case-card__title
    @include mixin.font-styles('Cygre', 20px, 700, 115%)
    margin: 6px 0 18px

  .case-card__name
    @include mixin.font-styles('Manrope', 16px, 400, normal)

  .case-card__arrow
    display: none
  .case-card__img-block
    height: 285px
    max-height: 285px
    width: 100%
</style>
