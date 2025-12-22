<script setup lang="ts">
import { onMounted, ref, type Ref } from 'vue'
import AnimText from '@/components/animation/text.vue'

const props = defineProps<{
    groupTag: {
        second: {
            lines: string[]
            linesMob: string[]
            digitPng: string
            digitSvg: string
        }
    }
}>()

const blockRef: Ref<HTMLElement | null> = ref(null)
const isVisible = ref(false)
const blockRefDig: Ref<HTMLElement | null> = ref(null)
const isVisibleDig = ref(false)

onMounted(() => {
    const observer = new IntersectionObserver(
        ([entry]) => {
            if (entry.isIntersecting) {
                isVisible.value = true
            }
        },
        { threshold: 0.2 }
    )
    if (blockRef.value) {
        observer.observe(blockRef.value)
    }

    const observerDig = new IntersectionObserver(
        ([entry]) => {
            if (entry.isIntersecting) {
                isVisibleDig.value = true
            }
        },
        { threshold: 0.3 }
    )
    if (blockRefDig.value) {
        observerDig.observe(blockRefDig.value)
    }
})

const lines = props.groupTag.second.lines
const linesMob = props.groupTag.second.linesMob

const digitPngSrc = `/images/icons/300.png`
const digitSvgSrc = `/images/icons/300.svg`
</script>

<template>
    <div ref="blockRef" class="second-block page-fit-block">
        <h2 class="second-block__title second-block__title_desk">
            <i class="second-block__title-dot second-block__title-dot_top"></i>
            <i class="second-block__title-dot second-block__title-dot_bottom"></i>
            <AnimText :lines="lines" :isVisible="isVisible" />
        </h2>

        <h2 class="second-block__title second-block__title_mob">
            <i class="second-block__title-dot second-block__title-dot_top"></i>
            <i class="second-block__title-dot second-block__title-dot_bottom"></i>
            <AnimText :lines="linesMob" :isVisible="isVisible" />
        </h2>

        <div class="second-block__digit-block" ref="blockRefDig">
            <div class="second-block__digit-outer">
                <img
                    :class="{ 'visible': isVisibleDig }"
                    alt=""
                    class="second-block__digit second-block__digit_desktop"
                    :src="digitSvgSrc"
                />
                <img
                    :class="{ 'visible': isVisibleDig }"
                    class="second-block__digit second-block__digit_mobile"
                    :src="digitSvgSrc"
                    alt=""
                />
            </div>
            <p class="second-block__digit-sub">выполненных проектов</p>
        </div>
    </div>
</template>


<style lang="sass">
@use '~/sass/styles/color'
@use '~/sass/styles/mixin'

.second-block
  display: flex
  flex-direction: column
  gap: 87px

.second-block__title
  width: fit-content
  position: relative
  @include mixin.resetText
  @include mixin.font-styles('Cygre', 54px, 700, 98%)

.second-block__title-dot
  border-radius: 100%
  background: color.$green
  position: absolute

.second-block__title-dot_top
  width: 30px
  height: 30px
  min-width: 30px
  min-height: 30px
  right: -50px
  top: -18px

.second-block__title-dot_bottom
  width: 20px
  height: 20px
  min-width: 20px
  min-height: 20px
  bottom: -41px
  left: 0

.second-block__digit
  width: 790px
  opacity: 0
  @include mixin.transitionLong
  transform: translateY(100%)

  &.visible
    opacity: 1
    transform: translateY(0)

.second-block__digit-outer
  height: 190px
  overflow: hidden

.second-block__digit-block
  width: fit-content
  margin-left: auto
  display: flex
  flex-direction: column
  gap: 6px

.second-block__digit-sub
  @include mixin.resetText
  @include mixin.font-styles('Manrope', 24px, 300, 95%)
  color: color.$dark
  text-align: right

.second-block__digit_mobile
  display: none
.second-block__title_mob
  display: none
@include mixin.tablet
  .second-block
    gap: 63px
  .second-block__title
    @include mixin.font-styles('Cygre', 40px, 700, 98%)
  .second-block__digit-outer
    height: fit-content
  .second-block__title-dot_bottom
    bottom: -115px
  .second-block__digit-block
    margin: 0
    width: 100%
  .second-block__digit
    width: 100%
    max-height: 100%
    object-fit: contain

@include mixin.mobile-mini
  .second-block
    gap: 54px
  .second-block__digit_mobile
    display: block
    width: 100%
    max-width: 100%
  .second-block__digit_desktop
    display: none
  .second-block__title
    @include mixin.font-styles('Cygre', 36px, 700, 98%)

  .second-block__title-dot_top
    right: 0
    top: 39px

  .second-block__title-dot_bottom
    bottom: -36px

  .second-block__digit-sub
    @include mixin.font-styles('Manrope', 20px, 300, 95%)
  .second-block__title_mob
    display: block
    width: 100%
  .second-block__title_desk
    display: none
</style>
