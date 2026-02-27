<script setup lang="ts">
import AppLayout from '@/components/layouts/AppLayout.vue'
defineOptions({ layout: AppLayout })

import { usePage } from '@inertiajs/vue3'
import { computed } from 'vue'
import Layout from "@/components/content/pages/layout.vue";
import ContentBlockPage from '@/components/content/pages/block.vue'
import Advantage from "@/components/cards/advantage.vue";
import WWDSlider from '@/components/content/services/slider/what-we-do.vue'
import AccordionStep from '@/components/elements/accordion-step.vue'
import Accordion from "@/components/elements/accordion.vue";
import Tech from '@/components/cards/tech.vue'
import Standard from '@/components/cards/standard.vue'
import Price from "@/components/cards/price.vue";
import Cooperation from '@/components/cards/cooperation.vue'
import CaseSlider from '@/components/content/services/slider/case.vue'
import Form from "@/components/elements/form.vue";
import Task from "@/components/cards/task.vue";
import Cover from "@/components/cards/cover.vue";

import services from '@/routes/services';

defineProps<{
  service: {
    title: string
    description?: string
    advantages?: any[]
    wwdBlocks?: any[]
    accordionSteps?: any[]
    accordions?: any[]
    techs?: any[]
    standards?: any[]
    prices?: any[]
    cooperations?: any[]
    cases?: any[]
    tasks?: any[]
    advantageCard?: any[]
  }
}>()

const page = usePage<{
  props: {
    service: {
      title: string
      description?: string
      advantage_card?: Array<{
        id: number
        title: string
        image?: string | null
        group_id: number
        order: number
        items?: Array<{ id: number; value: string }>
      }>
      advantages?: any[]
      tasks?: any[]
      wwdBlocks?: any[]
      accordions?: any[]
      accordionSteps?: any[]
      techs?: any[]
      standards?: any[]
      prices?: any[]
      cooperations?: any[]
      cases?: any[]
      advantageCard?: any[]
    }
  }
}>()

const service = page.props.service
const groupedCards = computed(() => {
  const groups: Record<number, typeof service.advantage_card> = {}
  service.advantage_card?.forEach(card => {
    if (!groups[card.group_id]) groups[card.group_id] = []
    groups[card.group_id].push(card)
  })

  Object.keys(groups).forEach(key => {
    groups[Number(key)].sort((a, b) => a.order - b.order)
  })

  return Object.keys(groups)
    .sort((a, b) => Number(a) - Number(b))
    .map(key => groups[Number(key)])
})
</script>

<template>
  <Layout
    :title="[service.title]"
    :description="service.description"
  >
  <!-- преимущества мелкий блок -->
  <ContentBlockPage v-if="service.advantages?.length" title="Преимущества" :noGap="true" :noTitle="true"> 
    <template #content> 
      <div class="b2b-page__adv page-fit-block"> 
        <Advantage v-for="(adv, i) in service.advantages" :key="i" :title="adv.title" :description="adv.description" :icon="adv.icon" :simple="true" /> 
      </div> 
    </template> 
  </ContentBlockPage>

  <!-- преимущества большой блок -->
  <ContentBlockPage v-if="service.support_advantage?.length" title="Преимущества" :noGap="true" :noTitle="true"> 
    <template #content> 
      <div class="tech-page__adv page-fit-block"> 
        <Advantage v-for="(adv, idx) in service.support_advantage"
                       :key="idx"
                       :icon="adv.icon"
                       :items="adv.items"
                       :title="adv.title"/>
        <!-- <Advantage v-for="(adv, i) in service.support_advantage" :key="i" :title="adv.title" :description="adv.description" :icon="adv.icon" :simple="true" />  -->
      </div> 
    </template> 
  </ContentBlockPage>
  <div
    v-if="service.support_cover?.length"
    class="tech-page__task page-fit-block"
  >
  <div class="tech-page__task-title-block">
    <h2 class="tech-page__task-title">
      Задачи, которые мы решаем
    </h2>

    <div class="tech-page__task-deco"></div>
    <div class="tech-page__task-deco tech-page__task-deco_small"></div>
  </div>

  <div class="tech-page__task-content">
    <Cover
      v-for="(cover, idx) in service.support_cover"
      :key="idx"
      :list="cover.list"
      :number="idx + 1"
      :title="cover.title"
    />
  </div>
