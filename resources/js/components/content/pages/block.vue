<script setup lang="ts">
const props = defineProps<{
  small?: boolean
  title?: string
  noGap?: boolean
  noGapMobile?: boolean
  column?: boolean
  noTitle?: boolean
}>()
</script>

<template>
  <div :class="small ? 'page-block_small' : ''" class="page-block page-fit-block">
    <div v-if="!noTitle" class="page-block__title-block">
      <h2 class="page-block__title">{{ title }}</h2>
      <slot name="subtitle"></slot>
    </div>

    <div
      :class="[noGap && 'page-block__content_no-gap',
               noGapMobile && 'page-block__content_no-gap-mobile',
               column && 'page-block__content_column']"
      class="page-block__content"
    >
      <slot name="content"></slot>
    </div>
  </div>
</template>


<style lang="sass">
@use '~/sass/styles/color'
@use '~/sass/styles/mixin'

.page-block
  display: flex
  flex-direction: column
  gap: 50px

.page-block_small
  gap: 30px

.page-block__content
  display: flex
  flex-direction: row
  gap: 30px

.page-block__content_no-gap
  gap: 0

.page-block__content_column
  flex-direction: column
  gap: 50px

.page-block__title-block
  display: flex
  flex-direction: column

.page-block__title
  color: color.$dark
  @include mixin.resetText
  @include mixin.font-styles('Cygre', 34px, 700, 115%)
@include mixin.tablet
  .page-block__content_column
    flex-direction: row
    gap: 30px
@include mixin.tablet
  .page-block,
  .page-block__content
    flex-direction: column
    gap: 30px
  .page-block__content_no-gap-mobile
    gap: 0 !important
</style>
