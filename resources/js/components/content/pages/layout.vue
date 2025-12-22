<script setup lang="ts">
import Breadcrumbs from "@/components/elements/breadcrumbs.vue";
import AnimText from '@/components/animation/text.vue'
import {onMounted, ref} from "vue";

const props = defineProps([
  'title',
  'description',
  'breadcrumbs',
  'largeTitle',
  'top',
  'topLarge'
])

const visible = ref(false)
const blockRef = ref(null)

onMounted(() => {

  const observer = new IntersectionObserver(
      ([entry]) => {
        if (entry.isIntersecting) {
          visible.value = true
        }
      },
      {threshold: 0}
  )
  if (blockRef.value) {
    observer.observe(blockRef.value)
  }

})
</script>

<template>
  <div :class="[top && 'page_top', topLarge && 'page_top-l']" class="page">
    <div v-if="title" class="page__title-block page-fit-block">
      <Breadcrumbs v-if="breadcrumbs" :data="breadcrumbs"/>
      <div class="page__title-overflow"  ref="blockRef">
        <h1 :class="{'page__title_large' : largeTitle}" class="page__title">
          <AnimText :isVisible="visible" :lines="title"/>
        </h1>
        <slot name="titleButton"/>
      </div>
      <p v-if="description" class="page__description" v-html="description"></p>
      <slot name="filter"/>
    </div>
    <slot></slot>
  </div>
</template>

<style lang="sass">
@use '~/sass/styles/color'
@use '~/sass/styles/mixin'

.page-fit-block
  width: 100%
  max-width: 1200px
  margin: 0 auto

.page__title-overflow
  display: flex
  justify-content: space-between
  align-items: center

.page
  display: flex
  flex-direction: column
  gap: 80px
  padding-bottom: 80px
  margin-top: 10px
  min-height: 100%
.page_top-l
  margin-top: 60px
.page_top
  margin-top: 25px

.page__title-block
  display: flex
  flex-direction: column
  gap: 30px

.page__filter
  max-width: 100vw
  overflow: hidden

.page__title
  @include mixin.font-styles('Cygre', 54px, 700, 98%)
  max-width: 688px
  @include mixin.resetText
  color: color.$dark

.page__title_large
  max-width: 995px

.page__description
  @include mixin.resetText
  @include mixin.font-styles('Manrope', 20px, 500, normal)
  color: color.$dark
  max-width: 688px

@include mixin.tablet
  .page
    gap: 60px
    padding-bottom: 60px
  .page-fit-block
    padding: 0 40px
    box-sizing: border-box
  .page__title
    @include mixin.font-styles('Cygre', 40px, 700, 98%)
  .page__title-block
    max-width: 100%
  .page
    margin-top: 15px

@include mixin.mobile-mini
  .page
    gap: 50px
    padding-bottom: 50px
  .page-fit-block
    padding: 0 10px
  .page__title
    @include mixin.font-styles('Cygre', 36px, 700, 98%)
</style>
