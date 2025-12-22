<script setup>
import {computed, onMounted, onUnmounted, reactive, ref} from "vue";

const props = defineProps(
 ['mouse']
);

const imageWrapper = ref(null);

const state = reactive({
  rotate: 0,
  scrollY: 0,
  tx: 0,
  ty: 0,
  targetTx: 0,
  targetTy: 0,
});

let animationFrameId = null;

const MAX_SHIFT = 50
const SENS = 0.5
const LERP = 0.08

const styleObject = computed(() => {
  const translateY = state.scrollY * -0.1;
  return {
    transform: `
      translate3d(${state.tx}px, ${translateY + state.ty}px, 0)
      rotate(${state.rotate}deg)
    `,
    transformOrigin: "center",
    willChange: "transform",
  };
});

const clamp = (v, min, max) => Math.min(max, Math.max(min, v));
const lerp = (a, b, t) => a + (b - a) * t;

const onMouseMove = (e) => {
  if (!props.mouse) return;
  const cx = window.innerWidth / 2;
  const cy = window.innerHeight / 2;
  const dx = (e.clientX - cx) * SENS;
  const dy = (e.clientY - cy) * SENS;

  state.targetTx = clamp(dx, -MAX_SHIFT, MAX_SHIFT);
  state.targetTy = clamp(dy, -MAX_SHIFT, MAX_SHIFT);
};

const onMouseLeaveWindow = () => {
  if (!props.mouse) return;
  state.targetTx = 0;
  state.targetTy = 0;
};

const onScroll = () => {
  state.scrollY = window.scrollY;
};

const animate = () => {
  state.rotate += 0.1;

  if (props.mouse) {
    state.tx = lerp(state.tx, state.targetTx, LERP);
    state.ty = lerp(state.ty, state.targetTy, LERP);
  } else {
    state.tx = lerp(state.tx, 0, LERP);
    state.ty = lerp(state.ty, 0, LERP);
  }

  animationFrameId = requestAnimationFrame(animate);
};

onMounted(() => {
  window.addEventListener("mousemove", onMouseMove, {passive: true});
  window.addEventListener("mouseleave", onMouseLeaveWindow);
  window.addEventListener("blur", onMouseLeaveWindow);
  window.addEventListener("scroll", onScroll, {passive: true});
  animate();
});

onUnmounted(() => {
  window.removeEventListener("mousemove", onMouseMove);
  window.removeEventListener("mouseleave", onMouseLeaveWindow);
  window.removeEventListener("blur", onMouseLeaveWindow);
  window.removeEventListener("scroll", onScroll);
  cancelAnimationFrame(animationFrameId);
});
</script>

<template>
  <div ref="imageWrapper" :style="styleObject" class="animation-image">
    <slot></slot>
  </div>
</template>

<style lang="sass">
.animation-image
  will-change: transform
  backface-visibility: hidden
  transform-style: preserve-3d
</style>
