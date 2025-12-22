<script setup lang="ts">
import Button from "@/components/elements/button.vue";
import { Swiper, SwiperSlide } from "swiper/vue";
import CardService from "@/components/cards/service.vue";
import "swiper/css";
import { ref } from "vue";

const props = defineProps<{
    data: {
        title: string;
        cards: {
            title: string;
            url: string;
            img: string;
            disabled: boolean;
        }[];
    };
}>();

const swiperService = ref<any>(null);
const onSwiperService = (instance: any) => {
    swiperService.value = instance;
};
</script>

<template>
    <div class="content-block content-block_service">
        <div class="content-block__title-block page-fit-block">
            <h2 class="content-block__title">{{ data.title }}</h2>
        </div>

        <div class="content-block__content service-block__desktop page-fit-block">
            <Swiper
                :slidesPerView="'auto'"
                :space-between="29"
                class="service-block__swiper"
                @swiper="onSwiperService"
            >
                <SwiperSlide v-for="(item, idx) in data.cards" :key="idx">
                    <CardService
                        :disabled="item.disabled"
                        :img="`/storage/${item.img}`"
                        :title="item.title"
                        :url="item.url"
                    />
                </SwiperSlide>
            </Swiper>
        </div>

        <div class="content-block__content page-fit-block service-block__mobile">
            <CardService
                v-for="(item, idx) in data.cards"
                :key="idx"
                :disabled="item.disabled"
                :img="`/storage/${item.img}`"
                :title="item.title"
                :url="item.url"
            />
        </div>
    </div>
</template>

<style lang="sass">
@use '~/sass/styles/color'
@use '~/sass/styles/mixin'
.service-block__swiper
  width: 100%
  overflow: visible !important

.service-block__swiper .swiper-slide
  width: fit-content !important

.content-block__content.service-block__mobile
  display: none

.content-block_service
  overflow: hidden
  max-width: 100svw

.content-block
  display: flex
  flex-direction: column
  gap: 40px
  box-sizing: border-box

.content-block__title
  color: color.$dark
  @include mixin.resetText
  @include mixin.font-styles('Cygre', 48px, 700, 100%)

.content-block__content
  display: flex
  flex-direction: row
  gap: 29px

.content-block__title-block
  display: flex
  flex-direction: row
  justify-content: space-between
  align-items: center

.content-block__button-mobile
  display: none

@include mixin.tablet
  .content-block__title
    @include mixin.font-styles('Cygre', 34px, 700, 115%)
  .content-block
    gap: 24px
  //padding: 0 10px

  .content-block__content
    flex-direction: column


@include mixin.mobile-mini
  .content-block__button-desktop
    display: none

  .content-block__button-mobile
    display: block
  .content-block__content.service-block__desktop
    display: none

  .content-block__content.service-block__mobile
    display: flex
</style>
