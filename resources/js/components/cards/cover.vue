<script setup lang="ts">
import Admin1 from '~/assets/icons/admin.svg'
import Admin2 from '~/assets/icons/admin2.svg'
import Admin3 from '~/assets/icons/admin3.svg'
import Admin4 from '~/assets/icons/admin4.svg'
import Avatar1 from '~/assets/icons/avatar1.svg'
import Avatar2 from '~/assets/icons/avatar2.svg'
import Avatar3 from '~/assets/icons/avatar3.svg'
import Headphone from '~/assets/icons/headphone.svg'
import Tech1 from '~/assets/icons/tech1.svg'
import Tech2 from '~/assets/icons/tech2.svg'
import Tech3 from '~/assets/icons/tech3.svg'
import Chat from '~/assets/icons/chat.svg'
import {onMounted, ref} from "vue";

const props = defineProps([
  'title',
  'number',
  'list'
])
const cardCover = ref(null)
onMounted(() => {
  let prevY = 0
  const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            // if (entry.boundingClientRect.y < prevY) {
              entry.target.classList.add("in-view")
            // }
          }
          prevY = entry.boundingClientRect.y
        })
      },
      { threshold: 0 }
  )
  setTimeout(() => {
    if (cardCover.value) {
      observer.observe(cardCover.value)
    }
  }, 1000)

})

</script>

<template>
  <div class="card-cover-all">
    <div ref="cardCover" :class="`card-cover_${number}`" class="card-cover">
      <p class="card-cover__title">{{ title }}</p>
      <ul class="card-cover-simple card-cover-simple_mobile">
        <li v-for="(i, idx) in list" :key="i" class="card-cover-simple__item">{{ i }}</li>
      </ul>
      <Admin1 v-if="number === 1" class="card-cover__icon card-cover__icon_1"/>
      <Admin2 v-if="number === 1" class="card-cover__icon card-cover__icon_2"/>
      <Admin3 v-if="number === 1" class="card-cover__icon card-cover__icon_3"/>
      <Tech3 v-if="number === 2" class="card-cover__icon card-cover__icon_1"/>
      <Tech1 v-if="number === 2" class="card-cover__icon card-cover__icon_2"/>
      <Tech2 v-if="number === 2" class="card-cover__icon card-cover__icon_3"/>
      <Admin4 v-if="number === 3" class="card-cover__icon card-cover__icon_1"/>
      <div v-if="number === 3" class="card-cover__icon card-cover__icon_2"></div>
      <div v-if="number === 3" class="card-cover__icon card-cover__icon_3"></div>
      <Headphone v-if="number === 4" class="card-cover__icon card-cover__icon_1"/>
      <Chat v-if="number === 4" class="card-cover__icon card-cover__icon_2"/>
      <Avatar3 v-if="number === 5" class="card-cover__icon card-cover__icon_1"/>
      <Avatar2 v-if="number === 5" class="card-cover__icon card-cover__icon_2"/>
      <Avatar1 v-if="number === 5" class="card-cover__icon card-cover__icon_3"/>
    </div>
    <ul class="card-cover-simple card-cover-simple_desktop">
      <li v-for="(i, idx) in list" :key="i" class="card-cover-simple__item">{{ i }}</li>
    </ul>
  </div>
</template>

<style lang="sass">
@use '~/sass/styles/color'
@use '~/sass/styles/mixin'

.card-cover
  box-sizing: border-box
  position: relative
  border-radius: 40px
  padding: 40px 25px 25px
  width: 380px
  height: 300px
  overflow: hidden

.card-cover-all
  display: flex
  flex-direction: row
  gap: 30px

.card-cover_1, .card-cover_4
  background: color.$blue
  color: color.$white

.card-cover_2, .card-cover_5
  background: color.$green
  color: color.$dark

.card-cover_3
  color: color.$dark
  background: color.$lightest-grey


.card-cover__title
  z-index: 5
  @include mixin.resetText
  @include mixin.font-styles('Cygre', 24px, 700, 115%)

.card-cover__icon
  z-index: 3
  aspect-ratio: 1/1
  object-fit: contain
  position: absolute
  transform: translateY(-320px)

