<script setup lang="ts">
const props = defineProps([
    'icon'
])
</script>

<template>
  <div class="card-client">
      <img :src="props.icon" class="card-client__icon" alt="client logo"/>
  </div>
</template>

<style lang="sass">
@use '~/sass/styles/color'
@use '~/sass/styles/mixin'

.card-client
  display: flex
  width: 175px
  height: 175px
  justify-content: center
  align-items: center
  border-radius: 40px
  background: color.$dark

.card-client__icon
  max-width: 90px
  max-height: 44px
  min-width: 44px
  min-height: 44px
@include mixin.mobile-mini
  .card-client
    width: 70px
    height: 70px
    border-radius: 16px
  .card-client__icon
    width: 24px
    height: 24px
    min-width: 24px
    min-height: 24px
</style>
