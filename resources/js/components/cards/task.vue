<script setup lang="ts">
import Arrow from '~/assets/icons/arrow-right.svg'
import {ref} from "vue";

const props = defineProps([
  'data'
])
const circleGreen = ref(null)
const circleBlue = ref(null)

const first = ref(true)

const handleMouseMove = (e) => {
  const card = e.currentTarget
  const rect = card.getBoundingClientRect()
  const x = e.clientX - rect.left
  const y = e.clientY - rect.top
  const circle = e.currentTarget.querySelector('.card-task__circle')
  const offsetX = (x - rect.width / 2)
  const offsetY = (y - rect.height / 2)
  circle.style.transform = `translate(${offsetX * (-0.5)}px, ${offsetY * (-0.5)}px)`
  if (first.value) {
    circle.style.transition = '0.35s all'
    first.value = false
    setTimeout((e) => {
      circle.style.transition = 'none'
    }, 350)
  }
}

const handleMouseLeave = (e) => {
  first.value = true
  e.currentTarget.querySelector('.card-task__circle').style.transition = '0.35s all'
  e.currentTarget.querySelector('.card-task__circle').style.transform = 'translate(-50%, -50%)'
}
</script>

<template>
  <div class="card-task" >
    <p class="card-task__title">{{ data.title }}
      <Arrow class="card-task__arrow card-task__arrow_mob"/>
    </p>
    <p class="card-task__description">{{ data.description }}</p>
    <Arrow class="card-task__arrow card-task__arrow_desk"/>
    <div class="card-task__circle-block card-task__circle-block_green" @mouseleave="handleMouseLeave"
         @mousemove="handleMouseMove">
      <div ref="circleGreen" class="card-task__circle card-task__circle_green"></div>
    </div>
    <div class="card-task__circle-block card-task__circle-block_blue" @mouseleave="handleMouseLeave"
         @mousemove="handleMouseMove">
      <div ref="circleBlue" class="card-task__circle card-task__circle_blue"></div>
    </div>
  </div>
</template>

<style lang="sass">
@use '~/sass/styles/color'
@use '~/sass/styles/mixin'

.card-task
  overflow: hidden
  display: flex
  min-height: 225px
  padding: 25px 30px 15px 30px
  flex-direction: column
  align-items: flex-start
  gap: 12px
  flex: 1 0 0
  border-radius: 40px
  background: color.$lightest-grey
  box-sizing: border-box
  position: relative

.card-task__title
  @include mixin.resetText
  @include mixin.font-styles('Cygre', 20px, 700, 115%)
  color: color.$dark
  z-index: 1

.card-task__description
  @include mixin.resetText
  @include mixin.font-styles('Manrope', 16px, 500, normal)
  color: color.$secondary-text-grey
  z-index: 1

.card-task__arrow
  width: 36px
  height: 36px
  min-width: 36px
  min-height: 36px
  margin-top: auto
  z-index: 1
.card-task__circle-block_green
  position: absolute
  left: 146px
  bottom: -9px
  padding: 30px
  width: 53px
  height: 53px
  transform: translate(30px, 30px)

.card-task__circle-block_blue
  position: absolute
  right: 64px
  bottom: -9px
  padding: 30px
  width: 28px
  height: 28px
  transform: translate(30px, 30px)
.card-task__circle
  position: absolute
  border-radius: 100%
  will-change: transform
  display: none
  z-index: 10

.card-task__circle_green
  left: 50%
  top: 50%
  transform: translate(-50%, -50%)
  background: color.$green
  width: 53px
  height: 53px
  min-width: 53px
  min-height: 53px

.card-task__circle_blue
  left: 50%
  top: 50%
  transform: translate(-50%, -50%)
  background: color.$blue
  width: 28px
  height: 28px
  min-width: 28px
  min-height: 28px

.card-task:nth-child(4n+3) .card-task__circle,
.card-task:nth-child(4n+4) .card-task__circle
  display: block

.card-task__arrow_mob
  display: none

@include mixin.tablet
  .card-task__circle
    display: none !important

  .card-task__arrow
    margin: 0

  .card-task
    flex: 0
    padding: 25px
    min-height: fit-content

  .card-task__title
    display: flex
    flex-direction: row
    align-items: flex-start
    gap: 12px
    align-self: stretch
    justify-content: space-between
    @include mixin.font-styles('Cygre', 18px, 700, 115%)
  .card-task__arrow_desk
    display: none
  .card-task__arrow_mob
    display: block
</style>
