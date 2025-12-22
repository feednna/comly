<script setup lang="ts">
import {Swiper, SwiperSlide} from 'swiper/vue';
import ClientCard from '@/components/cards/client.vue'
import 'swiper/css';
import {ref} from "vue";

import SliderPag from '~/assets/icons/slider-pag.svg'
import Lukoil from '~/assets/icons/lukoil.svg'
import Sberbank from '~/assets/icons/sberbank.svg'
import Alpha from '~/assets/icons/alpha.svg'
import Ozon from '~/assets/icons/ozon.svg'
import VTB from '~/assets/icons/vtb.svg'
import Gazprom from '~/assets/icons/gazprom.svg'

const swiper = ref(null);
const props = defineProps<{
    data: { icon: string }[];
}>();


const onSwiper = (instance) => {
  swiper.value = instance;
};
console.log('CLIENTS DATA:', props.data);

</script>

<template>
  <div class="client-block">
    <div class="client-block__title-block page-fit-block">
      <h2 class="client-block__title">Наши клиенты</h2>
      <div class="client-block__pagination">
        <SliderPag class="client-block__pagination-left" @click="swiper ? swiper?.slidePrev() : ''"/>
        <SliderPag class="client-block__pagination-right" @click="swiper ? swiper?.slideNext() : ''"/>
      </div>
    </div>
    <div class="client-block__content page-fit-block">
        <Swiper
          :loop="true"
          :slidesPerView="'auto'"
          :space-between="30"
          class="client-block__swiper"
          @swiper="onSwiper">
        <SwiperSlide v-for="(cl, idx) in props.data" :key="idx">
            <ClientCard :icon="cl.icon" />
        </SwiperSlide>
      </Swiper>
    </div>
  </div>
</template>

<style lang="sass">
@use '~/sass/styles/color'
@use '~/sass/styles/mixin'
.client-block
  display: flex
  flex-direction: column
  gap: 40px
  background: color.$secondary-color-black
  padding: 80px 120px
  box-sizing: border-box

.client-block__title-block
  display: flex
  flex-direction: row
  align-items: center
  justify-content: space-between

.client-block__title
  color: color.$white
  @include mixin.resetText
  @include mixin.font-styles('Cygre', 48px, 700, 100%)

.client-block__pagination
  display: flex
  flex-direction: row
  gap: 16px

.client-block__swiper .swiper-slide
  width: fit-content !important

.client-block__pagination-left
  transform: scaleX(-1)

.client-block__pagination-left, .client-block__pagination-right
  cursor: pointer

  circle
    @include mixin.transition

  path
    @include mixin.transition

.client-block__pagination-left, .client-block__pagination-right
  @include mixin.hover
    circle
      fill: color.$green

    path
      stroke: color.$dark
      fill: color.$dark
@include mixin.tablet
  .client-block
    padding: 80px 40px
@include mixin.mobile-mini
  .client-block
    background: transparent
    padding: 0 10px
    gap: 24px
  .client-block__title
    color: color.$dark
    @include mixin.font-styles('Cygre', 34px, 700, 115%)
  .client-block__pagination
    display: none
</style>
