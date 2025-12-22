<script setup lang="ts">
import { Link } from '@inertiajs/vue3'
import Tag from '@/components/elements/tag.vue'

const props = defineProps([
  'title',
  'date',
  'img',
  'url',
  'tags'
])
</script>

<template>
  <Link :href="url" class="card-news">
    <img :src="img" alt="" class="card-news__img">
    <div class="card-news__title-block">
      <p class="card-news__date">{{ date }}</p>
      <p class="card-news__title">{{ title }}</p>
    </div>
    <div class="card-news__tags">
      <Tag v-for="t in tags" :class="t.green ? 'tag_green' : ''" :link="url" :mini="true" :text="t.title"/>
    </div>
  </Link>
</template>

<style lang="sass">
@use '~/sass/styles/color'
@use '~/sass/styles/mixin'

.card-news
  position: relative
  display: flex
  width: 278px
  height: 281px
  padding: 25px
  flex-direction: column
  justify-content: space-between
  align-items: flex-start
  box-sizing: border-box
  cursor: pointer
  text-decoration: none
  border-radius: 40px
  background: color.$lightest-grey
  overflow: hidden
  @include mixin.transition

.card-news .tag_green
  background: color.$green
  outline: 1px solid transparent

.card-news__title
  @include mixin.transition
  @include mixin.resetText
  @include mixin.font-styles('Cygre', 18px, 700, 115%)
  color: color.$black

.card-news__date
  @include mixin.transition
  @include mixin.resetText
  @include mixin.font-styles('Manrope', 14px, 400, normal)
  color: color.$secondary-text-grey

.card-news__title-block
  display: flex
  flex-direction: column
  gap: 10px

.card-news__tags
  display: flex
  flex-direction: row
  align-items: flex-start
  align-content: flex-start
  gap: 6px
  align-self: stretch
  flex-wrap: wrap

.card-news__img
  position: absolute
  top: 0
  left: 0
  width: 100%
  height: 100%
  object-fit: cover
  object-position: center
  z-index: -1
  opacity: 0
  @include mixin.transition

.card-news
  @include mixin.hover
    background: rgba(31, 38, 48, 0.60)

    .card-news__img
      opacity: 1

    .card-news__title
      color: color.$white

    .card-news__date
      color: color.$white

    .tag
      outline: 1px solid color.$white !important
      background: transparent !important
      color: color.$white

    .tag_green
      background: color.$green !important
      color: color.$dark !important
      outline: 1px solid transparent !important

@include mixin.mobile-mini
  .card-news
    width: 100%
    height: 230px
  .content-block__button-mobile .button
    width: 100%

</style>
