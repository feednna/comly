<script setup lang="ts">
import ButtonLink from "@/components/elements/buttonLink.vue";
import { Swiper, SwiperSlide } from "swiper/vue";
import { Mousewheel } from "swiper/modules";
import CardNews from "@/components/cards/news.vue";
import "swiper/css";
import { ref } from "vue";

const props = defineProps<{
    data: {
        title: string;
        buttonText: string;
        buttonLink: string;
        cards: {
            title: string;
            date: string;
            img: string;
            url: string;
            tags: { title: string; green: boolean }[];
        }[];
    };
}>();

const swiperNews = ref<any>(null);
const onSwiperNews = (instance: any) => {
    swiperNews.value = instance;
};
</script>

<template>
    <div class="content-block content-block_news">
        <div class="content-block__title-block page-fit-block">
            <h2 class="content-block__title">{{ props.data.title }}</h2>
            <div class="content-block__button-desktop">
                <ButtonLink
                    :dot="true"
                    size="main-page-button"
                    :text="props.data.buttonText"
                    :to="props.data.buttonLink"
                    typeButton="border"
                />
            </div>
        </div>

        <div class="content-block__content news-block__desktop page-fit-block">
            <Swiper
                :modules="[Mousewheel]"
                :mousewheel="{ enabled: true, forceToAxis: true }"
                :slidesPerView="'auto'"
                :space-between="29"
                class="news-block__swiper"
                @swiper="onSwiperNews"
            >
                <SwiperSlide v-for="(item, idx) in props.data.cards" :key="idx">
                    <CardNews
                        :date="item.date"
                        :img="`/storage/${item.img}`"
                        :tags="item.tags"
                        :title="item.title"
                        :url="item.url"
                    />
                </SwiperSlide>
            </Swiper>
        </div>

        <div class="content-block__content page-fit-block news-block__mobile">
            <CardNews
                v-for="(item, idx) in props.data.cards"
                :key="idx"
                :date="item.date"
                :img="`/storage/${item.img}`"
                :tags="item.tags"
                :title="item.title"
                :url="item.url"
            />
        </div>

        <div class="content-block__button-mobile page-fit-block">
            <ButtonLink
                :dot="true"
                size="main-page-button"
                :text="props.data.buttonText"
                :to="props.data.buttonLink"
                typeButton="border"
            />
        </div>
    </div>
</template>

<style lang="sass">
@use '~/sass/styles/color'
@use '~/sass/styles/mixin'
.news-block__swiper
  width: 100%
  overflow: visible !important

.news-block__swiper .swiper-slide
  width: fit-content !important

.content-block__content.news-block__mobile
  display: none

.content-block_news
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
  .content-block__content.news-block__desktop
    display: none

  .content-block__content.news-block__mobile
    display: flex
</style>
