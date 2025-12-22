<script setup lang="ts">
import { Link } from '@inertiajs/vue3'
import Tag from '@/components/elements/tag.vue'
import * as string_decoder from 'node:string_decoder';
interface Props {
    title: string
    url: string
    img: string
    tag: string
}

const props = defineProps<Props>()

</script>

<template>
  <Link :href="url" class="card-case">
    <p class="card-case__title">{{ title }}</p>
    <div class="card-case__img-block">
      <img :src="img" alt="" class="card-case__img" draggable="false">
    </div>
    <Tag :text="tag" class="card-case__tag" type="blue" :link="url"/>
  </Link>
</template>

<style lang="sass">
@use '~/sass/styles/color'
@use '~/sass/styles/mixin'
.card-case
  user-select: none
  text-decoration: none
  display: flex
  padding: 20px
  flex-direction: column
  align-items: flex-start
  gap: 16px
  box-sizing: border-box
  border: 1px solid color.$dark
  border-right-width: 0
  width: 265px
  position: relative
  height: 367px

.card-case__title
  color: color.$secondary-colors-grey
  @include mixin.resetText
  @include mixin.font-styles('Manrope', 16px, 400, normal)

.card-case__img-block
  height: 285px
  width: 100%
  overflow: hidden

.card-case__img
  object-position: center
  object-fit: cover
  height: 100%
  width: 100%
  @include mixin.transition

.card-case__tag
  position: absolute
  left: 30px
  bottom: 30px
  z-index: 5

.card-case
  @include mixin.hover
    .card-case__img
      transform: scale(1.2)

@include mixin.tablet
  .card-case
    gap: 20px
    width: 250px
    height: 346px
    *
      -webkit-user-select: none
      -moz-user-select: none
      user-select: none !important

  .card-case__img-block
    height: 264px

  .card-case__tag
    left: 25px
    bottom: 25px
</style>
