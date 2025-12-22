<script setup>

</script>

<template>
  <svg class="close-circle" width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
    <circle cx="20" cy="20" r="19.5" stroke="#BEC2CA" />
      <path
        d="M15.8002 25.25L14.7502 24.2L18.9502 20L14.7502 15.8L15.8002 14.75L20.0002 18.95L24.2002 14.75L25.2502 15.8L21.0502 20L25.2502 24.2L24.2002 25.25L20.0002 21.05L15.8002 25.25Z"
        fill="#3430E9" />
  </svg>
</template>

<style lang="sass" scoped>
@use '~/sass/styles/mixin'
@use '~/sass/styles/color'

.close-circle
  transition: 0.35s
  circle
    transition: 0.35s
  @include mixin.hover
    transform: rotate(45deg)
    circle
      stroke: color.$blue

</style>
