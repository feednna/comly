<script setup lang="ts">
import AppLayout from '@/components/layouts/AppLayout.vue'
defineOptions({ layout: AppLayout })

import GroupTag from '@/components/elements/groupTag.vue'
import Layout from "@/components/content/pages/layout.vue";
import Card from '@/components/cards/blog.vue'
import Button from "@/components/elements/button.vue";
import { ref } from "vue";

const props = defineProps({
    groupTag: Array,
    dataMain: Object,
    cardData: Array,
})

const count = ref(5)
const hiddenBtn = ref(false)

function more() {
    count.value = count.value + 5
    if (count.value >= props.cardData.length) {
        hiddenBtn.value = true
    }
}
</script>

<template>
  <Layout :title="dataMain.title" :top="true">
    <template #filter>
      <GroupTag :data="groupTag" class="page__filter"/>
    </template>
    <div class="page-fit-block page-blog__cards">
      <Card v-for="(card, idx) in cardData.slice(0, count)" :data="card"/>
    </div>
    <div v-if="!hiddenBtn" class="page-blog__button page-fit-block">
      <Button size="big" text="Загрузить ещё" typeButton="primary" @click="more"/>
    </div>
  </Layout>
</template>

<style lang="sass">
@use '~/sass/styles/mixin'

.page-blog__cards
  display: flex
  flex-direction: column
  gap: 20px
  margin-top: -30px

.page-blog__button
  margin-top: -30px
  width: fit-content

  .button.primary.big
    padding: 16px 30px
    height: fit-content

@include mixin.tablet
  .page-blog__cards
    margin-top: 0
  .page-blog__button
    width: 100%
    margin-top: 0

    .button
      width: 100%
</style>
