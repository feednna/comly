<script setup lang="ts">
import { Swiper, SwiperSlide } from "swiper/vue";
import "swiper/css";
import { Pagination } from "swiper/modules";
import ArrowPag from "~/assets/icons/arrow-in-circle.svg";
import { ref } from "vue";

interface WWDCase {
    title: string;
    url: string;
    img: string;
}

interface WWDItem {
    title: string;
    list: string[];
    cases: WWDCase[];
}

const props = defineProps<{
    data: WWDItem[];
}>();

const swiper = ref<any>(null);
const swiperCases = ref<any[]>([]);
const swiperCasesMobile = ref<any[]>([]);

const onSwiper = (instance: any) => {
    swiper.value = instance;
};

const setSwiperCase = (instance: any, idx: number) => {
    swiperCases.value[idx] = instance;
};

const setSwiperCaseMobile = (instance: any, idx: number) => {
    swiperCasesMobile.value[idx] = instance;
};

const activeIndex = ref(0);

const onSlideChange = (swiperInstance: any) => {
    activeIndex.value = swiperInstance.realIndex;
};

const formatList = (list: string): string[] => {
  return list .split (/\r?\n/) .map(item => item.trim()) .filter(Boolean);
}
</script>

<template>
    <div :class="[activeIndex % 2 !== 0 && 'wwd-block_dark']" class="wwd-block">
        <div class="page-fit-block">
            <h2 class="wwd-block__title">Что мы можем</h2>
        </div>

        <div class="wwd-block__content-block wwd-block__content-block_desktop page-fit-block">
            <Swiper
                :autoHeight="true"
                :direction="'vertical'"
                :modules="[Pagination]"
                :pagination="{
          el: '.wwd-block__pagination',
          clickable: true
        }"
                :slidesPerView="1"
                :space-between="20"
                class="wwd-block__swiper"
                @swiper="onSwiper"
                @slideChange="onSlideChange"
            >
                <SwiperSlide v-for="(item, idx) in props.data" :key="idx">
                    <div class="wwd-block__case-swiper-block">
                        <ArrowPag class="wwd-block__case-pag-left" @click="swiperCases[idx]?.slidePrev()" />
                        <Swiper
                            :loop="true"
                            :slidesPerView="1"
                            :space-between="10"
                            class="wwd-block__case-swiper"
                            @swiper="(instance) => setSwiperCase(instance, idx)"
                        >
                            <SwiperSlide v-for="(cs, cidx) in item.cases" :key="cidx">
                                <img :src="`/storage/${cs.img}`" alt="" class="wwd-block__case-img" />
                                <a :href="cs.url" class="wwd-block__case-link" target="_blank">{{ cs.title }}</a>
                            </SwiperSlide>
                        </Swiper>
                        <ArrowPag class="wwd-block__case-pag-right" @click="swiperCases[idx]?.slideNext()" />
                    </div>

                    <div class="wwd-block__content">
                        <p class="wwd-block__content-title">{{ item.title }}</p>
                        <ul class="wwd-block__list">
                            <li v-for="(i, liIdx) in formatList(item.list)" :key="liIdx" class="wwd-block__list-item">
                                {{ i }}
                            </li>
                        </ul>
                    </div>
                </SwiperSlide>
            </Swiper>
            <div class="wwd-block__pagination"></div>
        </div>

        <div class="wwd-block__content-block wwd-block__content-block_mobile">
            <div v-for="(item, idx) in props.data" :key="idx" class="wwd-block__content page-fit-block">
                <p class="wwd-block__content-title">{{ item.title }}</p>
                <ul class="wwd-block__list">
                    <li v-for="(i, liIdx) in item.list" :key="liIdx" class="wwd-block__list-item">
                        {{ i }}
                    </li>
                </ul>
                <Swiper
                    :slidesPerView="'auto'"
                    :space-between="16"
                    class="wwd-block__case-swiper"
                    @swiper="(instance) => setSwiperCaseMobile(instance, idx)"
                >
                    <SwiperSlide v-for="(cs, cidx) in item.cases" :key="cidx">
                        <img :src="`/storage/${cs.img}`" alt="" class="wwd-block__case-img" />
                    </SwiperSlide>
                </Swiper>
            </div>
        </div>
    </div>
