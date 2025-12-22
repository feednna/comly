<script setup lang="ts">
import AppLayout from '@/components/layouts/AppLayout.vue'
defineOptions({ layout: AppLayout })

import Layout from "@/components/content/pages/layout.vue";
import CardPartner from '@/components/cards/partner.vue'
import ContentBlockPage from '@/components/content/pages/block.vue'
import CardBlue from '@/components/cards/blue.vue'
import Accordion from "@/components/elements/accordion.vue";
import Cooperation from "@/components/content/partners/cooperation.vue";
import CardSubcontract from '@/components/cards/subcontract.vue'
import AnimImage from '@/components/animation/image.vue'
import Recommendation from '@/components/elements/recommendation.vue'
import { ref } from 'vue';
import { defineProps } from 'vue';
import type { Ref } from 'vue';

// Типизация входных данных
interface Author {
    name: string;
    job: string;
}

interface RecItem {
    text: string;
    author: Author;
    link: string;
}

interface CardSubcontractItem {
    title: string;
    description: string;
    image: string;
}

interface AccordionItem {
    title: string;
    content: string;
}

interface CardBlueItem {
    title: string;
}

interface PartItem {
    data: string;
    svg: boolean;
}

interface PageData {
    dataMain: {
        title: string[];
        description: string;
    };
    cardBlueData: CardBlueItem[];
    accordionData: AccordionItem[];
    cardSubcontractData: CardSubcontractItem[];
    recData: RecItem[];
    partFirstData: PartItem[];
    partSecondData: PartItem[];
}

// Принимаем данные из контроллера
const props = defineProps<{
    groupTag: PageData;
}>();

// Слайдерные refs для кейсов
const swiperCases: Ref<any[]> = ref([]);
const swiperCasesMobile: Ref<any[]> = ref([]);

const setSwiperCase = (instance: any, idx: number) => {
    swiperCases.value[idx] = instance;
};

const setSwiperCaseMobile = (instance: any, idx: number) => {
    swiperCasesMobile.value[idx] = instance;
};
</script>

<template>
    <Layout :description="props.groupTag.dataMain.description" :title="props.groupTag.dataMain.title" :topLarge="true">

        <div class="page-partners__part page-fit-block">
            <CardPartner v-for="(i, idx) in props.groupTag.partFirstData" :key="idx" :icon="i"/>
        </div>

        <ContentBlockPage class="page-fit-block" title="Ситуации, когда мы нужны">
            <template #content>
                <CardBlue v-for="(blue, idx) in props.groupTag.cardBlueData" :key="idx" :number="idx + 1" :title="blue.title"/>
            </template>
        </ContentBlockPage>

        <div class="page-partners__sub">
            <div class="page-partners__sub-inner page-fit-block">
                <div class="page-partners__sub-block">
                    <h2 class="page-partners__sub-title">
                        Берём задачи на субподряд
                        <span class="page-partners__sub-circle page-partners__sub-circle_big"></span>
                        <span class="page-partners__sub-circle page-partners__sub-circle_small"></span>
                    </h2>
                    <AnimImage class="page-partners__sub-img" :mouse="true">
                        <img src="/storage/cube.png" alt="">
                    </AnimImage>
                </div>
                <div class="page-partners__sub-cards">
                    <CardSubcontract v-for="(sub, idx) in props.groupTag.cardSubcontractData" :key="idx" :data="sub"/>
                </div>
            </div>
        </div>

        <div class="page-partners__part-block page-fit-block page-block">
            <div class="page-partners__part-title-block">
                <h2 class="page-partners__part-title page-block__title">Привлекаем узкоспециализированных партнеров для своих проектов</h2>
                <ul class="base-ul-list">
                    <li>Имеем пул проверенных партнеров с узкой экспертизой</li>
                    <li>Выступаем как генеральный подрядчик, формируем пул задач и распределяем их между нашими субподрядчиками</li>
                    <li>Вы получаете законченный продукт «под ключ», объединяя опыт нескольких команд через единый контакт у нас</li>
                </ul>
            </div>
            <div class="page-partners__part page-fit-block">
                <CardPartner v-for="(i, idx) in props.groupTag.partSecondData" :key="idx" :icon="i"/>
            </div>
        </div>

        <ContentBlockPage :noGap="true" class="page-fit-block" title="Частые вопросы">
            <template #content>
                <Accordion :data="props.groupTag.accordionData"/>
            </template>
        </ContentBlockPage>

        <Recommendation :data="props.groupTag.recData"/>

        <Cooperation/>

    </Layout>
</template>


<style lang="sass">
@use '~/sass/styles/color'
@use '~/sass/styles/mixin'

.page-partners__part-block .page-partners__part
  margin-top: 0

.page-partners__part-title-block
  display: flex
  flex-direction: row
  gap: 103px

.page-partners__part-title
  overflow-wrap: break-word
  max-width: 585px

.page-partners__sub
  background: color.$lightest-grey
  padding: 80px 0

.page-partners__sub-inner
  display: flex
  flex-direction: row
  gap: 30px

.page-partners__sub-cards
  display: flex
  flex-direction: row
  gap: 2px

.page-partners__sub-title
  position: relative
  @include mixin.resetText
  @include mixin.font-styles('Cygre', 34px, 700, 115%)

.page-partners__sub-circle
  position: absolute
  border-radius: 100%
  background: color.$green

.page-partners__sub-circle_small
  right: 0
  top: 20px
  width: 20px
  height: 20px
  min-height: 20px
  min-width: 20px

.page-partners__sub-circle_big
  left: 0
  bottom: -54px
  width: 30px
  height: 30px
  min-height: 30px
  min-width: 30px

.page-partners__sub-block
  display: flex
  flex-direction: column
  justify-content: space-between

.page-partners__sub-img
  object-fit: contain
  object-position: center
  width: 278px
  height: 286px
  margin-bottom: -47px
  pointer-events: none
  user-select: none

.page-partners__part
  display: flex
  flex-direction: row
  gap: 30px
  flex-wrap: wrap
  margin-top: -50px

@include mixin.tablet
  .page-partners__part-title
    max-width: 100%
  .page-partners__part-title-block
    flex-direction: column
    gap: 30px
  .page-partners__part
    gap: 8px
    justify-content: center
    margin-top: -20px
  .page-partners__part-block
    gap: 50px

  .page-partners__sub-circle, .page-partners__sub-img
    display: none
  .page-partners__sub-inner
    flex-direction: column

@include mixin.mobile-mini
  .page-partners__sub-cards
    flex-direction: column

  .page-partners__sub-cards
    align-items: center

  .page-partners__sub
    padding: 30px 0
  .page-partners__sub-cards
    margin: 0 -10px
</style>
