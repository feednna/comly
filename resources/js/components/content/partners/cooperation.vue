<script setup lang="ts">
import Mail from '~/assets/icons/mail.svg'
import Phone from '~/assets/icons/phone.svg'
import Tg from '~/assets/icons/tg.svg'

import man from '~/assets/images/man.jpg'

import {onMounted, ref} from "vue";
import AnimText from '@/components/animation/text.vue'

const isVisible = ref(false)
const titleRef = ref(null)

onMounted(() => {
  let prevY = 0
  const observer = new IntersectionObserver(
      ([entry]) => {
        if (entry.isIntersecting && entry.boundingClientRect.y < prevY) {
          isVisible.value = true
          observer.unobserve(entry.target)
        }
        prevY = entry.boundingClientRect.y
      },
      { threshold: 0.3 }
  )
  if (titleRef.value) observer.observe(titleRef.value)
})
const lines = [
    'Свяжитесь со мной',
    'удобным способом',
    'и обсудим варианты',
    'партнерства'
]
</script>

<template>
  <div class="cooperation page-fit-block">
    <div class="cooperation__content">
      <p class="cooperation__description">Давайте сотрудничать</p>
      <h2 class="cooperation__title"
          ref="titleRef"
          :class="{ 'is-visible': isVisible }">
        <span class="cooperation__title-span-out">
          <AnimText :isVisible="isVisible" :lines="lines" />
        </span>
        <span class="cooperation__title-span-out cooperation__title_mob">
          <AnimText :isVisible="isVisible" :lines="['Свяжитесь со мной удобным способом и обсудим варианты партнерства']" />
        </span>
        <span class="cooperation__circle cooperation__circle_small"></span>
        <span class="cooperation__circle cooperation__circle_big"></span>
      </h2>
      <div class="cooperation__links">
        <a href="https://t.me/fredizh" class="cooperation__link">
          <Tg class="cooperation__link-icon"/>
          @fredizh
        </a>
        <a href="tel:89120177001" class="cooperation__link">
          <Phone class="cooperation__link-icon"/>
          8 912 017 70 01
        </a>
        <a href="mailto:s.kungurov@comly.ru" class="cooperation__link">
          <Mail class="cooperation__link-icon"/>
          s.kungurov@comly.ru
        </a>
      </div>
    </div>
    <img :src="man" alt="" class="cooperation__img">
  </div>
</template>

<style lang="sass">
@use '~/sass/styles/color'
@use '~/sass/styles/mixin'

.cooperation
  display: flex
  flex-direction: row
  justify-content: space-between
  align-items: center

.cooperation__circle
  position: absolute
  border-radius: 100%
  background-color: color.$green

.cooperation__circle_small
  right: 0
  top: 35px
  width: 20px
  height: 20px
  min-height: 20px
  min-width: 20px

.cooperation__circle_big
  right: 201px
  bottom: 0
  width: 30px
  height: 30px
  min-height: 30px
  min-width: 30px

.cooperation__links
  display: flex
  flex-direction: row
  align-items: center
  gap: 20px
  align-self: stretch

.cooperation__link
  @include mixin.resetText
  display: flex
  padding: 16px
  justify-content: center
  align-items: center
  gap: 8px
  align-self: stretch
  text-decoration: none
  @include mixin.font-styles('Manrope', 16px, 400, normal)
  border-radius: 200px
  border: 1px solid color.$dark
  color: color.$dark
  @include mixin.transition

.cooperation__link-icon
  width: 20px
  height: 20px
  min-height: 20px
  min-width: 20px

  path
    @include mixin.transition

.cooperation__description
  @include mixin.resetBtn
  @include mixin.font-styles('Manrope', 18px, 400, 100%)
  color: color.$dark

.cooperation__title
  position: relative
  @include mixin.resetBtn
  @include mixin.font-styles('Cygre', 54px, 700, 110%)
  color: color.$dark
  text-transform: uppercase
  width: 684px
  margin: 6px 0 30px

.cooperation__img
  object-fit: cover
  object-position: center
  border-radius: 40px
  width: 351px
  height: 351px

.cooperation__link
  @include mixin.hover
    background-color: color.$blue
    color: color.$white
    border: 1px solid color.$blue

    .cooperation__link-icon path
      fill: color.$white

.cooperation__title-span-out.cooperation__title_mob
  display: none


@include mixin.tablet
  .cooperation__circle
    display: none

  .cooperation__img
    width: 100px
    height: 100px
    border-radius: 20px

  .cooperation
    align-items: flex-start
    gap: 16px
    flex-direction: column-reverse

  .cooperation__links
    gap: 8px
    flex-direction: column

  .cooperation__title, .cooperation__content
    width: 100%

  .cooperation__title-span-out.cooperation__title_mob
    display: block

  .cooperation__title-span-out:not(.cooperation__title_mob)
    display: none
  .cooperation__title
    @include mixin.font-styles('Cygre', 36px, 700, 98%)
</style>
