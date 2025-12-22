<script setup lang="ts">
import Step from "@/components/cards/step.vue";
import { Swiper, SwiperSlide } from "swiper/vue";
import "swiper/css";
import { ref } from "vue";

interface StepCard {
    title: string;
    list: string[];
    img: string;
}

const props = defineProps<{
    data: StepCard[];
}>();

const swiper = ref<any>(null);
const onSwiper = (instance: any) => {
    swiper.value = instance;
};
</script>

<template>
    <div class="slider-step">
        <div class="slider-step__title-block page-fit-block">
            <h2 class="slider-step__title">Ситуации, когда мы нужны</h2>
        </div>
        <Swiper
            :slidesPerView="'auto'"
            :loop="true"
            class="slider-step__swiper page-fit-block"
            @swiper="onSwiper"
        >
            <SwiperSlide v-for="(st, idx) in data" :key="idx" class="slider-step__slide">
                <Step :img="`/storage/${st.img}`" :list="st.list" :number="idx + 1" :title="st.title" />
            </SwiperSlide>
        </Swiper>
        <div class="step-mobile-block page-fit-block">
            <Step
                v-for="(st, idx) in data"
                :key="idx"
                :img="`/storage/${st.img}`"
                :list="st.list"
                :number="idx + 1"
                :title="st.title"
            />
        </div>
    </div>
</template>

<style lang="sass">
@use '~/sass/styles/color'
@use '~/sass/styles/mixin'

.slider-step__swiper
  max-width: 1200px
  overflow: visible

.slider-step__slide:not(:last-child)
  .v-line-right
    display: none

.slider-step__swiper .swiper-slide
  width: 400px !important

.slider-step
  display: flex
  flex-direction: column
  gap: 50px
  max-width: 100svw
  overflow: hidden

.slider-step__title-block
  display: flex
  flex-direction: row
  justify-content: space-between
  align-items: center
//width: 100%
//max-width: 1200px
//margin: 0 auto

.slider-step__title
  @include mixin.resetText
  @include mixin.font-styles('Cygre', 34px, 700, 115%)
  color: color.$dark

.step-mobile-block
  display: none

@include mixin.tablet
  .slider-step
    gap: 24px

@include mixin.mobile-mini
  .slider-step__swiper
    display: none
  .step-mobile-block
    display: flex
    gap: 0
    flex-direction: column

</style>
