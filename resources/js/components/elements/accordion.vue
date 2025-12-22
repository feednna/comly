<script setup lang="ts">
const { data } = defineProps(['data'])

const toggleAccordion = (e) => {
  e.target.closest('.accordion__item').classList.toggle('open')
}

</script>

<template>
  <div class="accordion">
    <div
      class="accordion__item"
      v-for="(item, index) in data"
    >
      <div class="accordion__item-title" @click="(e) => toggleAccordion(e)">
        <p class="accordion__item-title-text">{{ item.title }}</p>
        <svg xmlns="http://www.w3.org/2000/svg" width="44" height="44" viewBox="0 0 44 44" fill="none">
          <mask id="mask0_172_1506" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="44"
            height="44">
            <rect width="44" height="44" fill="#D9D9D9" />
          </mask>
          <g mask="url(#mask0_172_1506)">
            <path
              d="M28.7056 29.4318L31.3454 14.4629C31.3924 14.1947 31.5204 13.9821 31.7292 13.825C31.9378 13.668 32.194 13.6164 32.4977 13.6699C32.7947 13.7277 33.0161 13.8572 33.1617 14.0584C33.3072 14.2597 33.3531 14.512 33.2997 14.8153L30.3485 31.5523C30.3061 31.7927 30.2312 31.993 30.1237 32.153C30.0164 32.3134 29.8757 32.4546 29.7014 32.5767C29.5271 32.6987 29.3462 32.7827 29.1588 32.8287C28.9717 32.8749 28.7579 32.8768 28.5175 32.8344L11.7804 29.8832C11.5231 29.8378 11.3132 29.7104 11.1508 29.5008C10.9886 29.291 10.9312 29.0367 10.9784 28.7378C11.032 28.4342 11.1619 28.21 11.3684 28.0655C11.575 27.9208 11.8301 27.8753 12.1335 27.929L27.0867 30.5653L13.9614 11.8205C13.8001 11.5901 13.7426 11.3434 13.7889 11.0806C13.8353 10.8177 13.9737 10.6056 14.2041 10.4442C14.4345 10.2829 14.6811 10.2254 14.944 10.2718C15.2069 10.3181 15.419 10.4565 15.5803 10.6869L28.7056 29.4318Z"
              fill="#3430E9" />
          </g>
        </svg>
      </div>
      <div
        class="accordion__item-content">
        {{ item.content }}
      </div>
    </div>
  </div>
</template>

<style lang="sass" scoped>
@use '~/sass/styles/mixin'
@use '~/sass/styles/color'

.accordion
  display: flex
  flex-direction: column
  gap: 12px
  width: 100%

.accordion__item
  border-bottom: 1px solid color.$dark
  display: grid
  grid-template-rows: min-content 0fr
  overflow: hidden
  @include mixin.transition
  gap: 16px

.accordion__item.open
  grid-template-rows: min-content 1fr
  .accordion__item-content
    padding-bottom: 16px

  .accordion__item-title
    &-text
      color: color.$blue
    svg
      transform: rotate(-90deg)

.accordion__item-title
  display: flex
  gap: 16px
  justify-content: space-between
  overflow: hidden
  cursor: pointer
  align-items: center
  @include mixin.hover
    .accordion__item-title-text
      color: color.$blue
  &-text
    @include mixin.transition
    @include mixin.font-styles('Cygre', 20px, 700, 115%)
    margin: 0
  svg
    @include mixin.transition
    min-height: 44px
    min-width: 44px
    align-self: flex-start

.accordion__item-content
  @include mixin.transition
  overflow: hidden
  padding: 0
  @include mixin.font-styles('Manrope', 16px, 500, normal)
  color: color.$secondary-text-grey
@include mixin.tablet
  .accordion__item-title svg
    min-height: 36px
    min-width: 36px
    height: 36px
    width: 36px
    align-self: center

@include mixin.mobile-mini
  .accordion__item-title-text
    @include mixin.font-styles('Cygre', 18px, 700, 115%)

  .accordion__item.open
    .accordion__item-title
      &-text
        color: color.$dark
</style>
