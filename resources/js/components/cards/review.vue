<script setup lang="ts">

import Video from '@/components/elements/video.vue'

const { video, text, author, link, poster } = defineProps([
  'video',
  'text',
  'author',
  'link',
  'poster'
])

</script>

<template>
  <div class="review-card">
    <div class="review-card__text" v-html="text" v-if="text"></div>
    <Video class="review-card__video" :small="true" :src="video" :poster="poster" v-else-if="video" />
    <div class="review-card__bottom">
      <div class="review-card__author">
        <p class="review-card__author-name">{{ author?.name }}</p>
        <p class="review-card__author-job">{{ author?.job }}</p>
      </div>
      <a class="review-card__link" :href="link" target="_blank" v-if="link">
        <svg width="93" height="44" viewBox="0 0 93 44" fill="none" xmlns="http://www.w3.org/2000/svg">
          <rect x="0.5" y="0.5" width="92" height="43" rx="21.5" stroke="#3430E9" />
          <path
            d="M20 28V16H23.328C24.5889 16 25.412 16.0615 25.7948 16.1817C26.3833 16.3605 26.8786 16.7516 27.2758 17.3551C27.6729 17.9586 27.8715 18.7381 27.8715 19.6908C27.8715 20.4284 27.7567 21.0487 27.527 21.5488C27.2973 22.0517 27.0078 22.4457 26.6537 22.7334C26.302 23.0184 25.9431 23.2084 25.5794 23.3006C25.0842 23.4152 24.3664 23.4738 23.4261 23.4738H22.0744V28L20 28ZM22.0744 18.0312V21.4342H23.2084C24.0267 21.4342 24.5745 21.3728 24.8497 21.247C25.1248 21.1213 25.3402 20.9257 25.4981 20.6575C25.6536 20.3893 25.7326 20.0791 25.7326 19.7243C25.7326 19.2885 25.6225 18.9281 25.4024 18.6431C25.1847 18.3609 24.9047 18.182 24.5698 18.1122C24.321 18.0563 23.8233 18.0312 23.0768 18.0312L22.0744 18.0312ZM29.5678 16H33.36C34.2142 16 34.865 16.0754 35.3148 16.2291C35.9177 16.4359 36.4345 16.8046 36.8627 17.3355C37.2934 17.8635 37.6212 18.5117 37.8461 19.2773C38.0686 20.0456 38.1811 20.99 38.1811 22.1159C38.1811 23.1022 38.0758 23.9543 37.8652 24.6696C37.6093 25.5413 37.2432 26.2481 36.7647 26.7874C36.4058 27.1981 35.9201 27.5166 35.3076 27.7457C34.8506 27.9161 34.2381 28 33.4701 28H29.5678L29.5678 16ZM31.6422 18.0312V25.9771H33.1902C33.7692 25.9771 34.1879 25.9408 34.4463 25.8626C34.7812 25.7648 35.0612 25.6 35.2837 25.3653C35.5062 25.1306 35.6856 24.7422 35.8268 24.2058C35.9656 23.6693 36.0373 22.9345 36.0373 22.007C36.0373 21.0794 35.9656 20.3697 35.8268 19.8724C35.6856 19.3751 35.4894 18.9867 35.2382 18.7101C34.9846 18.4307 34.664 18.2435 34.2764 18.1458C33.9869 18.0675 33.4199 18.0312 32.5729 18.0312L31.6422 18.0312ZM39.954 28V16H47V18.0312H42.0307V20.8699H46.3205V22.9011H42.0307V28L39.954 28Z"
            fill="#3430E9" />
          <mask id="mask0_2229_7431" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="51" y="8" width="28"
            height="28">
            <rect x="51" y="8" width="28" height="28" fill="#D9D9D9" />
          </mask>
          <g mask="url(#mask0_2229_7431)">
            <path
              d="M69.1859 16.5821L59.5132 16.5819C59.34 16.5821 59.1926 16.5254 59.071 16.4118C58.9496 16.2984 58.8889 16.1436 58.8889 15.9474C58.8924 15.7549 58.949 15.6018 59.059 15.4883C59.1692 15.3749 59.3222 15.3182 59.5181 15.3182L70.3333 15.3182C70.4886 15.3182 70.6224 15.343 70.7346 15.3927C70.8469 15.4422 70.951 15.5148 71.0467 15.6106C71.1425 15.7063 71.2151 15.8104 71.2646 15.9227C71.3143 16.0349 71.3391 16.1687 71.3391 16.324L71.3391 27.1392C71.3391 27.3055 71.2824 27.4511 71.169 27.576C71.0555 27.7008 70.9024 27.7649 70.7099 27.7684C70.5137 27.7684 70.3589 27.7117 70.2455 27.5983C70.1319 27.4847 70.0753 27.3299 70.0754 27.1338L70.0752 17.4714L59.7782 27.7684C59.6517 27.8949 59.5035 27.9582 59.3336 27.9582C59.1637 27.9582 59.0155 27.8949 58.8889 27.7684C58.7624 27.6418 58.6991 27.4936 58.6991 27.3237C58.6991 27.1539 58.7624 27.0056 58.8889 26.8791L69.1859 16.5821Z"
              fill="#3430E9" />
          </g>
        </svg>
      </a>
    </div>
  </div>
</template>

<style lang="sass">

@use '~/sass/styles/color'
@use '~/sass/styles/mixin'

.review-card
  user-select: none
  padding: 35px 25px
  width: 380px
  height: 437px
  box-sizing: border-box
  background: color.$white
  display: flex
  flex-direction: column

.review-card__text
  @include mixin.resetText
  @include mixin.font-styles('Manrope', 18px, 400, normal)
  color: color.$secondary-text-grey
  span
    color: color.$blue
    @include mixin.font-styles('Manrope', 18px, 400, normal)

.review-card__bottom
  margin-top: auto
  display: flex
  justify-content: space-between

.review-card__video
  border-radius: 20px
  overflow: hidden

.review-card__link
  display: block
  path, rect
    @include mixin.transition
  svg
    display: block

.review-card__link
  @include mixin.hover
    path
      fill: color.$white
    rect
      fill: color.$blue

.review-card__author-name
  @include mixin.resetText
  @include mixin.font-styles('Manrope', 20px, 700, normal)
  color: color.$black

.review-card__author-job
  @include mixin.resetText
  @include mixin.font-styles('Manrope', 16px, 400, normal)
  color: color.$secondary-text-grey

@include mixin.mobile-mini
  .review-card
    padding: 25px 16px
    min-height: max(417px, 100%)
    height: 100%
    width: 270px

  .review-card__bottom
    flex-direction: column
    gap: 12px

  .review-card__text
    @include mixin.font-styles('Manrope', 16px, 400, normal)

</style>