</div>

  <!-- подход к работам -->
 <div v-if="service.advantage_card?.length" class="bitrix-page__adv-second">
    <!-- <pre>{{ service.advantage_card }}</pre> -->
    <ContentBlockPage v-if="service.advantage_card?.length" title="Подход к работам" :noGap="true" :noTitle="false">
      <template #content>
        <div class="page-block__content_column page-block__content">
          <div v-for="(group, gIndex) in groupedCards" :key="gIndex" class="bitrix-page__adv-inner">
            <div v-for="card in group" :key="card.id" class="card-advantage_white card-advantage">
              <div class="card-advantage__title-block">
                <p class="card-advantage__title" v-html="card.title"></p>
              </div>
              <ul class="car-advantage__list">
                <li v-for="item in card.items || []" :key="item.id" class="card-advantage__list-item">
                  {{ item.value }}
                </li>
              </ul>
              <img v-if="card.image" :src="`/storage/${card.image}`" class="card-advantage__image"/>
            </div>
          </div>
        </div>
      </template>
    </ContentBlockPage>
  </div>

    <ContentBlockPage v-if="service.tasks?.length" title="Задачи, которые мы решаем" :noGap="true">
      <template #content>
        <div class="bitrix-page__task">
          <Task v-for="(task, i) in service.tasks" :key="i" :data="task"/>
        </div>
      </template>
    </ContentBlockPage>

    <ContentBlockPage v-if="service.advantageCard?.length" title="Подход к работам" :noGap="true">
      <template #content>
        <div class="bitrix-page__adv-inner">
          <Advantage
            v-for="(card, i) in service.advantageCard"
            :key="i"
            :title="card.title"
            :icon="card.icon"
            :image="card.image"
            :items="card.items?.map(item => item.title)" 
            :white="true"
          />
        </div>
      </template>
    </ContentBlockPage>


    <ContentBlockPage v-if="service.wwdBlocks?.length" title="Что мы делаем" :noGap="true">
      <template #content>
        <WWDSlider :data="service.wwdBlocks"/>
      </template>
    </ContentBlockPage>

    <ContentBlockPage v-if="service.accordionSteps?.length" title="Процесс сотрудничества" :noGap="true">
      <template #content>
        <AccordionStep :data="service.accordionSteps"/>
      </template>
    </ContentBlockPage>

    <ContentBlockPage v-if="service.accordions?.length" title="Частые вопросы" :noGap="true">
      <template #content>
        <Accordion :data="service.accordions"/>
      </template>
    </ContentBlockPage>

    <ContentBlockPage v-if="service.techs?.length" title="Технологический стек" :noGap="true">
      <template #content>
        <div class="page-block__content">
          <Tech
            v-for="(tech, i) in service.techs"
            :key="i"
            :title="tech.title"
            :tags="tech.tags"
            :description="tech.description"
          />
        </div>
      </template>
    </ContentBlockPage>

    <ContentBlockPage v-if="service.standards?.length" title="Стандарты работы над сайтом" :noGap="true">
      <template #content>
        <Standard
          v-for="(st, i) in service.standards"
          :key="i"
          :icon="st.icon"
          :title="st.title"
          :text="st.text"
        />
      </template>
    </ContentBlockPage>

    <ContentBlockPage v-if="service.prices?.length" title="Цены и сроки" :noGap="true">
      <template #content>
        <Price :data="service.prices" :big="true"/>
      </template>
    </ContentBlockPage>

    <ContentBlockPage v-if="service.cooperations?.length" title="Варианты сотрудничества" :noGap="false">
      <template #content>
        <Cooperation
          v-for="(c, i) in service.cooperations"
          :key="i"
          :title="c.title"
          :img="c.img"
          :content="c.content"
        />
      </template>
    </ContentBlockPage>
    <!-- <pre>{{ service }}</pre> -->

    <ContentBlockPage v-if="service.service_wwd_case?.length" :noGap="true">
      <template #content>
        <CaseSlider :data="service.service_wwd_case"/>
      </template>
    </ContentBlockPage>
    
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