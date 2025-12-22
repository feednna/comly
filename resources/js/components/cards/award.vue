<script setup>
import { onMounted } from 'vue'
import * as fancy from "@fancyapps/ui";
import "@fancyapps/ui/dist/fancybox/fancybox.css";
const {Fancybox} = fancy;

const { image, preview } = defineProps(['image', 'preview'])

onMounted(() => {
  Fancybox.bind("[data-fancybox='gallery']", {
    placeFocusBack: false
  });
})

</script>

<template>
  <div class="award-card">
    <div class="award-card__img-container">
      <a data-fancybox="gallery" :href="image">
        <img :src="preview" alt="" class="award-card__img">
        <div class="award-card__img-hover">
          <svg xmlns="http://www.w3.org/2000/svg" width="41" height="40" viewBox="0 0 41 40" fill="none">
            <circle cx="20.5" cy="20" r="20" fill="white" />
              <path
                d="M20.1641 20.8317H15.1641V19.165H20.1641V14.165H21.8307V19.165H26.8307V20.8317H21.8307V25.8317H20.1641V20.8317Z"
                fill="#3430E9" />
          </svg>
        </div>
      </a>
    </div>
  </div>
</template>

<style scoped lang="sass">

@use '~/sass/styles/color'
@use '~/sass/styles/mixin'

.award-card
  user-select: none
  width: 175px
  height: 240px
  background-color: color.$lightest-grey
  box-sizing: border-box
  padding: 15px

.award-card__img
  height: 100%
  width: 100%
  object-fit: cover
.award-card__img-fancy
  height: 100%
  width: 100%
.award-card__img-container
  width: 100%
  height: 100%
  position: relative
  cursor: pointer
  display: block
  @include mixin.hover
    .award-card__img-hover
      opacity: 1

.award-card__img-hover
  width: 100%
  height: 100%
  position: absolute
  top: 0
  left: 0
  display: flex
  align-items: center
  justify-content: center
  background: linear-gradient(0deg, rgba(31, 38, 48, 0.20) 0%, rgba(31, 38, 48, 0.20) 100%)
  opacity: 0
  @include mixin.transition

</style>
