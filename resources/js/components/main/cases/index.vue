<script setup lang="ts">
import Card from '@/components/main/cases/card.vue'
import ButtonLink from "@/components/elements/buttonLink.vue"

const props = defineProps<{
    data: {
        title: string
        subtitle: string
        buttonText: string
        buttonLink: string
        cards: {
            title: string
            tags: { title: string, url: string }[]
            img: string
            url: string
            name: string
        }[]
    }
}>()
</script>

<template>
    <div class="cases-block">
        <div class="cases-block__title-block">
            <div class="cases-block__title-sticky">
                <p class="cases-block__subtitle">{{ props.data.subtitle }}</p>
                <h2 class="cases-block__title">{{ props.data.title }}</h2>
                <ButtonLink
                    :dot="true"
                    size="cases-block__button-desk"
                    :text="data.buttonText"
                    :to="data.buttonLink"
                    typeButton="border"
                />
            </div>
        </div>

        <div class="cases-block__content">
            <Card
                v-for="(c, idx) in data.cards"
                :key="idx"
                :data="{
          ...c,
          img: c.img
        }"
                :idx="idx"
            />
        </div>
    </div>

    <div class="page-fit-block cases-block__button-mob">
        <ButtonLink
            :dot="true"
            class=""
            size="cases-block__button-mob"
            :text="data.buttonText"
            :to="data.buttonLink"
            typeButton="border"
        />
    </div>
</template>

<style lang="sass">
@use '~/sass/styles/color'
@use '~/sass/styles/mixin'

.cases-block
  display: flex
  flex-direction: row
  margin: 0 auto
  width: 100%
  max-width: 1920px

.cases-block .button, .cases-block__button-mob.button
  @include mixin.font-styles('Manrope', 12px, 400, normal)
  letter-spacing: 0.6px
  padding: 14px 28px

.cases-block__content
  width: 100%

.cases-block__title-block
  width: 500px
  min-width: 500px
  padding: 25px
  box-sizing: border-box
  border-top: 1px solid color.$dark
  border-bottom: 1px solid color.$dark
  border-right: 1px solid color.$dark

.cases-block__title-sticky
  height: fit-content
  position: sticky
  top: 24px

.cases-block__subtitle
  @include mixin.resetText
  @include mixin.font-styles('Manrope', 18px, 400, normal)
  color: color.$secondary-text-grey

.cases-block__title
  @include mixin.resetText
  @include mixin.font-styles('Cygre', 48px, 700, 100%)
  color: color.$dark
  margin: -6px 0 28px

.cases-block__button-mob
  display: none !important

.cases-block__button-desk
  width: fit-content

@include mixin.laptop
  .cases-block
    flex-direction: column
  .cases-block__title-block
    width: 100%
    min-width: 100%
    border-right: none

@include mixin.mobile-mini
  .cases-block__title-block
    border: none
    padding: 0 10px 16px
  .cases-block__title
    @include mixin.font-styles('Cygre', 34px, 700, 115%)
    margin: 0

  .cases-block__subtitle, .cases-block__button-desk
    display: none !important

  .cases-block__button-mob
    width: 100%
    display: flex !important
</style>
