<script setup lang="ts">
import AppLayout from '@/components/layouts/AppLayout.vue'
defineOptions({ layout: AppLayout })

import { Swiper, SwiperSlide } from 'swiper/vue';
import SliderPag from '~/assets/icons/slider-pag.svg'
import 'swiper/css';
import { ref } from "vue";

import Layout from "@/components/content/pages/layout.vue";
import Form from "@/components/elements/form.vue";
import Advantage from '@/components/cards/advantage.vue'
import Recommendation from '@/components/elements/recommendation.vue'
import ContentBlockPage from '@/components/content/pages/block.vue'
import AwardCard from "@/components/cards/award.vue"
import TeamCard from '@/components/cards/team.vue'
import CertificateCard from '@/components/cards/certificate.vue'

const props = defineProps<{ groupTag: any }>()

const swiperTeam = ref(null);
const swiperAwards = ref(null);
</script>

<template>
    <Layout :top="true" :description="props.groupTag.dataMain.text" :title="props.groupTag.dataMain.title">
        <div class="about">
            <div class="about__cards page-fit-block">
                <Advantage
                    v-for="(card, idx) in props.groupTag.advantage"
                    :key="idx"
                    :icon="card.icon"
                    :image="card.image"
                    :items="card.items"
                    :title="card.title"
                />
            </div>

            <div class="about__team">
                <div class="about__team-title page-fit-block">
                    <h2 class="about__team-title-text page-block__title">{{ props.groupTag.teamTitle }}</h2>
                    <div class="about__team-pagination">
                        <SliderPag class="about__team-pagination-left" @click="swiperTeam?.slidePrev()"/>
                        <SliderPag class="about__team-pagination-right" @click="swiperTeam?.slideNext()"/>
                    </div>
                </div>
                <div class="page-fit-block">
                    <Swiper
                        :breakpoints="{ 1199: { spaceBetween: 30 } }"
                        :slidesPerView="'auto'"
                        :space-between="8"
                        :loop="true"
                        class="about__swiper"
                        @swiper="(instance) => swiperTeam = instance"
                    >
                        <SwiperSlide v-for="(item, idx) in props.groupTag.team" :key="idx">
                            <TeamCard :image="item.image" :name="item.name" :position="item.position"/>
                        </SwiperSlide>
                    </Swiper>
                </div>
            </div>

            <div class="about__partners">
                <ContentBlockPage class="page-fit-block" :title="props.groupTag.partnersTitle">
                    <template #content>
                        <div class="about__partners-cards">
                            <CertificateCard
                                v-for="(partner, idx) in props.groupTag.partners"
                                :key="idx"
                                :image="partner.image"
                                :link="partner.link"
                                :title="partner.title"
                            />
                        </div>
                    </template>
                </ContentBlockPage>
            </div>

            <div class="about__awards">
                <div class="about__awards-title page-fit-block">
                    <h2 class="about__awards-title-text page-block__title">{{ props.groupTag.awardsTitle }}</h2>
                    <div class="about__awards-pagination">
                        <SliderPag class="about__awards-pagination-left" @click="swiperAwards?.slidePrev()"/>
                        <SliderPag class="about__awards-pagination-right" @click="swiperAwards?.slideNext()"/>
                    </div>
                </div>
                <div class="page-fit-block">
                    <Swiper
                        :breakpoints="{ 1199: { spaceBetween: 30 } }"
                        :slidesPerView="'auto'"
                        :space-between="8"
                        :loop="true"
                        class="about__swiper"
                        @swiper="(instance) => swiperAwards = instance"
                    >
                        <SwiperSlide v-for="(item, idx) in props.groupTag.awards" :key="idx">
                            <AwardCard :image="item.image" :preview="item.preview"/>
                        </SwiperSlide>
                    </Swiper>
                </div>
            </div>

            <Recommendation :data="props.groupTag.recommends"/>
        </div>

        <Form/>
    </Layout>
</template>


<style lang="sass">
@use '~/sass/styles/color'
@use '~/sass/styles/mixin'

.about__cards
  display: flex
  gap: 30px
  margin-top: -30px

.about__partners
  padding: 80px 0
  background-color: color.$lightest-grey
  display: flex
  flex-direction: column
  gap: 30px
  overflow: hidden

.about__awards, .about__team
  padding: 80px 0
  background-color: color.$white
  display: flex
  flex-direction: column
  gap: 30px
  overflow: hidden

.about__partners-cards
  display: flex
  flex-direction: row
  gap: 50px
  max-width: 1200px
  margin: 0 auto

.about__awards-pagination, .about__team-pagination
  display: flex
  flex-direction: row
  gap: 16px

.about__swiper
  overflow: visible

.about__swiper .swiper-slide
  width: fit-content !important

.about__awards-pagination-left, .about__team-pagination-left
  transform: scaleX(-1)

.about__awards-pagination-left,
.about__awards-pagination-right,
.about__team-pagination-left,
.about__team-pagination-right
  cursor: pointer

  circle
    @include mixin.transition
    stroke: color.$blue

  path
    @include mixin.transition
    fill: color.$blue
    stroke: color.$blue

.about__awards-pagination-left,
.about__awards-pagination-right,
.about__team-pagination-left,
.about__team-pagination-right
  @include mixin.hover
    circle
      fill: color.$blue

    path
      stroke: color.$white
      fill: color.$white

.about__partners-title, .about__awards-title, .about__team-title
  display: flex
  justify-content: space-between

@include mixin.tablet

  .about__cards
    flex-direction: column
    gap: 30px

  .about__awards, .about__team
    padding: 50px 0

  .about__partners
    padding: 30px 0

  .about__partners-cards
    flex-wrap: nowrap
    flex-direction: column
    width: 100%

  .about__awards-pagination, .about__team-pagination
    display: none

@include mixin.tablet
  .about__cards
    margin-top: 0

</style>
