<script setup>
import Button from "@/components/elements/button.vue";

import {ref} from "vue";

defineProps(['src', 'small', 'big', 'poster'])

const isPlaying = ref(false)

const media = ref(null)

const play = () => {
  media.value?.play()
  isPlaying.value = true
}

</script>

<template>
  <div :class="['video', small && 'video_small', big && 'video_big', 'playing' && isPlaying]">
    <video ref="media" @playing="()=>isPlaying" :src="src" :controls="isPlaying" :poster="poster">
    </video>
    <Button class="video__btn" v-if="!isPlaying" @click="play" type-button="play" :size="small ? 'small' : 'big'"/>
    <div class="video__overlay" v-if="!isPlaying">
    </div>
  </div>
</template>

<style lang="sass">
@use '~/sass/styles/mixin'

.video
  position: relative
  video
    width: 100%
    height: 100%
    object-fit: cover

.video_small .video__overlay
  display: none

.video__overlay
  position: absolute
  background: rgba(31, 38, 48, 0.60)
  width: 100%
  height: 100%
  top: 0
  left: 0

.video__btn
  position: absolute
  inset: 0
  margin: auto
  z-index: 2

.video_big
  width: 100%
  height: 600px

.video_small
  width: 100%
  height: 225px
  video
    border-radius: 20px

@include mixin.tablet
  .video_big
    margin: 0 auto
    width: 320px
    height: 160px
  .video_small
    height: 150px

  .video
    .video__btn.big
      height: 21px
      width: 21px
      svg
        height: 6px
        width: 5px
        transform: translateX(1px)

</style>
