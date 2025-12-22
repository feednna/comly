<script setup lang="ts">
import {computed, onMounted, onUnmounted, watch} from 'vue'
import CloseCircle from '@/components/icons/close-circle.vue'
import Tag from '@/components/elements/tag.vue'
import { router, usePage } from '@inertiajs/vue3'

const page = usePage()
const {visible, data} = defineProps(['visible', 'data'])
const emits = defineEmits(['onChangeVisible'])

const currentQuery = computed(() => {
    const query: Record<string, string[]> = {}
    const search = new URLSearchParams(window.location.search)
    for (const [key, value] of search.entries()) {
        query[key] = value.split(',')
    }
    return query
})

const updateQuery = (queryObj) => {
    const searchParams = new URLSearchParams()
    for (const key in queryObj) {
        if (queryObj[key]?.length) {
            searchParams.set(key, queryObj[key].join(','))
        }
    }
    const url = `${window.location.pathname}?${searchParams.toString()}`
    router.visit(url, { replace: true, preserveScroll: true })
}

const closeMenu = () => {
  emits('onChangeVisible', false)
  document.body.classList.remove('scroll-disabled')
}

watch(() => visible, (value) => {
  if (visible) {
    document.body.classList.add('scroll-disabled')
  }
})

const onResize = () => {
  if (window.innerWidth >= 1199) {
    closeMenu()
  }
}

onMounted(() => {
  window.addEventListener('resize', onResize)
})

onUnmounted(() => {
  window.removeEventListener('resize', onResize)
})

const onMultipleTags = (currentTag, groupType) => {
  currentTag.active = !currentTag.active
  // if (currentTag.link === 'all') {
  //   const query = {
  //     ...route.query
  //   }
  //   delete query[groupType]
  //   query[groupType] = currentTag.link
  //   router.push({query})
  //   return
  // }
    const existing = currentQuery.value[groupType] ? [...currentQuery.value[groupType]] : []
    const idx = existing.indexOf(currentTag.link)
    if (idx === -1) existing.push(currentTag.link)
    else existing.splice(idx, 1)

    const query = { ...currentQuery.value }

    if (existing.length > 0) {
        const tags = existing.filter(item => item !== 'all')
        query[groupType] = tags
    } else {
        query[groupType] = ['all']
    }

    updateQuery(query)
}

</script>

<template>
  <div :class="['group-tag-modal', visible && 'visible']">
    <div class="group-tag-modal__container">
      <button class="group-tag-modal__close" @click="closeMenu">
        <CloseCircle/>
      </button>
      <div class="group-tag-modal__scroll">
        <p class="group-tag-modal__title">Фильтры</p>
        <div v-for="(tags) in data" class="group-tag-modal__block">
          <p class="group-tag-modal__subtitle">{{ tags.title }}</p>
          <div class="group-tag-modal__tags">
            <Tag
                v-for="(tag) in tags.tags"
                :active="tag.active"
                :closeIcon="true"
                :text="tag.name"
                @click="onMultipleTags(tag, tags.type)"
            />
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<style lang="sass" scoped>
@use '~/sass/styles/color'
@use '~/sass/styles/mixin'

.group-tag-modal
  position: fixed
  pointer-events: none
  z-index: 8
  display: flex
  top: 0
  left: 0
  width: 100%
  height: 100%
  @include mixin.transition
  background-color: rgba(31, 38, 48, 0.60)
  opacity: 0

  &.visible
    opacity: 1
    pointer-events: all

    .group-tag-modal__container
      transform: translateX(0%)

  &__close
    background-color: transparent
    width: 40px
    height: 40px
    border-radius: 100px
    cursor: pointer
    border: none
    display: flex
    padding: 0
    margin: 0 20px 0 auto

  &__container
    position: relative
    display: flex
    flex-direction: column
    overflow: hidden
    padding: 24px 0 24px 20px
    width: 100%
    margin: 0
    transition: transform 0.35s ease-out, opacity 0.5s ease-out
    transform: translateX(100%)
    box-sizing: border-box
    background-color: color.$white

  &__scroll
    overflow: auto
    padding-right: 20px

  &__title
    @include mixin.resetText
    @include mixin.font-styles('Cygre', 36px, 700, 98%)
    color: color.$dark
    margin-top: 20px

  &__block
    margin-top: 40px
    display: flex
    flex-direction: column
    gap: 20px

  &__subtitle
    @include mixin.resetText
    @include mixin.font-styles('Manrope', 18px, 700, normal)
    color: color.$dark

  &__tags
    display: flex
    flex-wrap: wrap
    gap: 12px

</style>
