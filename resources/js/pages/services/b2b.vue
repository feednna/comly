<script setup lang="ts">
import AppLayout from '@/components/layouts/AppLayout.vue'
defineOptions({ layout: AppLayout })

import { usePage } from '@inertiajs/vue3';
import type { GroupTag } from '@/types';

import Layout from "@/components/content/pages/layout.vue";
import Advantage from "@/components/cards/advantage.vue";
import WWDSlider from '@/components/content/services/slider/what-we-do.vue'
import ContentBlockPage from '@/components/content/pages/block.vue'
import AccordionStep from '@/components/elements/accordion-step.vue'
import Accordion from "@/components/elements/accordion.vue";
import Tech from '@/components/cards/tech.vue'
import Standard from '@/components/cards/standard.vue'
import Price from "@/components/cards/price.vue";
import Cooperation from '@/components/cards/cooperation.vue'
import CaseSlider from '@/components/content/services/slider/case.vue'
import Form from "@/components/elements/form.vue";

const page = usePage<{ props: { groupTag: GroupTag; cardCaseData: any[] } }>()
const groupTag = page.props.groupTag
const cardCaseData = page.props.cardCaseData
const wwdData = groupTag.wwdData;

const dataMain = groupTag.dataMain
const cardAdvantageSimpleData = groupTag.cardAdvantageSimpleData
const accordionStepData = groupTag.accordionStepData
const accordionData = groupTag.accordionData
const cardTechData = groupTag.cardTechData
const cardStandardData = groupTag.cardStandardData
const cardPriceBigData = groupTag.cardPriceBigData
const cardCooperationData = groupTag.cardCooperationData

import Sun from "~/assets/icons/sun.svg";
import Robot from "~/assets/icons/robot.svg";
import Gym from "~/assets/icons/gymnastics.svg";
import GitLab from '~/assets/icons/gitlab.svg'
import Passwork from '~/assets/icons/passwork.svg'
import Kaiten from '~/assets/icons/kaiten.svg'

import clock from '~/assets/images/clock.png'
import sun from '~/assets/images/sun.png'

interface Breadcrumbs {
    titleMobile: string
    title: string
    url: string
}

interface DataMain {
    title: string[]
    description: string
    breadcrumbs: Breadcrumbs
}

interface CardAdvantage {
    title: string
    icon: string
    description: string
}

interface AccordionStepItem {
    title: string
    content: string[]
}

interface AccordionStepBlock {
    data: AccordionStepItem[]
}

interface AccordionItem {
    title: string
    content: string
}

interface CardTech {
    title: string
    tags: string[]
    description?: string
}

interface CardStandard {
    text: string
    title?: string
    icon: string
}

interface PriceContent {
    name: string
    time: string
    value: string
}

interface CardPriceBig {
    title: string
    description: string
    content: PriceContent[]
}

interface CooperationContent {
    title: string
    description: string[]
}

interface CardCooperation {
    title: string
    img: string
    content: CooperationContent[]
}

export interface GroupTag {
    dataMain: DataMain
    cardAdvantageSimpleData: CardAdvantage[]
    accordionStepData: AccordionStepBlock[]
    accordionData: AccordionItem[]
    cardTechData: CardTech[]
    cardStandardData: CardStandard[]
    cardPriceBigData: CardPriceBig[]
    cardCooperationData: CardCooperation[]
}

</script>

<template>
    <Layout :breadcrumbs="dataMain.breadcrumbs"
            :description="dataMain.description"
            :title="dataMain.title">
        <div class="b2b-page__adv page-fit-block">
            <Advantage v-for="(adv, idx) in cardAdvantageSimpleData" :key="idx" :description="adv.description"
                       :icon="adv.icon" :simple="true" :title="adv.title"/>
        </div>
        <WWDSlider :data="wwdData" />
        <ContentBlockPage :noGap="true" class="page-fit-block" title="Процесс сотрудничества">
            <template #content>
                <AccordionStep :data="accordionStepData"/>
            </template>
        </ContentBlockPage>
        <ContentBlockPage :noGap="true" class="page-fit-block" title="Частые вопросы">
            <template #content>
                <Accordion :data="accordionData"/>
            </template>
        </ContentBlockPage>
        <ContentBlockPage class="page-fit-block" title="Технологический стек">
            <template #content>
                <Tech v-for="(tc, idx) in cardTechData" :key="idx" :description="tc.description" :tags="tc.tags"
                      :title="tc.title"/>
            </template>
        </ContentBlockPage>
        <ContentBlockPage :noGap="true" :noGapMobile="true" class="page-fit-block bordered"
                          title="Стандарты работы над сайтом">
            <template #content>
                <Standard v-for="(st, idx) in cardStandardData" :key="idx" :icon="st.icon" :text="st.text" :title="st.title"/>
            </template>
        </ContentBlockPage>
        <ContentBlockPage :noGap="true" class="page-fit-block" title="Цены и сроки">
            <template #content>
                <Price :big="true" :data="cardPriceBigData"/>
            </template>
        </ContentBlockPage>
        <ContentBlockPage class="page-fit-block" title="Варианты сотрудничества">
            <template #content>
                <Cooperation v-for="(cc, idx) in cardCooperationData" :key="idx" :content="cc.content" :img="cc.img"
                             :title="cc.title"/>
            </template>
        </ContentBlockPage>
        <CaseSlider :data="cardCaseData"/>
        <Form/>
    </Layout>
</template>

<style lang="sass">
@use '~/sass/styles/color'
@use '~/sass/styles/mixin'

.b2b-page__adv
    display: grid
    grid-template-columns: repeat(3, 1fr)

.bordered
    .page-block__content
        border: 1px solid color.$black
        border-width: 0 1px 1px 0

        .card-standard
            border-width: 1px 0 0 1px

@include mixin.tablet
    .b2b-page__adv
        grid-template-columns: 1fr
        gap: 16px
</style>
