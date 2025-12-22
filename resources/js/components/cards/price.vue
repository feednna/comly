<script setup lang="ts">
import Button from '@/components/elements/button.vue'
import {computed, onBeforeUnmount, onMounted, ref, watch} from "vue";

import code from '~/assets/images/code.png';

const props = defineProps([
  'data',
  'big',
  'small',
  'pagination',
  'count'
])
const counterEl = ref(3)
const all = ref(props.data.length)
const screenWidth = ref(window.innerWidth)
const isMobile = computed(() => screenWidth.value < 743)
const updateScreenWidth = () => {
  screenWidth.value = window.innerWidth
}

onMounted(() => {
  window.addEventListener('resize', updateScreenWidth)
})

onBeforeUnmount(() => {
  window.removeEventListener('resize', updateScreenWidth)
})

watch([isMobile, () => props.pagination], () => {
  if (!props.pagination || !isMobile.value) {
    counterEl.value = all.value
  } else {
    counterEl.value = 3
  }
})

const visibleData = computed(() => {
  if (props.pagination && isMobile.value) {
    return props.data.slice(0, counterEl.value)
  }
  return props.data
})

function moreButton() {
  if (counterEl.value < all.value) {
    counterEl.value += 3
  }
}
</script>

<template>
  <div class="price-block">
    <div v-for="(pr, idx) in visibleData" :key="idx" :class="[big && 'card-price_big', small && 'card-price_small']"
         class="card-price">
      <div class="card-price__block card-price__block_left">
        <p class="card-price__title">{{ pr.title }}</p>
        <p v-if="pr.description" class="card-price__description">{{ pr.description }}</p>
      </div>
      <div class="card-price__deco"></div>
      <div class="card-price__block card-price__block_right">
        <div v-if="!big" class="card-price__content">
          <p class="card-price__time">{{ pr.time }}</p>
          <p class="card-price__value">{{ pr.value }}</p>
        </div>
        <div v-for="(cont, idx) in pr.content" :key="idx" v-if="big" class="card-price__content">
          <p class="card-price__name">{{ cont.name }}</p>
          <p class="card-price__time">{{ cont.time }}</p>
          <p class="card-price__value">{{ cont.value }}</p>
          <img alt="" class="card-price__img card-price__img_mobile" :src="code">
        </div>
        <img alt="" class="card-price__img card-price__img_desktop" :src="code">
      </div>
    </div>
    <Button v-if="pagination && isMobile && counterEl < all" :dot="true" class="price-block__pagination" text="ещё"
            typeButton="border" @click="moreButton"/>
  </div>
</template>

<style lang="sass">
@use '~/sass/styles/color'
@use '~/sass/styles/mixin'
.price-block
  display: flex
  padding: 16px
  flex-direction: column
  align-items: flex-start
  gap: 6px
  align-self: stretch
  border-radius: 30px
  background: color.$blue
  width: 100%

.card-price
  display: grid
  grid-template-columns: 1fr 2px 1fr
  width: 100%
  height: fit-content
  position: relative

.card-price__block
  display: flex
  padding: 40px 50px
  flex-direction: column
  justify-content: center
  align-items: flex-start
  gap: 16px
  flex: 1 0 0
//.card-price::after
//  content: ''
//  position: absolute
//  top: 0
//  left: 50%
//  transform:
.card-price__deco
  width: 0
  background: color.$white
  border-right: 2px dashed color.$blue
  margin: 12px 0

.card-price__block_left
  box-sizing: border-box
  border-radius: 25px 15px 15px 25px
  background: color.$white

.card-price__title
  @include mixin.resetText
  @include mixin.font-styles('Cygre', 24px, 700, 115%)
  color: color.$dark

.card-price__description
  @include mixin.resetText
  @include mixin.font-styles('Manrope', 16px, 500, normal)
  color: color.$dark

.card-price__block_right
  display: flex
  flex-direction: row
  padding: 40px 25px 40px 50px
  justify-content: flex-end
  align-items: center
  gap: 16px
  flex: 1 0 0
  align-self: stretch
  box-sizing: border-box
  border-radius: 15px 25px 25px 15px
  background: color.$white

