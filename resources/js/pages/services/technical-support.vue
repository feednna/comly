<script setup lang="ts">
import AppLayout from '@/components/layouts/AppLayout.vue'
defineOptions({ layout: AppLayout })

import Layout from "@/components/content/pages/layout.vue";
import Advantage from "@/components/cards/advantage.vue";
import Cover from "@/components/cards/cover.vue";
import StepSlider from '@/components/content/services/slider/steps.vue'
import ContentBlockPage from '@/components/content/pages/block.vue'
import CaseSlider from '@/components/content/services/slider/case.vue'
import Price from "@/components/cards/price.vue";
import Accordion from '@/components/elements/accordion.vue'
import Form from "@/components/elements/form.vue";
import { usePage } from "@inertiajs/vue3";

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
    items: string[];
    icon: string;
}

interface CardCover {
    title: string;
    list: string[];
}

interface PriceContent {
    title: string;
    description: string;
    time: string;
    value: string;
}

interface AccordionItem {
    title: string;
    content: string;
}

interface GroupTagSupport {
    dataMain: DataMain;
    cardAdvantageData: CardAdvantage[];
    cardCoverData: CardCover[];
    cardPriceData: PriceContent[];
    accordionData: AccordionItem[];
}

const page = usePage<{ props: { groupTag: GroupTagSupport; cardCaseData: any[] } }>()
const props = page.props.groupTag
const cardCaseData = page.props.cardCaseData

const dataMain = props.dataMain
const cardAdvantageData = props.cardAdvantageData
const cardCoverData = props.cardCoverData
const cardPriceData = props.cardPriceData
const accordionData = props.accordionData
</script>

<template>
    <Layout :breadcrumbs="dataMain.breadcrumbs"
            :description="dataMain.description"
            :title="dataMain.title">
        <div class="tech-page__adv page-fit-block">
            <Advantage v-for="(adv, idx) in cardAdvantageData"
                       :key="idx"
                       :icon="adv.icon"
                       :items="adv.items"
                       :title="adv.title"/>
        </div>

        <div class="tech-page__task page-fit-block">
            <div class="tech-page__task-title-block">
                <h2 class="tech-page__task-title">Задачи, которые мы решаем</h2>
                <div class="tech-page__task-deco"></div>
                <div class="tech-page__task-deco tech-page__task-deco_small"></div>
            </div>
            <div class="tech-page__task-content">
                <Cover v-for="(cover, idx) in cardCoverData"
                       :key="idx"
                       :list="cover.list"
                       :number="idx + 1"
                       :title="cover.title"/>
            </div>
        </div>

        <StepSlider :data="props.cardStepData"/>

        <ContentBlockPage :noGap="true" class="page-fit-block" title="Цены и сроки">
            <template #content>
                <Price :data="cardPriceData"/>
            </template>
        </ContentBlockPage>

        <ContentBlockPage :noGap="true" class="page-fit-block" title="Частые вопросы">
            <template #content>
                <Accordion :data="accordionData"/>
            </template>
        </ContentBlockPage>

        <CaseSlider :data="cardCaseData"/>
        <Form/>
    </Layout>
</template>

<style lang="sass">
@use '~/sass/styles/color'
@use '~/sass/styles/mixin'

.tech-page__adv
    display: flex
    flex-direction: row
    gap: 30px
    justify-content: center

.tech-page__task-title
    @include mixin.resetText
    @include mixin.font-styles('Cygre', 34px, 700, 115%)
    color: color.$black
    padding-bottom: 60px

.tech-page__task
    display: flex
    flex-direction: row
    gap: 30px

.tech-page__task-title-block
    position: sticky
    top: 24px
    height: 144px

.tech-page__task-deco
    width: 30px
    height: 30px
    background: color.$green
    border-radius: 100%
    position: absolute
    top: 48px
    right: 102px


.tech-page__task-deco_small
    width: 20px
    height: 20px
    top: auto
    right: auto
    bottom: 30px
    left: 0

.tech-page__task-content
    display: flex
    flex-direction: column
    gap: 30px

@media (max-width: 979px)
    .tech-page__adv
        flex-direction: column

@include mixin.tablet
    .tech-page__task
        flex-direction: column
    .tech-page__task-title-block
        width: fit-content
        position: relative
    .tech-page__task-title
        max-width: 380px
    .tech-page__task-deco
        right: 40px
</style>


<style lang="sass">
@use '~/sass/styles/color'
@use '~/sass/styles/mixin'

.tech-page__adv
  display: flex
  flex-direction: row
  gap: 30px
  justify-content: center

.tech-page__task-title
  @include mixin.resetText
  @include mixin.font-styles('Cygre', 34px, 700, 115%)
  color: color.$black
  padding-bottom: 60px

.tech-page__task
  display: flex
  flex-direction: row
  gap: 30px

.tech-page__task-title-block
  position: sticky
  top: 24px
  height: 144px

.tech-page__task-deco
  width: 30px
  height: 30px
  background: color.$green
  border-radius: 100%
  position: absolute
  top: 48px
  right: 102px


.tech-page__task-deco_small
  width: 20px
  height: 20px
  top: auto
  right: auto
  bottom: 30px
  left: 0

.tech-page__task-content
  display: flex
  flex-direction: column
  gap: 30px

@media (max-width: 979px)
  .tech-page__adv
    flex-direction: column

@include mixin.tablet
  .tech-page__task
    flex-direction: column
  .tech-page__task-title-block
    width: fit-content
    position: relative
  .tech-page__task-title
    max-width: 380px
  .tech-page__task-deco
    right: 40px
</style>
