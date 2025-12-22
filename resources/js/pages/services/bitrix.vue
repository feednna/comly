<script setup lang="ts">
import AppLayout from '@/components/layouts/AppLayout.vue'
defineOptions({ layout: AppLayout })

import { usePage } from '@inertiajs/vue3'
import Layout from "@/components/content/pages/layout.vue";
import Advantage from "@/components/cards/advantage.vue";
import Docs from "~/assets/icons/docs.svg";
import License from "~/assets/icons/license.svg";
import Group from "~/assets/icons/group.svg";
import CaseSlider from "@/components/content/services/slider/case.vue";
import Form from "@/components/elements/form.vue";
import Price from "@/components/cards/price.vue";
import ContentBlockPage from "@/components/content/pages/block.vue";
import {onBeforeUnmount, onMounted, ref} from "vue";
import Task from "@/components/cards/task.vue";
import abs1 from '~/assets/images/adv-first.png'
import abs2 from '~/assets/images/adv-second.png'


interface Breadcrumbs {
    titleMobile: string;
    title: string;
    url: string;
}

interface DataMain {
    title: string[];
    description: string;
    breadcrumbs: Breadcrumbs;
}

interface CardAdvantage {
    title: string;
    icon?: string;
    image?: string;
    items?: string[];
}

interface PriceContent {
    title: string;
    time: string;
    value: string;
}

interface TaskCard {
    title: string;
    description: string;
}

interface GroupTagBitrix {
    dataMain: DataMain;
    cardAdvantageSimpleData: CardAdvantage[];
    cardAdvantageData: CardAdvantage[][];
    cardPriceData: PriceContent[];
    cardTaskData: TaskCard[];
}

//import type { GroupTagBitrix } from './types'
const page = usePage<{ props: { groupTag: GroupTagBitrix; cardCaseData: any[] } }>()

const cardCaseData = page.props.cardCaseData
const props = page.props.groupTag

const dataMain = props.dataMain
const cardAdvantageSimpleData = props.cardAdvantageSimpleData
const cardAdvantageData = props.cardAdvantageData
const cardPriceData = props.cardPriceData
const cardTaskData = props.cardTaskData


const isMobile = ref(window.innerWidth <= 1199);
const expandedGroups = ref([]);

const updateFun = () => {
  isMobile.value = window.innerWidth <= 1199;
};

onMounted(() => {
  updateFun();
  window.addEventListener("resize", updateFun);
});

onBeforeUnmount(() => {
  window.removeEventListener("resize", updateFun);
});

const shouldShowCard = (groupIdx, cardIdx) => {
  if (!isMobile.value) return true;
  return cardIdx === 0 || expandedGroups.value.includes(groupIdx);
};

const shouldShowButton = (groupIdx, cardIdx) => {
  return (
      isMobile.value &&
      cardIdx === 0 &&
      !expandedGroups.value.includes(groupIdx)
  );
};

const expandGroup = (groupIdx) => {
  if (!expandedGroups.value.includes(groupIdx)) {
    expandedGroups.value.push(groupIdx);
  }
};

</script>

<template>
  <Layout :breadcrumbs="dataMain.breadcrumbs"
          :description="dataMain.description"
          :title="dataMain.title">
    <div class="bitrix-page__adv page-fit-block">
      <Advantage v-for="(adv, idx) in cardAdvantageSimpleData" :key="idx" :icon="adv.icon" :simple="true"
                 :title="adv.title"/>
    </div>
    <ContentBlockPage class="page-fit-block" title="Задачи, которые мы решаем">
      <template #content>
        <div class="bitrix-page__task">
          <Task v-for="(ts, idx) in cardTaskData" :key="idx" :data="ts"/>

        </div>
      </template>
    </ContentBlockPage>
    <div class="bitrix-page__adv-second">
      <ContentBlockPage :column="true" class="page-fit-block" title="Подход к работам">
        <template #subtitle>
          <p class="bitrix-page__adv-second-subtitle">Наша цель — не просто запустить систему, а встроить её в
            существующую
            структуру компании, адаптировав под реальные процессы и задачи бизнеса.</p>
        </template>
        <template #content>
          <div v-for="(data, groupIdx) in cardAdvantageData" :key="groupIdx" class="bitrix-page__adv-inner">
            <Advantage
                v-for="(adv, cardIdx) in data"
                v-show="shouldShowCard(groupIdx, cardIdx)"
                :key="`${groupIdx}-${cardIdx}`"
                :icon="adv.icon"
                :image="adv.image"
                :items="adv.items"
                :showButton="shouldShowButton(groupIdx, cardIdx)"
                :title="adv.title"
                :white="true"
                @show-rest="expandGroup(groupIdx)"
            />
          </div>
        </template>
      </ContentBlockPage>
    </div>
    <ContentBlockPage :noGap="true" class="page-fit-block" title="Цены и сроки">
      <template #subtitle>
        <p class="bitrix-page__price-subtitle">Цены зависят от задач и лицензии Битрикс24. Работаем как по фиксированным
          пакетам, так и по индивидуальным сметам.</p>
      </template>
      <template #content>
        <Price :data="cardPriceData" :pagination="true" :small="true"/>
      </template>
    </ContentBlockPage>
    <CaseSlider :data="cardCaseData"/>
    <Form/>
  </Layout>
</template>

<style lang="sass">
@use '~/sass/styles/color'
@use '~/sass/styles/mixin'

.bitrix-page__price-subtitle, .bitrix-page__adv-second-subtitle
  @include mixin.resetText
  @include mixin.font-styles('Manrope', 20px, 500, normal)
  color: color.$secondary-text-grey
  margin-top: 20px
  max-width: 739px
.bitrix-page__adv-second-subtitle
  max-width: 688px
.bitrix-page__adv
  display: grid
  grid-template-columns: repeat(3, 1fr)
  margin-bottom: 50px

.bitrix-page__adv-second
  padding: 80px 0
  background: color.$lightest-grey

.bitrix-page__adv-inner
  display: flex
  flex-direction: row
  gap: 30px

.bitrix-page__task
  display: grid
  grid-template-columns: repeat(3, 1fr)
  gap: 30px

@include mixin.tablet
  .bitrix-page__adv-inner
    flex-direction: column
  .bitrix-page__adv
    margin-bottom: 0
    grid-template-columns: 1fr
    gap: 16px
  .bitrix-page__adv-second-subtitle
    @include mixin.font-styles('Manrope', 16px, 500, normal)
  .bitrix-page__adv-second
    padding: 30px 0

  .bitrix-page__task
    grid-template-columns: repeat(2, 1fr)

@include mixin.mobile-mini
  .bitrix-page__price-subtitle
    display: none

  .bitrix-page__task
    display: flex
    flex-direction: column

</style>
