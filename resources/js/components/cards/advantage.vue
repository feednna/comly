<script setup lang="ts">
const props = defineProps([
  'title',
  'items',
  'icon',
  'simple',
  'description',
  'white',
  'image',
  'idx',
  'showButton'
])

</script>

<template>
  <div
      :class="[simple && 'card-advantage_simple', image && 'card-advantage_img', (!description && simple) && 'card-advantage_center', white && 'card-advantage_white']"
      class="card-advantage">
<!--    <component :is="icon" v-if="simple" class="card-advantage__icon"/>-->
    <div class="card-advantage__title-block">
        <img v-if="icon" :src="icon" alt="icon" class="card-advantage__icon" />
      <p class="card-advantage__title">{{ title }}</p>
      <p v-if="simple && description" class="card-advantage__description">{{ description }}</p>
    </div>
    <ul v-if="!simple" class="car-advantage__list">
      <li v-for="i in items" class="card-advantage__list-item">{{ i }}</li>
    </ul>
    <img v-if="image" :src="image" alt="" class="card-advantage__image">
    <button v-if="showButton" class="card-advantage__button" @click="$emit('show-rest')">Подробнее</button>
  </div>
</template>

<style lang="sass">
@use '~/sass/styles/color'
@use '~/sass/styles/mixin'
.card-advantage
  border-radius: 40px
  padding: 35px 25px
  box-sizing: border-box
  display: flex
  flex-direction: column
  gap: 20px
  flex: 1 0 0
  background: color.$lightest-grey

.card-advantage_center
  align-items: center

.card-advantage_simple
  flex-direction: row
  background: transparent
  gap: 12px
  border-right: 1px solid color.$dark
  border-radius: 0
  padding: 0

  .card-advantage__title-block
    flex-direction: column
    align-items: flex-start

.card-advantage_center
  .card-advantage__title
    @include mixin.font-styles('Cygre', 18px, 700, 115%)

.card-advantage_white
  background: color.$white

  .card-advantage__title
    @include mixin.font-styles('Cygre', 24px, 700, 115%)


.card-advantage__description
  @include mixin.resetText
  @include mixin.font-styles('Manrope', 16px, 500, normal)
  color: color.$secondary-text-grey

.card-advantage_simple:last-child
  border: none

.card-advantage__title-block
  display: flex
  flex-direction: row
  gap: 12px
  align-items: center

.card-advantage__title
  @include mixin.resetText
  @include mixin.font-styles('Cygre', 20px, 700, 115%)
  color: color.$dark
  height: 32px

.card-advantage_simple .card-advantage__title
  height: fit-content

.card-advantage__icon
  width: 34px
  height: 34px
  min-height: 34px
  min-width: 34px

.car-advantage__list, .card-advantage__list-item
  list-style: none
  @include mixin.resetText

.car-advantage__list
  display: flex
  flex-direction: column
  gap: 12px


.card-advantage__list-item
  color: color.$secondary-text-grey
  @include mixin.font-styles('Manrope', 16px, 500, normal)
  padding-bottom: 12px
  box-sizing: border-box
  display: flex
  border-bottom: 1px dashed color.$blue
  height: 66px

.card-advantage_simple .card-advantage__list-item,
.card-advantage_white .card-advantage__list-item,
.card-advantage_center .card-advantage__list-item,
.about__cards .card-advantage_img .card-advantage__list-item:first-child
  height: fit-content

.tech-page__adv .card-advantage__list-item
  height: 78px

.about__cards .card-advantage__list-item
  height: 78px
  align-items: center

.card-advantage__list-item:last-child
  border: none
  padding-bottom: 0

.card-advantage__image
  width: 296px
  height: 200px
  object-fit: contain
  object-position: center bottom
  margin: auto auto -35px

.about__cards .card-advantage
  position: relative
  overflow: hidden

.about__cards .card-advantage__image
  height: 176px
  width: 347px
  position: absolute
  bottom: 0
  right: 8px
  margin: 0

.card-advantage__button
  @include mixin.resetBtn
  @include mixin.font-styles('Manrope', 18px, 700, normal)
  color: color.$blue
  border-bottom: 1px dashed color.$blue
  //text-decoration: underline dashed
  //text-underline-offset: 5px
  text-align: left
  width: fit-content

.card-advantage_white .card-advantage__title
  height: fit-content
  @include mixin.font-styles('Cygre', 18px, 700, 115%)

.card-advantage_img .card-advantage__title
  height: fit-content
  @include mixin.font-styles('Cygre', 24px, 700, 115%)

.card-advantage_img .card-advantage__list-item:last-child
  padding-bottom: 12px
.bitrix-page__adv .card-advantage_simple
  padding: 0 20px
  box-sizing: border-box
.bitrix-page__adv .card-advantage_simple:first-child,
.b2b-page__adv .card-advantage_simple:first-child
  padding: 0
.b2b-page__adv .card-advantage_simple
  padding-left: 20px
.bitrix-page__adv-inner .card-advantage_white:last-child
  min-width: 411px
.bitrix-page__adv-inner:first-child .card-advantage_white:last-child .card-advantage__list-item:last-child
  padding-bottom: 12px
.about__cards .card-advantage_img .card-advantage__title
  @include mixin.font-styles('Cygre', 20px, 700, 115%)
.about__cards .card-advantage__list-item:last-child
  height: fit-content
.about__cards .card-advantage_img  .card-advantage__list-item:last-child
  height: 78px

.tech-page__adv .card-advantage
  flex: 1 0 0
@include mixin.tablet
  .card-advantage__image
    display: none
  .card-advantage
    flex: 0
  .card-advantage__list-item
    height: fit-content !important
  .card-advantage_simple
    flex-direction: column
    background: transparent
    border-right: none
    border-bottom: 1px solid color.$dark
    padding: 0 0 16px 0
  .card-advantage_center
    align-items: flex-start
  .card-advantage_white
    padding: 24px 20px
  .card-advantage_img .card-advantage__list-item:last-child
    padding-bottom: 0
  .bitrix-page__adv .card-advantage_simple,
  .bitrix-page__adv .card-advantage_simple:first-child,
  .b2b-page__adv .card-advantage_simple,
  .b2b-page__adv .card-advantage_simple:first-child
    padding: 0 0 16px 0
  .bitrix-page__adv .card-advantage_simple:last-child,
  .b2b-page__adv .card-advantage_simple:last-child
    padding: 0
  .bitrix-page__adv-inner .card-advantage_white:last-child
    min-width: 100%
</style>
