<script setup lang="ts">
import { ref } from 'vue'
import Input from '@/components/elements/input.vue'
import Button from '@/components/elements/button.vue'
import { useProjectModalStore } from '@/store/header/projectModal.ts'

const projectModalStore = useProjectModalStore()

const form = ref({
    name: '',
    phone: '',
    email: '',
    task: ''
})
const wasSubmitted = ref(false)

const handleSubmit = async (e: Event) => {
    e.preventDefault()
    wasSubmitted.value = true

    // Проверка заполненности
    if (!form.value.name.trim() || !form.value.phone.trim() || !form.value.email.trim() || !form.value.task.trim()) return

    // Отправка на сервер
    await fetch('/api/form/submit', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
        },
        body: JSON.stringify(form.value)
    })

    // После успешной отправки
    projectModalStore.setLastStep()
    Object.keys(form.value).forEach(key => form.value[key] = '')
    wasSubmitted.value = false
}
</script>

<template>
    <div class="first-step">
        <h3 class="first-step__title">Давайте обсудим проект</h3>

        <form class="first-step__form" @submit="handleSubmit" :class="{ 'form-submit' : wasSubmitted }">
            <div class="first-step__fields">

                <!-- Имя -->
                <Input
                    v-model="form.name"
                    :required="true"
                    class="first-step__first-input first-step__first-input_autofocus"
                    placeholder="Имя"
                    label="Имя"
                />

                <!-- Телефон -->
                <Input
                    v-model="form.phone"
                    :required="true"
                    :mask="'+7 ### ### ## ##'"
                    class="first-step__input"
                    placeholder="Телефон"
                    label="+7 000 000 00 00"
                    type="tel"
                />

                <!-- E-mail -->
                <Input
                    v-model="form.email"
                    :required="true"
                    class="first-step__input"
                    placeholder="E-mail"
                    label="E-mail"
                    type="email"
                />

                <!-- Задача -->
                <Input
                    v-model="form.task"
                    :required="true"
                    class="first-step__textarea"
                    placeholder="Опишите задачу"
                    label="Опишите задачу"
                    :textarea="true"
                />

            </div>

            <p class="first-step__info">
                Нажимая «Отправить», вы принимаете нашу
                <a class="base-link" href="/">политику конфиденциальности</a>
                и соглашаетесь на
                <a class="base-link" href="/">обработку персональных данных</a>.
            </p>

            <Button
                class="first-step__btn"
                text="Отправить"
                typeButton="primary"
                type="submit"
            />
        </form>
    </div>
</template>


<style lang="sass" scoped>

@use '~/sass/styles/color'
@use '~/sass/styles/mixin'

.first-step
  &__input
    flex: 1

  &__title
    @include mixin.font-styles('Cygre', 34px, 700, 115%)
    @include mixin.tablet
      font-size: 24px

  &__form
    margin-top: 34px

  &__fields
    display: flex
    flex-wrap: wrap
    gap: 20px
    @include mixin.tablet
      flex-wrap: nowrap
      flex-direction: column

  &__first-input
    width: 100%

  &__textarea
    width: 100%
    height: 171px

  &__info
    @include mixin.font-styles('Manrope', 14px, 500, normal)
    color: color.$secondary-text-grey
    margin-top: 12px

    .base-link
      color: color.$secondary-text-grey
      @include mixin.font-styles('Manrope', 14px, 500, normal)

  &__btn
    margin-top: 30px
    padding: 16px 30px

.first-step__info .base-link
  @include mixin.hover
    color: color.$blue
</style>
