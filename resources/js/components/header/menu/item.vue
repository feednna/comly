<script setup lang="ts">
import { Link } from "@inertiajs/vue3";

interface ItemProps {
    title: string
    link: string
}
const { title, link } = defineProps<ItemProps>()

</script>

<template>
  <Link
    class="menu__item"
    :href="link"
  >
    {{ title }}
    <span class="menu__item-underline"></span>
  </Link>
</template>

<style scoped lang="sass">
@use '~/sass/styles/mixin'
@use '~/sass/styles/color'

.menu__item
  @include mixin.font-styles('Cygre', 18px, 500, normal)
  color: color.$dark
  text-decoration: none
  height: 48px
  display: flex
  flex-direction: column
  justify-content: center
  @include mixin.hover
    .menu__item-underline
      transform: scaleX(1)

.menu__item-underline
  width: 100%
  transform: scaleX(0)
  display: block
  height: 1px
  transition: transform 0.35s ease-in-out
  background-color: color.$dark
  transform-origin: 0 0

</style>
