<script setup>
import { DRACOLoader } from 'three/examples/jsm/loaders/DRACOLoader'
import * as THREE from 'three'
import {GLTFLoader} from 'three/examples/jsm/loaders/GLTFLoader'
import {onMounted, ref, nextTick, onBeforeUnmount} from 'vue'

const canvasRef = ref()
let renderer, camera, scene, modelGroup
const clock = new THREE.Clock()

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
  scene.add(new THREE.HemisphereLight(0x8FFFD1, 0x8FFFD1, 20))

  const dirLight = new THREE.DirectionalLight(0xffffff, 50)
  dirLight.position.set(2, 4, 5)
  scene.add(dirLight)

  // Группа модели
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

  const t = clock.getElapsedTime()
  const speed = 0.01 + 0.002 * Math.sin(t * 2)

  if (modelGroup) {
    // Вращение по наклонной оси
    modelGroup.rotation.x += speed * 0.5
    modelGroup.rotation.y += speed
    modelGroup.rotation.z += speed * 0.3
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
  <div class="three-container-main">
    <canvas ref="canvasRef"/>
  </div>
</template>


<style lang="sass">
@use '@/styles/mixin'

.three-container-main
  width: 500px
  height: 500px
  position: relative
  overflow: hidden

.three-container-main canvas
  display: block
  width: 100%
  height: 100%
@include mixin.tablet
  .three-container-main
    display: none
</style>
