<script setup>
// Animation text from mask

const props = defineProps(['lines', 'isVisible'])
</script>

<template>
  <template v-for="(line, index) in lines" :key="index">
        <span class="title-span-outer" :class="{ 'visible': isVisible }">
          <span
              :class="{ 'visible': isVisible }"
              :style="{ transitionDelay: `${index * 0.35}s` }"
              class="title-span-inner"
          >
             <span v-html="line"></span>
          </span>
        </span>
  </template>
</template>

<style lang="sass">
@use '~/sass/styles/mixin'

.title-span-outer
  display: block
  overflow: hidden
  @include mixin.transition
  &.visible
    overflow: visible

.title-span-inner
  display: inline-block
  opacity: 0
  transform: translateY(100%)
  @include mixin.transition

  &.visible
    opacity: 1
    transform: translateY(0)
</style>