</template>

<style lang="sass">
@use '~/sass/styles/color'
@use '~/sass/styles/mixin'

.wwd-block
  display: flex
  flex-direction: column
  gap: 50px
  background: color.$lightest-grey
  padding: 80px 120px
  box-sizing: border-box
  @include mixin.transition

.wwd-block_dark
  background: color.$secondary-color-black

  .wwd-block__title, .wwd-block__content-title, .wwd-block__case-link
    color: color.$white

  .wwd-block__list-item
    color: color.$lightest-grey


.wwd-block__title
  @include mixin.resetText
  @include mixin.font-styles('Cygre', 34px, 700, 115%)
  @include mixin.transition
  color: color.$dark

.wwd-block__content-block
  display: flex
  flex-direction: row
  gap: 10px

.wwd-block__pagination
  display: flex
  flex-direction: column
  gap: 14px
  justify-content: center

.wwd-block .swiper-pagination-bullet
  cursor: pointer
  @include mixin.transition
  display: block
  width: 10px
  height: 10px
  min-width: 10px
  min-height: 10px
  outline: 1px solid color.$dark
  outline-offset: -1px
  border-radius: 100%

.wwd-block .swiper-pagination-bullet-active
  background: color.$dark

.wwd-block__case-img
  border-radius: 40px
  width: 300px
  height: 300px
  object-fit: cover
  object-position: center

.wwd-block__case-link
  @include mixin.resetText
  @include mixin.font-styles('Manrope', 16px, 400, normal)
  @include mixin.transition
  text-decoration: none
  color: color.$secondary-text-grey

.wwd-block__case-swiper-block
  display: flex
  flex-direction: row
  gap: 20px
  align-items: center

.wwd-block__swiper
  width: 100%

.wwd-block__swiper .swiper-slide
  display: flex
  flex-direction: row
  justify-content: space-between
  width: 100%
  height: unset
  align-items: center

.wwd-block__case-swiper .swiper-slide
  display: flex
  flex-direction: column
  gap: 20px
  align-items: center
  width: fit-content !important

.wwd-block__case-swiper
  width: 300px

.wwd-block__content-title
  @include mixin.resetText
  @include mixin.transition
  @include mixin.font-styles('Cygre', 24px, 700, 115%)
  color: color.$dark

.wwd-block__list
  list-style: none
  @include mixin.resetText
  display: flex
  flex-direction: column
  gap: 12px

.wwd-block__list-item
  @include mixin.resetText
  @include mixin.transition
  @include mixin.font-styles('Manrope', 16px, 500, normal)
  color: color.$secondary-text-grey

.wwd-block__content
  width: 585px
  display: flex
  flex-direction: column
  gap: 24px

.wwd-block__case-pag-left
  transform: scaleX(-1)

.wwd-block__case-pag-left, .wwd-block__case-pag-right
  width: 50px
  height: 50px
  min-width: 50px
  min-height: 50px
  border-radius: 100%
  box-shadow: 0 4px 4px 0 rgba(235, 235, 235, 0.25)
  cursor: pointer
  @include mixin.transition

.wwd-block__case-pag-left, .wwd-block__case-pag-right
  @include mixin.hover
    box-shadow: none

.wwd-block__content-block_mobile
  display: none

@include mixin.tablet
  .wwd-block__content-block_desktop
    display: none
  .wwd-block__content-block_mobile
    display: flex
    flex-direction: column
    gap: 24px
  .wwd-block__content
    width: 100%
  .wwd-block
    padding: 30px 10px
    gap: 24px

  .wwd-block__case-swiper
    width: 100%

  .wwd-block__case-img
    width: 133px
    height: 133px
    border-radius: 20px

  .wwd-block__swiper .swiper-slide 
    min-height: 200px !important
    box-sizing: border-box

</style>