.card-cover_1 .card-cover__icon_1
  width: 80px
  height: 80px
  min-width: 80px
  min-height: 80px
  left: 43px
  bottom: -6px

.card-cover_1.in-view .card-cover__icon_1
  animation: icon-card  cubic-bezier(0, 0, 0.4, 1) forwards 2s

.card-cover_1 .card-cover__icon_2
  width: 88px
  height: 88px
  min-width: 88px
  min-height: 88px
  left: 117px
  bottom: -2px

.card-cover_1.in-view .card-cover__icon_2
  animation: icon-card  cubic-bezier(0, 0, 0.4, 1) forwards 2s 2s

.card-cover_1 .card-cover__icon_3
  width: 64px
  height: 64px
  min-width: 64px
  min-height: 64px
  right: 45px
  bottom: -9px

.card-cover_1.in-view .card-cover__icon_3
  animation: icon-card  cubic-bezier(0, 0, 0.4, 1) forwards 1.5s 1s

.card-cover_2 .card-cover__icon_1
  width: 80px
  height: 80px
  min-width: 80px
  min-height: 80px
  left: 54px
  bottom: -6px

.card-cover_2.in-view .card-cover__icon_1
  animation: icon-card  cubic-bezier(0, 0, 0.4, 1) forwards 1.3s

.card-cover_2 .card-cover__icon_2
  width: 80px
  height: 80px
  min-width: 80px
  min-height: 80px
  right: 86px
  bottom: 16px

.card-cover_2.in-view .card-cover__icon_2
  animation: icon-card  cubic-bezier(0, 0, 0.4, 1) forwards 1.5s 1s

.card-cover_2 .card-cover__icon_3
  width: 55px
  height: 55px
  min-width: 55px
  min-height: 55px
  right: 39px
  bottom: -3px

.card-cover_2.in-view .card-cover__icon_3
  animation: icon-card  cubic-bezier(0, 0, 0.4, 1) forwards 1s

.card-cover_3 .card-cover__icon_1
  width: 88px
  height: 88px
  min-width: 88px
  min-height: 88px
  left: 118px
  bottom: -2px

.card-cover_3.in-view .card-cover__icon_1
  animation: icon-card  cubic-bezier(0, 0, 0.4, 1) forwards 1.3s 1s

.card-cover_3 .card-cover__icon_2
  width: 70px
  height: 70px
  min-width: 70px
  min-height: 70px
  border-radius: 100%
  background: color.$green
  left: 17px
  bottom: -12px

.card-cover_3.in-view .card-cover__icon_2
  animation: icon-card  cubic-bezier(0, 0, 0.4, 1) forwards 0.8s 1s

.card-cover_3 .card-cover__icon_3
  width: 37px
  height: 37px
  min-width: 37px
  min-height: 37px
  border-radius: 100%
  background: color.$blue
  right: 60px
  bottom: -12px

.card-cover_3.in-view .card-cover__icon_3
  animation: icon-card  cubic-bezier(0, 0, 0.4, 1) forwards 1.6s

.card-cover_4 .card-cover__icon_1
  width: 76px
  height: 76px
  min-width: 76px
  min-height: 76px
  right: 120px
  bottom: -5px

.card-cover_4.in-view .card-cover__icon_1
  animation: icon-card  cubic-bezier(0, 0, 0.4, 1) forwards 2s

.card-cover_4 .card-cover__icon_2
  width: 76px
  height: 76px
  min-width: 76px
  min-height: 76px
  right: 24px
  bottom: 23px

.card-cover_4.in-view .card-cover__icon_2
  animation: icon-card  cubic-bezier(0, 0, 0.4, 1) forwards 1.7s 1s

.card-cover_5 .card-cover__icon_3
  width: 66px
  height: 66px
  min-width: 66px
  min-height: 66px
  left: 141px
  bottom: 30px

.card-cover_5.in-view .card-cover__icon_3
  animation: icon-card-people  cubic-bezier(0, 0, 0.4, 1) forwards 1.2s 1s

