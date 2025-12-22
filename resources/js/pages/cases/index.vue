<script setup lang="ts">
import AppLayout from '@/components/layouts/AppLayout.vue'
defineOptions({ layout: AppLayout })

import { ref, nextTick, onMounted } from 'vue'
import Layout from "@/components/content/pages/layout.vue";
import Card from '@/components/cards/casePage.vue'
import GroupTag from '@/components/elements/groupTag.vue'
import GroupTagBtn from '@/components/elements/groupTagBtn.vue'
import Button from "@/components/elements/button.vue";
import Comly from '~/assets/icons/comly-green.svg'

// ----------------------
// Типизация
// ----------------------
interface TagItem {
    name: string
    link: string
    active?: boolean
}

interface GroupTagItem {
    title: string
    type: string
    tags: TagItem[]
}

interface CardTag {
    title: string
    url: string
}


interface CardItem {
    tags: CardTag[]
    img: string
    url: string
    title: string
}

interface DataMain {
    title: string[]
}

interface CasesPageProps {
    groupTag: GroupTagItem[]
    dataMain: DataMain
    cardData: CardItem[]
}


import { usePage } from '@inertiajs/vue3'
const page = usePage<{ props: CasesPageProps }>()
const props = page.props as CasesPageProps

const groupTagMultiple = ref<GroupTagItem[]>(props.groupTag)
const dataMain = props.dataMain
const cardData = ref<CardItem[]>(props.cardData)

const tagVisible = ref(false)
const currentPage = ref(1)

// Lazy loading / кнопка "Загрузить ещё"
async function more() {
    currentPage.value++
    await nextTick()
    document.querySelectorAll('.cases-page__logo').forEach(el => {
        if (el) observer.observe(el)
    })
}

const observer = new IntersectionObserver(
    (entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('in-view')
            }
        })
    },
    {threshold: 0.001}
)

onMounted(() => {
    document.querySelectorAll('.cases-page__logo').forEach(el => {
        if (el) observer.observe(el)
    })
})

</script>

<template>
    <Layout :title="dataMain.title" :top="true">
        <template #filter>
            <GroupTag v-model:visible="tagVisible" :data="groupTagMultiple" :multiple="true" class="page__filter"/>
        </template>
        <template #titleButton>
            <GroupTagBtn @click="tagVisible = true"/>
        </template>

        <div class="cases-page">
            <div v-for="i in currentPage" class="cases-page__inner" :key="i">
                <div class="cases-page__cards page-fit-block">
                    <Card v-for="(card, idx) in cardData" :key="idx" :data="card"/>
                </div>
                <Comly class="cases-page__logo cases-page__logo_right"/>
                <Comly class="cases-page__logo cases-page__logo_left"/>
            </div>
        </div>

        <div class="page-blog__button page-fit-block">
            <Button size="big" text="Загрузить ещё" typeButton="primary" @click="more"/>
        </div>
    </Layout>
</template>

<style lang="sass">
@use '~/sass/styles/mixin'

.cases-page
    margin-top: -30px

.cases-page__inner
    height: 2180px
    position: relative
    max-width: 100svw
    overflow: hidden

.cases-page__cards
    position: relative
    height: 100%

.cases-page__logo
    position: absolute
    width: 1440px
    height: 213px
    z-index: -1

.cases-page__logo_right
    top: 290px
    right: -600px
    transform: translateX(40%)

    &.in-view
        animation: forwards 1s ease-out logo-right

.cases-page__logo_left
    left: -503px
    bottom: 700px
    transform: translateX(-40%)

    &.in-view
        animation: forwards 1s ease-out logo-left

.page-blog__button
    width: fit-content

@keyframes logo-right
    0%
        transform: translateX(40%)
    100%
        transform: translateY(0)

@keyframes logo-left
    0%
        transform: translateX(-40%)
    100%
        transform: translateY(0)

@include mixin.tablet
    .cases-page
        display: flex
        flex-direction: column
        gap: 16px
        align-items: center
    .page-blog__button
        width: 100%

        .button
            width: 100%

    .cases-page__inner
        height: fit-content

    .cases-page__cards
        display: flex
        flex-direction: column
        height: fit-content
        gap: 16px

    .cases-page__logo
        display: none
</style>