.card-price__content
  display: flex
  flex-direction: column
  align-items: flex-end
  align-self: stretch
  justify-content: center
  flex: 1 0 0

.card-price__time
  @include mixin.resetText
  @include mixin.font-styles('Manrope', 16px, 500, normal)
  color: color.$secondary-text-grey
  text-align: right

.card-price__value
  @include mixin.resetText
  @include mixin.font-styles('Cygre', 24px, 700, 115%)
  color: color.$blue
  text-align: right

.card-price__name
  @include mixin.resetText
  @include mixin.font-styles('Manrope', 16px, 500, normal)
  color: color.$dark

.card-price__img
  width: auto
  height: 100%
  object-fit: contain
  object-position: center

.card-price__img_mobile
  display: none

.card-price_big .card-price__block_left
  padding: 30px 50px

.card-price_big .card-price__block_right
  padding: 30px 25px 30px 50px

.card-price_big .card-price__img
  width: 36px
.card-price_big .card-price__content
  justify-content: flex-start
.card-price_small
  .card-price__img
    width: 25px

  .card-price__block_left
    padding: 20px 50px

  .card-price__block_right
    padding: 20px 25px 20px 50px

.price-block__pagination
  display: none !important
  border-color: color.$white !important
  color: color.$white !important

  .button__dot
    background: color.$white !important

@include mixin.tablet
  .card-price__block
    padding: 20px

  .card-price__img
    width: 44px
    object-fit: contain
    object-position: center

  .card-price_big .card-price__block_left
    padding: 30px 50px

  .card-price_big .card-price__block_right
    padding: 30px 25px 30px 50px

  .card-price_big .card-price__img
    width: 36px

  .card-price_big
    display: flex
    flex-direction: column

    .card-price__block
      border-radius: 20px
      padding: 20px 20px 25px 20px
      gap: 8px

    .card-price__block_right
      padding: 20px

    .card-price__content
      align-items: flex-start

    .card-price__title
      @include mixin.font-styles('Cygre', 20px, 700, 115%)

    .card-price__description
      @include mixin.font-styles('Manrope', 14px, 500, normal)

    .card-price__value
      @include mixin.font-styles('Cygre', 20px, 700, 115%)
      text-align: left

    .card-price__time
      text-align: left

    .card-price__deco
      width: calc(100% - 25px)
      height: 0
      border-right: none
      border-top: 2px dashed color.$blue
      margin: 0 auto

    .card-price__img
      width: 34px

    .card-price__block
      gap: 3px

@include mixin.mobile-mini
  .price-block
    align-items: stretch
    width: auto

    .price-block__pagination
      margin-top: 16px
      display: flex !important
  .card-price
    display: flex
    flex-direction: column

  .card-price__block
    border-radius: 20px
    padding: 20px 20px 25px 20px
    gap: 8px
  .card-price__block_right
    padding: 20px
  .card-price__content
    align-items: flex-start

  .card-price__title
    @include mixin.font-styles('Cygre', 20px, 700, 115%)

  .card-price__description
    @include mixin.font-styles('Manrope', 14px, 500, normal)
  .card-price__value
    @include mixin.font-styles('Cygre', 20px, 700, 115%)
    text-align: left
  .card-price__time
    text-align: left
  .card-price__deco
    width: calc(100% - 25px)
    height: 0
    border-right: none
    border-top: 2px dashed color.$blue
    margin: 0 auto
  .card-price__img
    width: 34px !important
  .card-price__block
    gap: 3px

  .card-price_big .card-price__block
    flex-direction: column
    gap: 16px

  .card-price_big .card-price__img_desktop
    display: none

  .card-price__img_mobile
    display: block

  .card-price_big
    .card-price__content
      display: grid
      grid-template-columns: 1fr 33px
      grid-template-areas: 'name img' 'time img' 'value img'

    .card-price__name
      grid-area: name

    .card-price__time
      grid-area: time

    .card-price__value
      grid-area: value

    .card-price__img_mobile
      grid-area: img

  .card-price_small
    .card-price__block_left
      padding: 20px 20px 25px 20px

    .card-price__block_right
      padding: 11px 20px
</style>
