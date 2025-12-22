<script setup lang="ts">
import {Swiper, SwiperSlide} from 'swiper/vue';
import {FreeMode, Scrollbar} from 'swiper/modules';
import 'swiper/css/scrollbar';
import 'swiper/css';
import {computed, nextTick, onMounted, onUpdated, ref, watch, watchEffect} from "vue";
import Tag from '@/components/elements/tag.vue'
import GroupTagMobile from '@/components/elements/groupTagMobile.vue'
import { router, usePage } from '@inertiajs/vue3'

const page = usePage()
const props = defineProps(['data', 'multiple', 'link'])
const multipleSwipers = ref([]);
const swiper = ref(null)
const dataRef = ref(props.data)
const onMultipleSwiper = (instance, idx) => {
  multipleSwipers.value[idx] = instance
}

const onSwiper = (instance) => {
  multipleSwipers.value[0] = instance
}

const visible = defineModel('visible')

const onChangeVisible = (value) => {
  visible.value = value
}

const routerQuery = computed(() => {
    const query: Record<string, string[]> = {}
    for (let key in page.url.split('?')[1]?.split('&') || []) {
        query[key] = page.props.value?.[key]?.split(',') || []
    }
    return query
})

const onMultipleTags = (currentTag, groupType, groupIndex) => {
  currentTag.active = !currentTag.active
  let currentTags
  if (route.query?.[groupType]) {
    currentTags = route.query?.[groupType].split(',')
  } else {
    currentTags = []
  }
  const existTag = currentTags.indexOf(currentTag.link)
  existTag === -1 ? currentTags.push(currentTag.link) : currentTags.splice(existTag, 1)
  const query = {
    ...route.query,
    [groupType]: currentTags
  }
  if (currentTags.length > 0) {
    const tags = currentTags.filter(item => item !== 'all')
    query[groupType] = tags.join(',');
  } else {
    delete query[groupType];
    query[groupType] = 'all'
  }
  router.push({query});
  multipleSwipers.value[groupIndex]?.update()
}

const onTags = async (currentTag) => {
  currentTag.active = !currentTag.active
  await nextTick()
  setTimeout(() => {
    multipleSwipers.value.forEach(s => s?.update())
  }, 450)
}

watch(() => props.data, async () => {
  await nextTick()
  setTimeout(() => {
    multipleSwipers.value.forEach(s => s?.update())
  }, 450)
}, { deep: true })

</script>

<template>
  <div class="group-tag ">
    <div :class="['group-tag__container page-fit-block', multiple && 'multiple']">
      <template v-if="multiple">
        <div v-for="(tags, groupIndex) in dataRef" class="group-tag__line">
          <p class="group-tag__title">{{ tags.title }}</p>
          <Swiper
              :freeMode="true"
              :modules="[Scrollbar, FreeMode]"
              :scrollbar="{
              hide: false,
              horizontalClass: 'group-tag__scroll',
              dragClass: 'group-tag__scroll-drag',
              draggable: true,
              snapOnRelease: true,
              dragSize: 'auto',
            }"
              :slidesPerView="'auto'"
              :spaceBetween="6"
              class="group-tag__swiper"
              @swiper="s => onMultipleSwiper(s, groupIndex)"
              @init="swiper => swiper.update()"
          >
            <SwiperSlide v-for="(tag, tagIndex) in tags.tags" class="group-tag__swiper-slide">
              <Tag
                  :active="tag.active"
                  :closeIcon="true"
                  :text="tag.name"
                  @click="onMultipleTags(tag, tags.type, groupIndex)"
              />
            </SwiperSlide>
          </Swiper>
        </div>
      </template>
      <template v-else>
        <Swiper
            :freeMode="true"
            :modules="[Scrollbar]"
            :slidesPerView="'auto'"
            :spaceBetween="6"
            class="group-tag__swiper"
            @swiper="onSwiper"
            :observeParents="true"
            :observer="true"
            :observe-slide-children="true"
            @init="swiper => swiper.update()"
        >
          <SwiperSlide v-for="(tag, tagIndex) in dataRef" class="group-tag__swiper-slide">
            <Tag
                :active="tag.active"
                :closeIcon="!link"
                :link="link ? tag.link : false"
                :text="tag.name"
                @click="onTags(tag) && !link"
            />
          </SwiperSlide>
        </Swiper>
      </template>
    </div>
    <GroupTagMobile v-if="multiple" :data="data" :visible="visible" @onChangeVisible="onChangeVisible"/>
  </div>
</template>

<style lang="sass">

@use '~/sass/styles/mixin'
@use '~/sass/styles/color'

.group-tag__container
  display: flex
  flex-direction: column
  gap: 4px
  max-width: 1200px
  overflow: visible

  &.multiple
    .group-tag__swiper
      padding: 0 0 20px 0

    @include mixin.tablet
      display: none

.group-tag__line
  display: flex
  gap: 14px

.group-tag__scroll
  left: 0 !important
  bottom: 0 !important
  background: color.$lightest-grey !important
  border-radius: 4px !important
  width: 100% !important

  &-drag
    background: color.$secondary-colors-grey !important
    border-radius: 4px !important
    height: 100%

.group-tag__title
  @include mixin.resetText
  margin-top: 6.5px
  height: fit-content
  white-space: nowrap
  @include mixin.font-styles('Manrope', 16px, 400, normal)

.group-tag__swiper
  margin: 0
  //flex: 1 0 0
  min-width: 0

  &-slide
    width: fit-content

@include mixin.tablet
  .group-tag__container.page-fit-block
    padding: 0 !important
</style>
