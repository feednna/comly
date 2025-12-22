<script setup lang="ts">
import quotes from '~/assets/icons/quotes.svg'
import {onMounted, ref} from "vue";

defineProps(['text', 'author', 'speciality', 'img'])

const quote = ref(null)
onMounted(() => {
  const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.classList.add('in-view');
          }
        });
      },
      {threshold: 0.5}
  );
  observer.observe(quote.value);
})


</script>

<template>
  <blockquote ref="quote" class="quote-block">
    <p class="quote-block__text">{{ text }}</p>
    <div class="quote-author">
      <img :src="img" alt="Автор" class="quote-author__image">
      <div class="quote-author__inner">
        <p class="quote-author__name">{{ author }}</p>
        <p class="quote-author__speciality">{{ speciality }}</p>
      </div>
      <quotes class="quote-block__icon"/>
    </div>
  </blockquote>
</template>

<style lang="sass" scoped>
@use '~/sass/styles/color'
@use '~/sass/styles/mixin'

.quote-block
  display: flex
  width: 687px
  padding: 30px 0
  flex-direction: column
  align-items: flex-start
  position: relative
  gap: 30px
  margin: 0

.quote-block::before,
.quote-block::after
  content: ''
  position: absolute
  left: 0
  width: 0
  height: 1px
  background: color.$dark
  @include mixin.transitionLong

.quote-block::before
  top: 0

.quote-block::after
  bottom: 0
  transition-delay: 1s

.quote-block.in-view::before,
.quote-block.in-view::after
  width: 100%

q:before, q:after
  content: none

.quote-block__icon
  min-width: 46px
  min-height: 46px
  width: 46px
  height: 46px

.quote-block__text
  @include mixin.resetText
  opacity: 0
  transform: translateX(-100px)
  @include mixin.font-styles('Manrope', 20px, 500, normal)
  color: color.$dark

.quote-block.in-view
  .quote-block__text, .quote-author
    animation: quote-anim 1s forwards 0.5s

.quote-author
  opacity: 0
  transform: translateX(-100px)
  display: flex
  align-items: center
  gap: 10px
  align-self: stretch

.quote-author__image
  display: flex
  width: 46px
  height: 46px
  justify-content: center
  align-items: center
  object-fit: cover
  border-radius: 100px

.quote-author__inner
  display: flex
  flex-direction: column
  justify-content: center
  align-items: flex-start
  gap: 2px
  flex: 1 0 0

.quote-author__name
  @include mixin.resetText
  @include mixin.font-styles('Manrope', 16px, 500, normal)
  color: color.$dark

.quote-author__speciality
  @include mixin.resetText
  @include mixin.font-styles('Manrope', 16px, 500, normal)
  color: color.$secondary-text-grey

@include mixin.tablet
  .quote-block
    width: 100%

@keyframes quote-anim
  0%
    opacity: 0
    transform: translateX(-100px)
  100%
    opacity: 1
    transform: translateX(0)
</style>
