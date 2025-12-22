<script setup lang="ts">
import AppLayout from '@/components/layouts/AppLayout.vue'
defineOptions({ layout: AppLayout })

import { ref, nextTick, onMounted } from 'vue'
import { usePage } from '@inertiajs/vue3'

import Layout from "@/components/content/pages/layout.vue";
import Quote from '@/components/elements/quote.vue'
import Video from '@/components/elements/video.vue'
import GroupTag from '@/components/elements/groupTag.vue'
import Recommendation from '@/components/elements/recommendation.vue'
import Form from "@/components/elements/form.vue";

const page = usePage<{ props: { data: any } }>()
const data = page.props.data

const mainContent = data.data
const mainImageVisible = ref(false)
const observedBlocks = ref([])

onMounted(async () => {
    await nextTick()
    setTimeout(() => mainImageVisible.value = true, 0)

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) entry.target.classList.add('in-view')
            })
        },
        { threshold: 0.1 }
    )

    observedBlocks.value?.forEach(el => {
        if (el) observer.observe(el)
    })
})

const groupTag = data.groupTag
</script>

<template>
    <Layout :breadcrumbs="data.breadcrumbs" :description="data.client" :largeTitle="true" :title="data.title"
            class="case-detail-page">
        <template #filter>
            <GroupTag :data="groupTag" :link="true" class="page__filter"/>
        </template>

        <div class="case-detail">
            <div class="case-detail__container page-fit-block">
                <div :class="{ 'in-view': mainImageVisible }"
                     class="case-detail__img-container case-detail__img-container_main">
                    <img :src="data.image" alt="" class="case-detail__img"/>
                </div>

                <template v-for="(block, idx) in mainContent">
                    <div v-if="block.title" :ref="el => observedBlocks[idx] = el"
                         class="case-detail__block case-detail__block-anim">
                        <p class="case-detail__block-title">{{ block.title }}</p>
                        <div class="case-detail__block-text-outer">
                            <div class="case-detail__block-text base-ul base-ol" v-html="block.text"></div>
                            <Quote v-if="block?.quote" :author="block.quote.author.name" :img="block.quote.author.image"
                                   :speciality="block.quote.author.job" :text="block.quote.text"/>
                        </div>
                    </div>

                    <div v-if="block.smallImages?.length" :ref="el => observedBlocks[idx] = el"
                         class="case-detail__block case-detail__block-anim">
                        <div class="case-detail__block-img left">
                            <img :src="block.smallImages[0].url" alt="">
                        </div>
                        <div class="case-detail__block-img">
                            <img :src="block.smallImages[1].url" alt="">
                        </div>
                    </div>

                    <div v-if="block.bigImage" :ref="el => observedBlocks[idx] = el"
                         class="case-detail__img-caption-container case-detail__block-anim">
                        <div class="case-detail__img-container">
                            <img :src="block.bigImage.url" alt="" class="case-detail__img"/>
                        </div>
                        <div v-if="block.bigImage.caption" class="case-detail__img-caption">{{ block.bigImage.caption }}</div>
                    </div>

                    <div v-if="block.video" :ref="el => observedBlocks[idx] = el" class="case-detail__block-anim">
                        <Video :big="true" :poster="block.poster" :src="block.video"/>
                    </div>

                    <hr v-if="block.hr" :ref="el => observedBlocks[idx] = el"
                        class="case-detail__block-anim case-detail__block-anim_hr"/>
                </template>
            </div>

            <Recommendation :data="data.recommends"/>
        </div>

        <Form/>
    </Layout>
</template>


<style lang="sass">
@use '~/sass/styles/color'
@use '~/sass/styles/mixin'

.case-detail-page
  margin-top: 10px

.case-detail
  margin-top: -60px
  overflow-x: hidden

.case-detail__block-anim
  opacity: 0
  transform: translateX(100px)
  @include mixin.transition

  &.in-view
    opacity: 1
    transform: translateX(0)

.case-detail__block-anim.case-detail__block-anim_hr
  margin: -25px 0
  opacity: 1
  width: 0
  transform: none !important
  color: color.$dark
  @include mixin.transitionLong

  &.in-view
    width: 100%

