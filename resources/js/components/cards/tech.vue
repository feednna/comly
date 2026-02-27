<script setup lang="ts">
import { computed } from 'vue'
import Tag from '@/components/elements/tag.vue'

const props = defineProps<{
    title: string
    description?: string
    tags?: string[] | string
}>()

const tagsArray = computed(() => {
  if (!props.tags) return []
  if (typeof props.tags === 'string') {
    return props.tags.split(',').map(t => t.trim()).filter(Boolean)
  }
  return props.tags
})
</script>

<template>
<div class="card-tech">
  <p class="card-tech__title">{{title}}</p>
  <div class="card-tech__content">
    <p class="card-tech__description" v-if="description">{{description}}</p>
    <div class="card-tech__tags">
      <Tag v-for="(t, idx) in tagsArray" :text="t" :key="idx"/>
    </div>
  </div>
</div>
</template>


<style lang="sass">
@use '~/sass/styles/color'
@use '~/sass/styles/mixin'

.card-tech
  display: flex
  padding: 25px
  flex-direction: column
  align-items: flex-start
  justify-content: space-between
  gap: 16px
  box-sizing: border-box
  border-radius: 40px
  background: color.$lightest-grey
  flex: 1 0 0
  min-height: 216px

.card-tech__title
  @include mixin.resetText
  @include mixin.font-styles('Manrope', 18px, 400, normal)
  color: color.$secondary-text-grey

.card-tech__content
  display: flex
  flex-direction: column
  gap: 12px
.card-tech__description
  @include mixin.resetText
  @include mixin.font-styles('Manrope', 12px, 400, normal)
  color: color.$dark

.card-tech__tags
  display: flex
  flex-direction: row
  flex-wrap: wrap
  gap: 6px

@include mixin.tablet
  .card-tech
    flex: 0
    min-height: fit-content
    gap: 20px
    border-radius: 30px

</style>
