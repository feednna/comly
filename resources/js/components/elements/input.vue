<script setup lang="ts">

import { ref, onMounted } from 'vue'

const {
  id,
  placeholder,
  textarea,
  type,
  error,
  required,
  mask,
  transparent
} = defineProps(['placeholder', 'type', 'error', 'required', 'textarea', 'id', 'mask', 'transparent', 'label'])

const modelValue = defineModel()
const top = ref(false)
const handleInput = (event) => {
  modelValue.value = event.target.value
};

const inputElement = ref(null);

defineExpose({
  inputRef: inputElement
});

</script>

<template>
  <div class="input-container" v-if="mask">
    <textarea
      v-if="textarea"
      ref="inputElement"
      :id="id"
      :type="type"
      :class="['input', transparent && 'input_transparent', error && 'error']"
      :required="required"
      v-mask="mask"
      @input="handleInput"
      :value="modelValue"
      :placeholder="placeholder"
    ></textarea>
    <input
      v-else
      ref="inputElement"
      :id="id"
      :type="type"
      v-mask="mask"
      :class="['input', transparent && 'input_transparent', error && 'error']"
      :required="required"
      @input="handleInput"
      :value="modelValue"
      :placeholder="placeholder"
    >
    <label :class="['floating-label', modelValue && 'top']" :for="id">{{ label }}</label>
  </div>
  <div class="input-container" v-else>
    <textarea
      v-if="textarea"
      ref="inputElement"
      :id="id"
      :type="type"
      :class="['input', transparent && 'input_transparent', error && 'error']"
      :required="required"
      @input="handleInput"
      :value="modelValue"
      :placeholder="placeholder"
    ></textarea>
    <input
      v-else
      :id="id"
      ref="inputElement"
      :type="type"
      :class="['input', transparent && 'input_transparent', error && 'error']"
      :required="required"
      @input="handleInput"
      :value="modelValue"
      :placeholder="placeholder"
    >
    <label :class="['floating-label', modelValue && 'top']" :for="id">{{ label }}</label>
  </div>
</template>

<style lang="sass" scoped>

@use '~/sass/styles/color'
@use '~/sass/styles/mixin'

.input-container
  position: relative
  padding-top: 4px
  height: 50px
  box-sizing: border-box
  margin-top: -4px
  textarea
    resize: none

.floating-label
  position: absolute
  pointer-events: none
  left: 18px
  top: 16px
  transition: 0.35s ease all
  color: color.$secondary-text-grey
  height: fit-content
  opacity: 0
  @include mixin.font-styles('Manrope', 16px, 400, normal)
  &.top
    top: -4px
    bottom: 10px
    left: 10px
    opacity: 1
    color: color.$blue
    padding: 0 4px
    background: color.$white
    @include mixin.font-styles('Manrope', 12px, 400, normal)

.input
  padding: 12px 16px
  width: 100%
  height: 100%
  font-size: 16px
  box-sizing: border-box
  border-radius: 2px
  outline: none
  @include mixin.font-styles('Manrope', 16px, 400, normal)
  color: color.$dark
  transition: 0.35s
  border: 1px solid color.$secondary-colors-grey
  &_transparent
    background-color: transparent
  &::placeholder
    color: color.$secondary-text-grey
  &:focus
    border: 1px solid color.$blue
  &.error
    border: 1px solid color.$error
.form-submit .input:invalid
  border: 1px solid color.$error

</style>
