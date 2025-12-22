<script setup>
const { data } = defineProps(['data'])

const toggleAccordion = (e) => {
  e.target.closest('.accordion__item').classList.toggle('open')
}

</script>

<template>
  <div class="accordion">
    <div class="accordion__item" v-for="(item, index) in data">
      <div class="accordion__item-title" @click="(e) => toggleAccordion(e)">
        <p class="accordion__item-title-step">0{{ index + 1 }}.</p>
        <p class="accordion__item-title-text">
          {{ item.data[0].title }}
          <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 36 36" fill="none">
            <mask id="mask0_2229_7222" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="36"
              height="36">
              <rect width="36" height="36" fill="#D9D9D9" />
            </mask>
            <g mask="url(#mask0_2229_7222)">
              <path
                d="M23.4797 24.0806L25.6395 11.8333C25.678 11.6139 25.7827 11.4399 25.9535 11.3114C26.1242 11.183 26.3338 11.1407 26.5823 11.1845C26.8253 11.2318 27.0064 11.3377 27.1256 11.5023C27.2446 11.6671 27.2822 11.8735 27.2384 12.1216L24.8238 25.8156C24.7891 26.0123 24.7278 26.1761 24.6399 26.3071C24.5522 26.4383 24.437 26.5538 24.2944 26.6537C24.1517 26.7535 24.0038 26.8222 23.8505 26.8598C23.6973 26.8977 23.5224 26.8992 23.3257 26.8645L9.63178 24.4499C9.42122 24.4128 9.24949 24.3085 9.1166 24.137C8.98393 23.9654 8.93693 23.7574 8.9756 23.5128C9.01941 23.2643 9.12576 23.081 9.29464 22.9627C9.46374 22.8443 9.67242 22.8071 9.92067 22.8511L22.1551 25.008L11.4162 9.67133C11.2842 9.48281 11.2372 9.28101 11.2751 9.06594C11.313 8.85087 11.4262 8.67733 11.6148 8.54533C11.8033 8.41332 12.0051 8.36627 12.2202 8.40419C12.4352 8.44212 12.6088 8.55534 12.7408 8.74387L23.4797 24.0806Z"
                fill="#3430E9" />
            </g>
          </svg>
        </p>
      </div>
      <div class="accordion__item-container">
        <div class="accordion__item-content">
          <div class="accordion__item-content-item" v-for="(contentItem, index) in item.data">
            <p class="accordion__item-content-title" v-if="index !== 0">
              {{ contentItem.title }}
            </p>
            <div class="accordion__item-content-text-block">
            <p class="accordion__item-content-text" v-for="i in contentItem.content">
              {{ i }}
            </p>
            </div>
          </div>
        </div>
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
  width: 100%

.accordion__item
  border-top: 1px solid color.$dark
  display: grid
  grid-template-rows: min-content 0fr
  overflow: hidden
  @include mixin.transition
  gap: 16px

.accordion__item-title-text, .accordion__item-title-step
  width: 50%

.accordion__item.open
  grid-template-rows: min-content 1fr
  .accordion__item-content
    padding-bottom: 16px
  .accordion__item-container
    margin-top: 2px
  .accordion__item-title
    svg
      transform: rotate(-90deg)
.accordion__item-title-step
  @include mixin.font-styles('Manrope', 20px, 500, normal)
  color: color.$dark
  @include mixin.transition
.accordion__item-title
  display: flex
  gap: 16px
  justify-content: space-between
  overflow: hidden
  cursor: pointer
  align-items: center
  padding-top: 16px
  color: color.$dark
  @include mixin.font-styles('Manrope', 20px, 500, normal)
  @include mixin.hover
    .accordion__item-title-text, .accordion__item-title-step
      color: color.$blue
  &-text
    @include mixin.transition
    @include mixin.font-styles('Manrope', 20px, 500, normal)
    margin: 0
    display: flex
    justify-content: space-between
    align-items: center
    color: color.$dark
  svg
    @include mixin.transition
    min-height: 36px
    min-width: 36px
    align-self: center

.accordion__item-container
  @include mixin.transition
  overflow: hidden
  padding: 0

.accordion__item-content
  width: calc(50% - 8px)
  margin-left: auto
  display: flex
  flex-direction: column
  gap: 30px
  &-item
    display: flex
    flex-direction: column
    gap: 22px
  &-title
    @include mixin.font-styles('Manrope', 20px, 500, normal)
  &-text
    @include mixin.font-styles('Manrope', 14px, 500, normal)
    color: color.$secondary-text-grey

.accordion__item-content-text-block
  display: flex
  flex-direction: column
  gap: 8px
@include mixin.tablet
  .accordion__item-title-text
    max-width: 100%
    width: 100%
  .accordion__item-title-step
    width: fit-content
  .accordion__item-content
    width: 100%
    padding-left: 30px
    box-sizing: border-box
    gap: 12px
  .accordion__item-content-item
    gap: 16px
  .accordion__item-title
    gap: 6px
  .accordion__item-title-step, .accordion__item-title-text, .accordion__item-content-title
    @include mixin.font-styles('Manrope', 16px, 500, normal)

</style>
