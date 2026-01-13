<script setup lang="ts">
import { Link } from '@inertiajs/vue3'

const props = defineProps([
  'title',
  'img',
  'slug',
  'disabled'
])

import Arrow from '~/assets/icons/arrow-right.svg'
</script>

<template>
  <Link :class="disabled ? 'card-service_disabled' : ''" :href="slug" class="card-service">
    <p class="card-service__title" v-html="title"></p>
    <Arrow class="card-service__icon"/>
    <div class="card-service__img-block">
      <img :src="img" alt="" class="card-service__img">
    </div>
  </Link>
</template>

<style lang="sass">
@use '~/sass/styles/color'
@use '~/sass/styles/mixin'
.card-service
  display: flex
  width: 278px
  height: 281px
  padding: 25px
  flex-direction: column
  align-items: flex-start
  gap: 20px
  box-sizing: border-box
  position: relative
  border-radius: 40px
  background: color.$lightest-grey
  text-decoration: none
  overflow: hidden
  justify-content: space-between
  @include mixin.transition

.card-service__title
  @include mixin.font-styles('Cygre', 20px, 700, 115%)
  @include mixin.resetText
  color: color.$dark

.card-service__img-block
  position: absolute
  bottom: -29px
  right: -53px
  width: 233px
  height: 228px

.card-service__img
  width: 100%
  height: 100%
  object-fit: contain

.card-service__icon
  width: 36px
  height: 36px
  min-width: 36px
  min-height: 36px

.card-service__icon path
  @include mixin.transition

.card-service.card-service_disabled
  cursor: default

  .card-service__title
    color: color.$secondary-text-grey

  .card-service__icon path
    fill: color.$secondary-text-grey

  .card-service__img-block
    opacity: 0.6
    filter: grayscale(1)

.card-service:not(.card-service_disabled)
  @include mixin.hover
    background: color.$blue

    .card-service__title
      color: color.$white

    .card-service__icon path
      fill: color.$white

@include mixin.mobile-mini
  .card-service
    width: 100%
    height: 323px

  .card-service__img-block
    position: absolute
    bottom: -33px
    right: -49px
    width: 267px
    height: 262px

</style>