.card-cover_5 .card-cover__icon_2
  width: 70px
  height: 70px
  min-width: 70px
  min-height: 70px
  left: 86px
  bottom: 28px

.card-cover_5.in-view .card-cover__icon_2
  animation: icon-card-people  cubic-bezier(0, 0, 0.4, 1) forwards 1s 0.5s

.card-cover_5 .card-cover__icon_1
  width: 76px
  height: 76px
  min-width: 76px
  min-height: 76px
  left: 25px
  bottom: 25px

.card-cover_5.in-view .card-cover__icon_1
  animation: icon-card-people  cubic-bezier(0, 0, 0.4, 1) forwards 1.2s

.card-cover-simple.card-cover-simple_mobile
  display: none

.card-cover-simple
  @include mixin.resetText
  list-style: none
  border-radius: 40px
  border: 1px solid color.$dark
  display: flex
  flex-direction: column
  justify-content: center
  align-items: flex-start
  gap: 12px
  padding: 35px 25px
  width: 380px
  box-sizing: border-box

.card-cover-simple__item
  @include mixin.resetText
  color: color.$dark
  @include mixin.font-styles('Manrope', 16px, 500, normal)

@keyframes icon-card
  0%
    transform: translateY(-300px) rotate(80deg)
  100%
    transform: translateY(0) rotate(0)

@keyframes icon-card-people
  0%
    transform: translateX(300px)
  100%
    transform: translateX(0)

@include mixin.tablet
  .card-cover
    padding: 40px 25px 110px
    width: 100%
    height: fit-content
    display: flex
    gap: 20px
    flex-direction: column

  .card-cover_1 .card-cover__icon_1
    left: 14px
    bottom: -10px

  .card-cover_1 .card-cover__icon_2
    left: 89px
    bottom: -6px

  .card-cover_1 .card-cover__icon_3
    right: 14px
    bottom: -13px

  .card-cover_2 .card-cover__icon_1
    width: 100px
    height: 100px
    min-width: 100px
    min-height: 100px
    left: 14px

  .card-cover_2 .card-cover__icon_2
    right: 80px
    bottom: 14px

  .card-cover_2 .card-cover__icon_3
    width: 68px
    height: 68px
    min-width: 68px
    min-height: 68px
    right: 3px
    bottom: -2px

  .card-cover_3 .card-cover__icon_1
    left: 114px
    bottom: 6px

  .card-cover_3 .card-cover__icon_2
    width: 87px
    height: 87px
    min-width: 87px
    min-height: 87px
    left: -21px
    bottom: -16px

  .card-cover_3 .card-cover__icon_3
    width: 46px
    height: 46px
    min-width: 46px
    min-height: 46px
    right: 25px
    bottom: -16px

  .card-cover_4 .card-cover__icon_1
    width: 64px
    height: 64px
    min-width: 64px
    min-height: 64px
    right: 100px
    bottom: -17px

  .card-cover_4 .card-cover__icon_2
    width: 64px
    height: 64px
    min-width: 64px
    min-height: 64px
    right: 20px
    bottom: -4px

  .card-cover_5 .card-cover__icon_3
    bottom: 45px

  .card-cover_5 .card-cover__icon_2
    bottom: 43px

  .card-cover_5 .card-cover__icon_1
    left: 25px
    bottom: 40px

  .card-cover-simple.card-cover-simple_desktop
    display: none

  .card-cover-simple.card-cover-simple_mobile
    display: flex
  .card-cover_1 .card-cover-simple__item, .card-cover_4 .card-cover-simple__item
    color: color.$white
  .card-cover-simple
    border-radius: 0
    border: none
    padding: 0
    width: 100%

  .card-cover_4
    padding: 40px 25px 80px

  .card-cover_5
    padding: 40px 25px 136px

  .card-cover__icon
    opacity: 0
    transform: translateY(-400px)
  @keyframes icon-card
    0%
      opacity: 0
      transform: translateY(-400px) rotate(80deg)
    100%
      opacity: 1
      transform: translateX(0) rotate(0)

  @keyframes icon-card-people
    0%
      opacity: 0
      transform: translateX(300px)
    100%
      opacity: 1
      transform: translateX(0)


</style>
