<script setup lang="ts">
import { Link } from '@inertiajs/vue3'
import {computed} from "vue";

const props = defineProps(['text', 'closeIcon', 'mini', 'active', 'type', 'link'])

const isExternal = computed(() => {
  return props.link && /^(http|https):\/\//.test(props.link)
})
</script>

<template>
  <component
      :is="link ? (isExternal ? 'a' : Link) : 'div'"
      :href="!isExternal ? link : isExternal ? link : ''"
      :target="isExternal ? '_blank' : ''"
      :rel="isExternal ? 'noopener noreferrer' : ''"
      :class="['tag', mini && 'mini', active && 'active', type]"
  >
    {{ text }}
    <span class="tag__icon" v-if="closeIcon">
      <svg xmlns="http://www.w3.org/2000/svg" width="18" height="19" viewBox="0 0 18 19" fill="none">
        <path
            d="M4.80024 14.75L3.75024 13.7L7.95024 9.5L3.75024 5.3L4.80024 4.25L9.00024 8.45L13.2002 4.25L14.2502 5.3L10.0502 9.5L14.2502 13.7L13.2002 14.75L9.00024 10.55L4.80024 14.75Z"
            fill="white"
        />
      </svg>
    </span>
  </component>
</template>

<style scoped lang="sass">
@use '~/sass/styles/color'
@use '~/sass/styles/mixin'

.tag
  @include mixin.resetText
  display: flex
  align-items: center
  justify-content: center
  gap: 4px
  padding: 8px 16px
  margin: 1px
  outline: 1px solid color.$dark
  color: color.$dark
  //background-color: color.$white
  border-radius: 20px
  @include mixin.font-styles('Manrope', 14px, 400, normal)
  height: 35px
  width: fit-content
  box-sizing: border-box
  cursor: pointer
  @include mixin.transition
  &__icon
    @include mixin.transition
    display: flex
    align-items: center
    justify-content: center
    opacity: 0
    width: 0
    height: 18px
    margin-left: -4px
  @include mixin.hover
    background-color: color.$blue !important
    color: color.$white
    outline: 1px solid color.$blue !important
  &.active
    background-color: color.$blue
    color: color.$white
    outline: 1px solid color.$blue
    .tag__icon
      opacity: 1
      width: 18px
      margin-left: 0
  &.blue
    background-color: color.$blue !important
    color: color.$white
    outline: 1px solid color.$blue !important

.mini
  height: 31px
  padding: 6px 12px

</style>
