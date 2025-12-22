<script setup lang="ts">
import {nextTick, onMounted, ref} from 'vue'
import TextButton from '~/assets/icons/play-button-text.svg'
import PlayButton from '~/assets/icons/play-button.svg'

const isPlaying = ref(false)
const videoRef = ref(null)
const showVideo = ref(true)

function playVideo() {
  if (!isPlaying.value) {
    isPlaying.value = true
    videoRef.value.play()
  } else {
    stopVideo()
  }

}

function stopVideo() {
  if (videoRef.value) {
    videoRef.value.pause()
    videoRef.value.currentTime = 0
  }
  isPlaying.value = false
  showVideo.value = false

  nextTick(() => {
    showVideo.value = true
  })
}

const videoAnim = ref(null)

onMounted(() => {
  videoRef.value?.addEventListener('ended', stopVideo)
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
  observer.observe(videoAnim.value);
})

import videoSrc from '@/../assets/video/test-video.mp4'
import poster from '@/../assets/images/img-main.jpg'

</script>


<template>
  <div class="video-main" ref="videoAnim">
    <div class="video-main__wrapper"  @click="playVideo">
      <video
          v-if="showVideo"
          ref="videoRef"
          class="video-main__video"
          :poster="poster"
          :src="videoSrc"
      ></video>
    </div>
    <button
        v-if="!isPlaying"
        class="video-main__play-button-block"
        @click="playVideo"
    >
      <TextButton class="video-main__play-button video-main__play-button_text"/>
      <PlayButton class="video-main__play-button video-main__play-button_icon"/>
    </button>
  </div>
</template>


<style lang="sass">
@use '~/sass/styles/color'
@use '~/sass/styles/mixin'

.video-main
  display: flex
  justify-content: center
  align-items: center
  width: 210px
  height: 210px
  position: relative
  opacity: 0
  transform: translateY(100px)
  @include mixin.transitionLong
  transition-delay: 0.7s
  &.in-view
    opacity: 1
    transform: translateY(0)

.video-main__wrapper
  position: relative
  width: 100%
  height: 100%
  overflow: hidden
  border-radius: 4px

.video-main__poster
  width: 100%
  height: 100%
  object-fit: cover
  display: block

.video-main__video
  width: 100%
  height: 100%
  object-fit: cover
  border-radius: 12px
  cursor: pointer

.video-main__play-button-block
  position: absolute
  top: -28px
  right: -30px
  border-radius: 100%
  cursor: pointer
  @include mixin.resetBtn
  width: 97px
  height: 97px
  min-height: 97px
  min-width: 97px

  @include mixin.hover
    .video-main__play-button_text
      animation: rotate-video 6s infinite linear

.video-main__play-button
  width: 97px
  height: 97px
  min-height: 97px
  min-width: 97px
  position: absolute
  top: 0
  left: 0

@keyframes rotate-video
  0%
    transform: rotate(0)
  100%
    transform: rotate(360deg)

@include mixin.tablet
  .video-main
    width: 200px
    height: 200px

@include mixin.mobile-mini
  .video-main
    width: 210px
    height: 210px
</style>
