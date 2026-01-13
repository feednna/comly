<script setup lang="ts">
import AppLayout from '@/components/layouts/AppLayout.vue'
defineOptions({ layout: AppLayout })

import { usePage } from '@inertiajs/vue3'
import Layout from "@/components/content/pages/layout.vue";
import CardService from '@/components/cards/service.vue'
import Form from "@/components/elements/form.vue";

// Типизация данных с контроллера
type DataMain = {
    title: string[]
    description: string
}

type CardServiceItem = {
    title: string
    slug: string
    img: string
    active: boolean
}

// Берём данные из Inertia
const page = usePage()
const dataMain = page.props.groupTag.dataMain as DataMain
const cardServiceData = page.props.groupTag.cardServiceData as CardServiceItem[]
</script>

<template>
  <Layout :topLarge="true" :title="dataMain.title" :description="dataMain.description" class="services-page">
    <div class="services-page__cards page-fit-block">
      <CardService v-for="item in cardServiceData" :active="item.active" :img="item.img"
                   :title="item.title" :slug="item.slug"/>
    </div>
    <Form />
  </Layout>
</template>

<style lang="sass">
@use '~/sass/styles/mixin'

.services-page__cards
  display: flex
  flex-direction: row
  flex-wrap: wrap
  gap: 29px

.services-page .page__description
  display: none

@include mixin.tablet
  .services-page .page__description
    display: block
</style>