.case-detail__container
  display: flex
  flex-direction: column
  gap: 50px
  padding-bottom: 50px

.case-detail__block
  display: flex
  gap: 30px

.case-detail__block-left-img
  width: 483px
  height: 483px
  display: flex
  align-items: center
  justify-content: center
  background-color: color.$lightest-grey

.case-detail__last-block
  display: flex
  flex-direction: column
  gap: 25px

.case-detail__divider
  height: 1px
  background-color: color.$dark
  flex: none
  width: 100%

.case-detail__block-img
  width: 100%
  height: 483px
  display: flex
  box-sizing: border-box
  align-items: center
  justify-content: center
  background-color: color.$lightest-grey
  position: relative

  &.left
    width: 483px
    flex: none

  img
    width: 358px
    height: 207px
    object-fit: cover

.case-detail__block-title
  width: 483px
  flex: none
  @include mixin.font-styles('Cygre', 24px, 700, 115%)
  color: color.$dark

.case-detail__block_quote
  display: flex
  flex-direction: column
  gap: 50px

  .quote-block
    width: 100%

.case-detail__block-text-outer
  display: flex
  flex-direction: column
  gap: 50px

.case-detail__block-text
  @include mixin.resetText
  flex: 1
  display: flex
  flex-direction: column
  gap: 24px
  @include mixin.font-styles('Manrope', 18px, 500, normal)
  color: color.$dark

  ul
    font-size: 16px

  p
    @include mixin.font-styles('Manrope', 20px, 500, normal)

    b
      @include mixin.font-styles('Manrope', 20px, 700, normal)

  b
    @include mixin.font-styles('Cygre', 18px, 700, 115%)

  a
    color: color.$black
    @include mixin.font-styles('Manrope', 20px, 400, normal)
    @include mixin.transition
    text-decoration-line: underline
    text-decoration-skip-ink: none
    text-decoration-thickness: 1px

    @include mixin.hover
      color: color.$blue

.case-detail__img-container
  padding: 42px 0
  width: 100%
  display: flex
  justify-content: center
  background-color: color.$lightest-grey
  @include mixin.transition

.case-detail__img-container_main
  opacity: 0
  transform: translateY(50px)
  @include mixin.transition

  &.in-view
    opacity: 1
    transform: translateY(0)

.case-detail__img-caption-container
  position: relative

.case-detail__img-caption
  position: absolute
  bottom: 16px
  right: 0
  padding: 10px 16px
  box-sizing: border-box
  border-radius: 100px 0 0 100px
  background: rgba(255, 255, 255, 0.90)
  backdrop-filter: blur(3px)
  @include mixin.font-styles('Manrope', 14px, 500, normal)
  color: color.$secondary-text-grey
  max-width: 80%
  text-align: right

.case-detail__img
  height: 516px
  width: 890px
  object-fit: contain

.case-detail__ul-custom
  display: flex
  flex-direction: column
  gap: 16px

@include mixin.tablet
  .case-detail
    margin-top: 0

  .case-detail__block-img
    flex: 1
    padding: 42px 0
    display: flex
    flex-direction: column

    &.left
      flex: 1
      width: auto

    img
      height: 100%
      width: 100%

  .case-detail__block-title, .case-detail__block-text
    flex: 1
    width: auto

  .case-detail__block_quote
    flex: 1

  .case-detail__img
    height: 316px
    width: 490px

  .case-detail__img-caption
    position: relative
    background: color.$white
    backdrop-filter: none
    border-radius: 0
    margin-top: 8px
    bottom: 0
    padding: 0
    max-width: 100%
    text-align: left

  .case-detail__img
    width: 320px
    height: 160px

  .case-detail__img-container
    padding: 0

  .case-detail__block
    flex-direction: column

  .case-detail__block-img
    width: 100%
    height: 320px
    flex: none
    padding: 0

    &.left
      flex: none

    img
      width: 240px
      height: 140px

  .case-detail__block-img:nth-child(2n)
    height: 225px

</style>
