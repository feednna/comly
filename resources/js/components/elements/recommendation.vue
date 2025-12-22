<script setup lang="ts">
import ReviewCard from "@/components/cards/review.vue";
import {Swiper, SwiperSlide} from 'swiper/vue';
import SliderPag from '~/assets/icons/slider-pag.svg'
import 'swiper/css';
import {ref} from "vue";

const {data, title} = defineProps(['data', 'title'])
const swiper = ref(null);

const onSwiper = (instance) => {
  swiper.value = instance;
};

</script>

<template>
  <div class="recommendation">
    <div class="page-fit-block">
      <div class="recommendation__title">
        <h2 class="recommendation__title-text">{{ title ?? 'Нас рекомендуют' }}</h2>
        <div class="recommendation__pagination">
          <SliderPag class="recommendation__pagination-left" @click="swiper ? swiper?.slidePrev() : ''"/>
          <SliderPag class="recommendation__pagination-right" @click="swiper ? swiper?.slideNext() : ''"/>
        </div>
      </div>
      <Swiper :breakpoints="{
              1199: {
                spaceBetween: 30
              }
            }"
              :loop="true"
              :slidesPerView="'auto'"
              :space-between="8"
              class="recommendation__swiper"
              @swiper="onSwiper">
        <SwiperSlide v-for="(item, idx) in data" :key="idx">
          <ReviewCard :author="item.author" :link="item.link" :poster="item?.poster" :text="item.text" :video="item.video"/>
        </SwiperSlide>
      </Swiper>
    </div>
  </div>
</template>

<style lang="sass">
@use '~/sass/styles/mixin'
@use '~/sass/styles/color'

.recommendation
  padding: 80px 0
  background-color: color.$lightest-grey
  display: flex
  flex-direction: column
  gap: 30px
  overflow: hidden

.recommendation__pagination
  display: flex
  flex-direction: row
  gap: 16px

.recommendation__swiper
  overflow: visible
  margin-top: 30px

.recommendation__swiper .swiper-slide
  width: fit-content !important

.recommendation__pagination-left
  transform: scaleX(-1)

.recommendation__pagination-left, .recommendation__pagination-right
  cursor: pointer

  circle
    @include mixin.transition
    stroke: color.$blue

  path
    @include mixin.transition
    fill: color.$blue
    stroke: color.$blue

.recommendation__pagination-left, .recommendation__pagination-right
  @include mixin.hover
    circle
      fill: color.$blue

    path
      stroke: color.$white
      fill: color.$white

.recommendation__title
  display: flex
  justify-content: space-between

.recommendation__title-text
  @include mixin.font-styles('Cygre', 34px, 700, 115%)

@include mixin.tablet
  .recommendation
    padding: 40px 0

  .recommendation__pagination
    display: none
  .recommendation__swiper .swiper-slide, .recommendation__swiper
    height: auto !important

</style>
