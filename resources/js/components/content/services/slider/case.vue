<script setup lang="ts">
import { Swiper, SwiperSlide } from 'swiper/vue'
import 'swiper/css'
import { ref } from 'vue'
import CardCase from '@/components/cards/case.vue'
import SliderPag from '~/assets/icons/slider-pag.svg'

// ✅ Типизация карточки
interface CardCaseItem {
    title: string
    url: string
    img: string
    tag: string
}

// ✅ Принимаем контент как проп
const props = defineProps<{
    data: CardCaseItem[]
}>()

const swiper = ref<any>(null)

const onSwiper = (instance: any) => {
    swiper.value = instance
}
</script>

<template>
    <div class="slider-case">
        <div class="slider-case__title-block page-fit-block">
            <h2 class="slider-case__title">Наши кейсы</h2>
            <div class="slider-case__pagination">
                <SliderPag class="slider-case__pagination-left" @click="swiper?.slidePrev()" />
                <SliderPag class="slider-case__pagination-right" @click="swiper?.slideNext()" />
            </div>
        </div>

        <Swiper
            :loop="true"
            :slidesPerView="'auto'"
            class="slider-case__swiper page-fit-block"
            @swiper="onSwiper"
        >
            <SwiperSlide
                v-for="(cs, idx) in props.data"
                :key="idx"
                class="slider-case__swiper-slide"
            >
                <CardCase :img="cs.img" :tag="cs.tag" :title="cs.title" :url="cs.url" />
            </SwiperSlide>
        </Swiper>
    </div>
</template>

<style lang="sass">
@use '~/sass/styles/color'
@use '~/sass/styles/mixin'

.slider-case__swiper
  max-width: 1200px
  overflow: visible

.slider-case__swiper .swiper-slide
  width: fit-content !important

.slider-case
  display: flex
  flex-direction: column
  gap: 50px
  max-width: 100svw
  overflow: hidden

.slider-case__swiper-slide:last-child .card-case
  border-right-width: 1px


.slider-case__title-block
  display: flex
  flex-direction: row
  justify-content: space-between
  align-items: center
//width: 100%
//max-width: 1200px
//margin: 0 auto

.slider-case__title
  @include mixin.resetText
  @include mixin.font-styles('Cygre', 34px, 700, 115%)
  color: color.$dark

.slider-case__pagination
  display: flex
  flex-direction: row
  align-items: center
  gap: 16px

.slider-case__pagination-left
  transform: scaleX(-1)

.slider-case__pagination-left, .slider-case__pagination-right
  cursor: pointer

  circle
    stroke: color.$blue
    @include mixin.transition

  path
    stroke: color.$blue
    fill: color.$blue
    @include mixin.transition

.slider-case__pagination-left, .slider-case__pagination-right
  @include mixin.hover
    circle
      fill: color.$blue

    path
      stroke: color.$white
      fill: color.$white

@include mixin.tablet
  .slider-case
    gap: 24px
  .slider-case__pagination
    display: none
  .slider-case__swiper
    margin-left: 40px
@include mixin.mobile-mini
  .slider-case__swiper
    margin-left: 10px
</style>
