<script setup>
import {DRACOLoader} from 'three/examples/jsm/loaders/DRACOLoader'
import * as THREE from 'three'
import {GLTFLoader} from 'three/examples/jsm/loaders/GLTFLoader'
import {nextTick, onBeforeUnmount, onMounted, ref} from 'vue'

const canvasRef = ref()
let renderer, camera, scene, modelGroup

const init = () => {
  scene = new THREE.Scene()

  camera = new THREE.PerspectiveCamera(
      45,
      canvasRef.value.clientWidth / canvasRef.value.clientHeight,
      0.1,
      100
  )
  camera.position.set(0, 0, 3)

  renderer = new THREE.WebGLRenderer({
    canvas: canvasRef.value,
    antialias: true,
    alpha: true,
  })
  renderer.setPixelRatio(window.devicePixelRatio)
  renderer.setSize(canvasRef.value.clientWidth, canvasRef.value.clientHeight)

  // 💡 Свет
  scene.add(new THREE.HemisphereLight(0xffffff, 0x444444, 40))

  const dirLight = new THREE.DirectionalLight(0xffffff, 80)
  dirLight.position.set(2, 4, 5)
  scene.add(dirLight)

  // Модель
  modelGroup = new THREE.Group()
  scene.add(modelGroup)

  const loader = new GLTFLoader()
  const dracoLoader = new DRACOLoader()
  dracoLoader.setDecoderPath('https://www.gstatic.com/draco/v1/decoders/')
  loader.setDRACOLoader(dracoLoader)
  loader.load(
      new URL('/src/assets/model/first-draco.glb', import.meta.url).href,
      (gltf) => {
        const model = gltf.scene

        // Центрируем
        const box = new THREE.Box3().setFromObject(model)
        const center = box.getCenter(new THREE.Vector3())
        model.position.sub(center)

        // Масштаб под контейнер
        const size = box.getSize(new THREE.Vector3())
        const maxDim = Math.max(size.x, size.y, size.z)
        const scale = 2 / maxDim
        model.scale.setScalar(scale)

        modelGroup.add(model)
      },
      undefined,
      (error) => console.error('Ошибка загрузки модели:', error)
  )
}

const animate = () => {
  requestAnimationFrame(animate)
  if (modelGroup) {
    modelGroup.rotation.y += 0.02
  }
  renderer.render(scene, camera)
}


const resize = () => {
  if (!canvasRef.value) return
  const width = canvasRef.value.clientWidth
  const height = canvasRef.value.clientHeight
  renderer.setSize(width, height)
  camera.aspect = width / height
  camera.updateProjectionMatrix()
}

onMounted(async () => {
  await nextTick()
  init()
  animate()
  window.addEventListener('resize', resize)
  resize()
})

onBeforeUnmount(() => {
  window.removeEventListener('resize', resize)
})
</script>

<template>
  <div class="three-container-footer">
    <canvas ref="canvasRef"/>
  </div>
</template>

<style lang="sass">
@use '@/styles/mixin'

.three-container-footer
  width: 100%
  height: 100%
  position: relative
  overflow: hidden
  transform: rotate(-60deg)

.three-container-footer canvas
  display: block
  width: 100% !important
  height: 100% !important

@include mixin.tablet
  .three-container-footer
    transform: scale(0.8)

@include mixin.mobile-mini
  .three-container-footer
    display: none
</style>
