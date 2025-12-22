<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { Link } from '@inertiajs/vue3'
import Tag from "@/components/elements/tag.vue";

interface CardTag {
    title: string
    url: string
}

interface CardData {
    title: string
    img: string
    url: string
    tags: CardTag[]
}

const props = defineProps<{
    data: CardData
}>()

const card = ref<HTMLDivElement | null>(null)

onMounted(() => {
    if (!card.value) return

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) entry.target.classList.add('in-view')
            })
        },
        { threshold: 0 }
    )

    observer.observe(card.value)
})

</script>


<template>
  <div ref="card" class="card-case-page">
      <a :href="data.url" target="_self" class="card-case-page__in">
          <img :src="data.img" alt="" class="card-case-page__img" draggable="false">
          <div class="card-case-page__content">
              <p class="card-case-page__title">{{ data.title }}</p>
              <div class="card-case-page__tags">
                  <Tag v-for="(t, idx) in data.tags" :key="idx" :link="t.url" :text="t.title"/>
              </div>
          </div>
      </a>

  </div>

</template>

<style lang="sass" scoped>
@use '~/sass/styles/color'
@use '~/sass/styles/mixin'

.card-case-page__in
  background: color.$white
  text-decoration: none
  border: 1px solid color.$dark
  display: flex
  width: 380px
  height: fit-content
  padding: 25px
  flex-direction: column
  align-items: flex-start
  gap: 20px
  box-sizing: border-box

.card-case-page__img
  width: 100%
  object-fit: cover
  object-position: center
  height: 313px

.card-case-page__content
  display: flex
  flex-direction: column
  align-items: flex-start
  gap: 16px
  align-self: stretch

.card-case-page__title
  @include mixin.resetText
  @include mixin.font-styles('Cygre', 24px, 700, 115%)
  color: color.$black

.card-case-page__tags
  display: flex
  align-items: flex-start
  align-content: flex-start
  gap: 6px
  flex-wrap: wrap

.card-case-page
  position: absolute
  transform: translateY(70%)
  opacity: 0

.card-case-page:nth-child(6n + 1)
  top: 0
  left: 0
  &.in-view
    animation: case-up 1s ease-out forwards

.card-case-page:nth-child(6n + 2)
  top: 80px
  right: 0
  &.in-view
    animation: case-up 1s ease-out forwards 0.5s

.card-case-page:nth-child(6n + 3)
  top: 592px
  left: 412px
  &.in-view
    animation: case-up 1s ease-out forwards

.card-case-page:nth-child(6n + 4)
  left: 0
  bottom: 577px
  &.in-view
    animation: case-up 1s ease-out forwards

.card-case-page:nth-child(6n + 5)
  bottom: 550px
  right: 0
  &.in-view
    animation: case-up 1s ease-out forwards 0.5s
.card-case-page:nth-child(6n + 6)
  bottom: 0
  left: 412px
  &.in-view
    animation: case-up 1s ease-out forwards
@keyframes case-up
  0%
    opacity: 0
    transform: translateY(50%)
  100%
    opacity: 1
    transform: translateY(0)

@include mixin.tablet
  .card-case-page
    position: static
    transform: none !important
    opacity: 1
    width: 100%
    &.in-view
      animation: none !important
    *
      -webkit-user-select: none
      -moz-user-select: none
      user-select: none !important
  .card-case-page__in
    width: 100%
  .card-case-page__img
    height: 256px
</style>
