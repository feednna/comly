<script setup>
import {onMounted, ref} from "vue";

const props = defineProps([
  'title',
  'list',
  'img',
  'number'
])

const cardStep = ref(null)
onMounted(() => {
  let prevY = 0
  const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting && entry.boundingClientRect.y < prevY) {
            entry.target.classList.add("in-view")
          }
          prevY = entry.boundingClientRect.y
        })
      },
      { threshold: 0.5 }
  )
  if (cardStep.value) observer.observe(cardStep.value)
})
</script>

<template>
  <div ref="cardStep" class="card-step">
    <div class="v-line-left"></div>
    <div class="v-line-right"></div>
    <p class="card-step__title">{{ title }}</p>
    <div class="card-step__content">
      <ul class="card-step__list">
        <li v-for="(i, idx) in list" :key="idx" class="card-step__list-item">{{ i }}</li>
      </ul>
      <div class="card-step__footer">
        <img :src="img" alt="" class="card-step__img">
        <p class="card-step__number">0{{ number }}.</p>
      </div>
    </div>
  </div>
</template>

<style lang="sass">
@use '~/sass/styles/color'
@use '~/sass/styles/mixin'

.card-step
  min-height: 520px
  height: 520px
  width: 401px
  box-sizing: border-box
  display: flex
  flex-direction: column
  gap: 24px
  padding: 25px
  flex: 1 0 0
  position: relative
  overflow: hidden

.card-step.in-view::before, .card-step.in-view::after
  content: ""
  position: absolute
  height: 1px
  background-color: color.$dark
  width: 0
  left: 0
  z-index: 1
  animation: draw-horizontal 0.6s forwards

.card-step.in-view::before
  top: 0

.card-step.in-view::after
  bottom: 0
  animation-delay: 0.3s

.card-step.in-view .v-line-left, .card-step.in-view .v-line-right
  content: ""
  position: absolute
  width: 1px
  height: 0
  background-color: color.$dark
  top: 0
  z-index: 1
  animation: draw-vertical 0.6s forwards

.card-step.in-view .v-line-right
  animation-delay: 0.3s

.card-step.in-view .v-line-left
  left: 0

.card-step.in-view .v-line-right
  right: 0


.card-step__title
  @include mixin.resetText
  @include mixin.font-styles('Cygre', 20px, 700, 115%)
  color: color.$dark

.card-step__content
  display: flex
  flex-direction: column
  justify-content: space-between
  height: 100%

.card-step__list
  @include mixin.resetText
  list-style: none
  display: flex
  flex-direction: column
  gap: 12px

.card-step__list-item
  @include mixin.resetText
  color: color.$secondary-text-grey
  @include mixin.font-styles('Manrope', 14px, 500, normal)

.card-step__footer
  display: flex
  flex-direction: row
  align-items: flex-end
  gap: 24px
  justify-content: space-between
  height: 100% !important

.card-step__number
  @include mixin.resetText
  @include mixin.font-styles('Cygre', 34px, 700, 115%)
  color: color.$green
  text-align: right

.card-step__img
  object-fit: cover
  object-position: center
  width: 160px
  height: 163px
  opacity: 0
  transform: translateY(200px)

.card-step.in-view .card-step__img
  animation: step-image ease-out .7s forwards

@keyframes step-image
  0%
    opacity: 0
    transform: translateY(200px)
  100%
    opacity: 1
    transform: translateY(0)

@keyframes draw-horizontal
  to
    width: 100%

@keyframes draw-vertical
  to
    height: 100%

@include mixin.mobile-mini
  .card-step
    min-height: fit-content
    height: fit-content
    flex: 0
    width: 100%
  .card-step.in-view::before
    background-color: transparent
  .card-step.in-view:first-child::before
    background-color: color.$dark

  .card-step__content
    justify-content: flex-start

  .card-step__footer
    margin-top: 30px
</style>
