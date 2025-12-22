<script setup type="ts">
import { Link } from '@inertiajs/vue3'
import Arrow from '~/assets/icons/arrow-right.svg'
import OnlineStatus from "@/components/elements/onlineStatus.vue";
import {onMounted, ref} from "vue";

const props = defineProps([
  'data'
])

const cardBlog = ref(null)
onMounted(() => {
  const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.querySelector('.card-blog').classList.add('in-view');
          }
        });
      },
      {threshold: 0.2}
  );
  observer.observe(cardBlog.value);
})

</script>

<template>
  <div ref="cardBlog">
    <Link :href="data.url" :class="[data.event && 'card-blog_event', 'card-blog']">
      <div class="card-blog__content">
        <div class="card-blog__content-title">
          <p class="card-blog__type card-blog__tag_mob">{{ data.types }}
            <span class="card-blog__description" v-if="data.event">{{ data.description }}</span>
          </p>
          <h2 class="card-blog__title">{{ data.title }}</h2>
        </div>
        <div class="card-blog__content-bottom">
          <div class="card-blog__content-bottom-inner">
            <OnlineStatus v-if="data.event" :online="data.online" class="card-blog__tag card-blog__tag_desk"/>
            <p class="card-blog__name">{{ data.name }}</p>
            <p class="card-blog__description" :class="[data.event && ' card-blog__tag_desk']">{{ data.description }}</p>
            <OnlineStatus v-if="data.event" :online="data.online" class="card-blog__tag card-blog__tag_mob_vis"/>
          </div>
          <Arrow class="card-blog__arrow"/>
        </div>
      </div>
      <div class="card-blog__img-overflow">
        <img :src="data.image" alt="" class="card-blog__img" draggable="false" >
      </div>
    </Link>
  </div>

</template>

<style lang="sass">
@use '~/sass/styles/color'
@use '~/sass/styles/mixin'

.card-blog
  text-decoration: none
  display: flex
  padding: 25px 0
  align-items: flex-start
  align-self: stretch
  box-sizing: border-box
  height: 438px
  justify-content: space-between
  flex-direction: row
  position: relative

.card-blog__img-overflow, .card-blog__content
  opacity: 0
  transform: translateX(-200px)

.card-blog.in-view
  .card-blog__img-overflow, .card-blog__content
    animation: show-blog 1.5s forwards

.card-blog::before
  content: ''
  position: absolute
  top: 0
  left: 0
  width: 0
  height: 1px
  background: color.$dark

.card-blog.in-view::before
  animation: draw-horizontal 1s forwards

.card-blog__img-overflow
  overflow: hidden
  height: 100%
  width: 482px
  min-width: 482px

.card-blog__img
  object-fit: cover
  height: 100%
  width: 100%
  object-position: center
  @include mixin.transition

.card-blog__arrow
  width: 36px
  height: 36px
  min-width: 36px
  min-height: 36px

.card-blog__content-title
  display: flex
  flex-direction: column
  align-items: flex-start
  gap: 14px
  align-self: stretch
  box-sizing: border-box

.card-blog__content-bottom
  display: flex
  align-items: flex-end
  justify-content: space-between
  align-self: stretch

.card-blog__content-bottom-inner
  display: flex
  flex-direction: column

.card-blog__content
  display: flex
  flex-direction: column
  height: 100%
  width: 100%
  padding: 25px 25px 0 0
  box-sizing: border-box
  justify-content: space-between

.card-blog__tag_desk
  margin-bottom: 12px

.card-blog__type
  @include mixin.resetText
  @include mixin.font-styles('Manrope', 16px, 400, normal)
  text-transform: uppercase
  color: color.$blue

.card-blog__title
  @include mixin.resetText
  @include mixin.font-styles('Cygre', 34px, 700, 115%)
  color: color.$black
  @include mixin.transition

.card-blog__name
  @include mixin.resetText
  @include mixin.font-styles('Manrope', 20px, 700, normal)
  color: color.$dark

.card-blog__description
  @include mixin.resetText
  @include mixin.font-styles('Manrope', 16px, 400, normal)
  color: color.$secondary-text-grey
  text-transform: none !important


.card-blog .card-blog__tag_mob
  display: none

.card-blog
  @include mixin.hover
    .card-blog__img
      transform: scale(1.2)

    .card-blog__title
      color: color.$blue
.card-blog__tag.card-blog__tag_mob_vis
  display: none
@include mixin.tablet
  .card-blog .card-blog__tag_desk
    display: none

  .card-blog .card-blog__tag_mob
    display: flex !important
  .card-blog
    display: flex
    padding: 0
    height: fit-content
    flex-direction: column
    gap: 12px

  .card-blog__img-overflow
    height: 320px
    width: 100%
    min-width: 100%

  .card-blog__arrow
    display: none

  .card-blog__content-title
    gap: 6px

  .card-blog__content-bottom
    display: flex
    align-items: flex-end
    justify-content: space-between
    align-self: stretch

  .card-blog__content-bottom-inner
    flex-direction: row
    justify-content: space-between
    width: 100%
    align-items: center

  .card-blog__content
    gap: 20px
    padding: 25px 0 0

  .card-blog__type
    display: flex
    flex-direction: row
    justify-content: space-between
    width: 100%
    align-items: flex-end

  .card-blog__title
    @include mixin.font-styles('Cygre', 20px, 700, 115%)

  .card-blog__name
    @include mixin.font-styles('Manrope', 16px, 400, normal)
  .card-blog__tag.card-blog__tag_mob_vis
    display: flex

@include mixin.mobile-mini
  .card-blog
    *
      -webkit-user-select: none
      -moz-user-select: none
      user-select: none !important
@keyframes draw-horizontal
  to
    width: 100%

@keyframes show-blog
  0%
    opacity: 0
    transform: translateX(-200px)
  100%
    opacity: 1
    transform: translateY(0)
</style>
