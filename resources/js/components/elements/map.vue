<script setup lang="ts">
import {YandexMap, YandexMapDefaultFeaturesLayer, YandexMapDefaultSchemeLayer, YandexMapMarker,} from 'vue-yandex-maps';
import MarkerIcon from '~/assets/icons/location-map.svg'
import {onMounted, ref, shallowRef} from "vue";
import Custom from '~/assets/customization.json'
const map = shallowRef(null)
const coordinates = [53.196920, 56.868472]
const toogle = ref(false)
const defaultMapBehaviors = ref(['drag', 'scrollZoom', 'pinchZoom', 'dblClick'])
onMounted(() => {
})

</script>

<template>
  <div>
    <yandex-map
        v-model="map"
        :settings="{
            location: {
              center: coordinates,
               zoom: toogle ? 19 : 16,
              duration: 1500,

            },
          behaviors: defaultMapBehaviors,
          }"
        cursor-grab
        height="100%"
        width="100%"
    >
      <yandex-map-default-scheme-layer :settings="{
        customization: Custom
      }"/>
      <yandex-map-default-features-layer/>
      <yandex-map-marker
          :settings="{coordinates: [53.196920, 56.868472]}"
          @click="() => toogle = !toogle">
        <MarkerIcon class="map-marker"/>
      </yandex-map-marker>
    </yandex-map>
  </div>
</template>

<style lang="sass">
.map-marker
  cursor: pointer

//.ymaps3x0--main-engine-container canvas
//  filter: grayscale(1) !important
</style>
