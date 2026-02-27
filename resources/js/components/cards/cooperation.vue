<script setup lang="ts">
import { computed } from 'vue'

const props = defineProps<{
  title: string
  img: string
  content: any
}>()

// Преобразуем JSON-строку в массив
const contentBlocks = computed(() => {
  if (!props.content) return []
  if (typeof props.content === 'string') {
    try {
      return JSON.parse(props.content)
    } catch {
      return []
    }
  }
  return props.content
})
</script>

<template>
<div class="card-cooperation">
  <div class="card-cooperation__circle"></div>
  <img :src="img" alt="" class="card-cooperation__img">
  <p class="card-cooperation__title">{{ title }}</p>

  <div v-for="(block, idx) in contentBlocks" :key="idx" class="card-cooperation__content">
    <p v-if="block.title" class="card-cooperation__content-title">{{ block.title }}</p>
    <ul v-if="block.description?.length" class="card-cooperation__content-list">
      <li 
        v-for="(item, i) in block.description" 
        :key="i" 
        class="card-cooperation__content-list-item"
      >
        {{ item }}
      </li>
    </ul>
  </div>
</div>
</template>


<style lang="sass">
@use '~/sass/styles/color'
@use '~/sass/styles/mixin'

.card-cooperation
  border-radius: 40px
  background: color.$lightest-grey
  display: flex
  flex-direction: column
  gap: 20px
  padding: 40px
  box-sizing: border-box
  position: relative
  overflow: hidden
  width: 585px

.card-cooperation__circle
  width: 141px
  height: 141px
  position: absolute
  top: -14px
  right: -8px
  background: color.$green
  border-radius: 100%
  z-index: 0

.card-cooperation__img
  position: absolute
  top: 21px
  right: 26px
  width: 120px
  height: 120px
  object-position: center
  object-fit: contain

.card-cooperation__title
  @include mixin.resetText
  @include mixin.font-styles('Cygre', 24px, 700, 115%)
  color: color.$dark
  height: 56px
  width: 360px
  z-index: 5

.card-cooperation__content-title
  @include mixin.resetText
  @include mixin.font-styles('Cygre', 18px, 700, 115%)
  color: color.$dark
  margin-bottom: 12px

.card-cooperation__content-list
  list-style: none
  @include mixin.resetText
  display: flex
  flex-direction: column
  gap: 8px

.card-cooperation__content-list-item
  @include mixin.resetText
  @include mixin.font-styles('Manrope', 16px, 500, normal)
  color: color.$secondary-text-grey

@include mixin.tablet
  .card-cooperation
    padding: 40px 25px
    width: 100%

  .card-cooperation__circle,
  .card-cooperation__img
    display: none

  .card-cooperation__title
    width: 100%
</style>
