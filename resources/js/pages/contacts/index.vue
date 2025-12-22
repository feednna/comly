<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { usePage } from '@inertiajs/vue3'
import AppLayout from '@/components/layouts/AppLayout.vue'
defineOptions({ layout: AppLayout })

import Input from "@/components/elements/input.vue";
import Button from "@/components/elements/button.vue";
import Tag from "@/components/elements/tag.vue";
import Layout from "@/components/content/pages/layout.vue";
import Map from "@/components/elements/map.vue";
import AnimImage from '@/components/animation/image.vue'
import AnimText from '@/components/animation/text.vue'
import abstraction from '~/assets/images/abstraction.png'
import { useProjectModalStore } from '@/store/header/projectModal.ts'


const projectModalStore = useProjectModalStore()
const visibleSub = ref(false)
const wasSubmitted = ref(false)

const props = defineProps<{
    contact: {
        email: string;
        phone: string;
        address: string;
        whatsapp: string;
        telegram: string;
        company_name: string;
        inn: string;
        account: string;
    };
}>()

// Единый объект формы
const form = ref({
    name: '',
    phone: '',
    email: '',
    task: ''
})

onMounted(() => {
    setTimeout(() => visibleSub.value = true, 500)
})

const handleSubmit = async (e: Event) => {
    e.preventDefault()
    wasSubmitted.value = true

    if (!form.value.name.trim() || !form.value.phone.trim() || !form.value.email.trim() || !form.value.task.trim()) return

    await fetch('/api/form/submit', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
        },
        body: JSON.stringify(form.value)
    })

    projectModalStore.setLastStep()
    Object.keys(form.value).forEach(key => form.value[key] = '')
    wasSubmitted.value = false
}
</script>


<template>
  <Layout :title="['Контакты']" :topLarge="true" class="contacts">
    <div class="contacts__container page-fit-block">
      <div class="contacts__head">
        <div class="contacts__head-contact-us">
          <h2 class="contacts__head-contact-us-title">
            <AnimText :isVisible="visibleSub" :lines="['Свяжитесь', 'с нами']"/>
          </h2>
          <i></i>
          <i class="second"></i>
        </div>
        <address class="contacts__head-contact">
          <div class="contacts__head-contact-block">
            <p class="contacts__head-contact-block-label"><b>mail</b></p>
            <a class="contacts__head-contact-block_link contacts__head-contact-block-anim base-link"
               :href="'mailto:' + contact.email">{{ contact.email }}</a>
          </div>
          <div class="contacts__head-contact-block">
            <p class="contacts__head-contact-block-label"><b>телефон</b></p>
            <a class="contacts__head-contact-block_link contacts__head-contact-block-anim base-link"
               :href="'tel:' + contact.phone">{{ contact.phone }}</a>
          </div>
          <div class="contacts__head-contact-block">
            <p class="contacts__head-contact-block-label"><b>адрес</b></p>
            <p class="contacts__head-contact-block-label contacts__head-contact-block-anim">{{ contact.address }}</p>
          </div>
          <div class="contacts__head-contact-tags">
            <Tag :link="contact.whatsapp" text="WhatsApp"/>
            <Tag :link="contact.telegram" text="Telegram"/>
          </div>
        </address>
      </div>
    </div>
    <Map class="contacts__map"/>
    <div class="contacts__container page-fit-block">
      <div class="contacts__details">
        <div class="contacts__details-card">
          <p class="contacts__details-card-text"><b>Наименование юр. лица</b></p>
          <p class="contacts__details-card-text">{{ contact.company_name }}</p>
        </div>
        <div class="contacts__details-card">
          <p class="contacts__details-card-text"><b>ИНН</b></p>
          <p class="contacts__details-card-text">{{ contact.inn }}</p>
        </div>
        <div class="contacts__details-card">
          <p class="contacts__details-card-text"><b>Расчётный счет</b></p>
          <p class="contacts__details-card-text">{{ contact.account }}</p>
        </div>
      </div>
      <div class="contacts__description">
        <p class="contacts__description-text">Проконсультируем и предложим оптимальный путь сотрудничества</p>
        <h2 class="contacts__description-title">Обсудим ваши задачи и найдём идеальное IT-решение</h2>
      </div>
        <form class="contacts__form" @submit="handleSubmit" :class="{ 'form-submit': wasSubmitted }">
            <AnimImage class="contacts__form-img">
                <img alt="Абстракция" :src="abstraction">
            </AnimImage>
            <div class="contacts__form-fields">
                <Input v-model="form.name" :required="true" class="contacts__form-first-input" placeholder="Имя" label="Имя"/>
                <Input v-model="form.phone" :mask="'+7 ### ### ## ##'" :required="true" class="contacts__form-input" placeholder="Телефон" label="+7 000 000 00 00" type="tel"/>
                <Input v-model="form.email" :required="true" class="contacts__form-input" placeholder="E-mail" type="email" label="E-mail"/>
                <Input v-model="form.task" :required="true" :textarea="true" class="contacts__form-textarea" placeholder="Опишите задачу" label="Опишите задачу"/>
            </div>
            <p class="contacts__form-info">
                Нажимая «Отправить», вы принимаете нашу <a href="/public">политику конфиденциальности</a> и соглашаетесь на <a href="/public">обработку персональных данных</a>.
            </p>
            <Button class="contacts__form-btn" text="Отправить" type="submit" typeButton="primary"/>
        </form>
        <!--      <Project/>-->
    </div>
  </Layout>
</template>

<style lang="sass" scoped>
@use '~/sass/styles/color'
@use '~/sass/styles/mixin'

.contacts
  gap: 50px
  overflow: hidden
  width: auto
  max-width: none

.contacts__head-contact-us-title
  color: color.$dark
  text-transform: uppercase
  @include mixin.resetText
  @include mixin.font-styles('Cygre', 54px, 700, 98%)

.contacts__container
  display: flex
  flex-direction: column
  gap: 80px

.contacts__head
  display: flex
  justify-content: space-between

.contacts__head-contact-us
  width: 388px
  height: 155px
  position: relative

  i
    width: 20px
    height: 20px
    position: absolute
    left: 0
    bottom: 0
    border-radius: 100%
    background-color: color.$green

    &.second
      width: 30px
      height: 30px
      right: -8px
      left: auto
      top: 52px

.contacts__head-contact
  font-style: normal
  display: flex
  flex-direction: column
  gap: 14px
  width: 482px

.contacts__head-contact-block
  display: flex
  gap: 30px
  align-items: center

.contacts__head-contact-block-label
  color: color.$dark
  @include mixin.resetText
  @include mixin.font-styles('Manrope', 20px, 400, normal)

  b
    width: 100px
    display: block
    @include mixin.font-styles('Manrope', 20px, 700, normal)

.contacts__head-contact-block_link
  @include mixin.font-styles('Manrope', 20px, 400, normal)
  color: color.$dark
  text-decoration: underline

.contacts__head-contact-tags
  margin-top: 6px
  display: flex
  gap: 6px

.contacts__map
  width: 100%
  height: 506px
  object-fit: cover

.contacts__details
  display: flex
  margin-top: 30px

.contacts__details-card
  display: flex
  padding: 25px
  flex-direction: column
  align-items: center
  gap: 11px
  flex: 1 0 0
  border: 1px solid color.$dark

  &:not(:first-child)
    border-left: none

.contacts__details-card-text
  @include mixin.font-styles('Manrope', 20px, 400, normal)

  b
    @include mixin.font-styles('Manrope', 20px, 700, normal)


.contacts__description
  display: flex
  width: 718px
  flex-direction: column
  align-items: center
  justify-content: center
  gap: 6px
  align-self: center

.contacts__description-text
  color: color.$dark
  @include mixin.resetText
  @include mixin.font-styles('Manrope', 18px, 400, normal)

.contacts__description-title
  color: color.$dark
  @include mixin.resetText
  @include mixin.font-styles('Cygre', 54px, 700, 110%)
  text-transform: uppercase
  text-align: center

.contacts__form
  display: flex
  width: 552px
  flex-direction: column
  align-items: center
  gap: 12px
  align-self: center
  position: relative
  margin-top: -30px

.contacts__form-fields
  display: flex
  gap: 20px
  width: 100%
  flex-wrap: wrap

  .input-container
    background: rgba(255, 255, 255, 0.90)
    backdrop-filter: blur(2px)

.contacts__form-first-input
  padding-top: 0
  width: 100%

.contacts__form-input
  padding-top: 0
  flex: 1

.contacts__form-textarea
  padding-top: 0
  height: 171px
  width: 100%

.contacts__form-info
  @include mixin.resetText
  @include mixin.font-styles('Manrope', 14px, 500, normal)
  color: color.$secondary-text-grey

  a
    @include mixin.font-styles('Manrope', 14px, 500, normal)
    color: color.$secondary-text-grey
    @include mixin.transition
    text-decoration: underline
    @include mixin.hover
      color: color.$blue

.contacts__form-btn
  margin-top: 18px
  width: 100%

.contacts__form-img
  width: 500px
  height: 406px
  position: absolute
  top: 8px
  right: -414px
  object-fit: cover

.contacts__head-contact-block-anim
  transform: translateX(200px)
  opacity: 0

.contacts__head-contact-block:nth-child(1) .contacts__head-contact-block-anim
  animation: show-contact 1s ease-out forwards

.contacts__head-contact-block:nth-child(2) .contacts__head-contact-block-anim
  animation: show-contact 1s ease-out forwards 0.5s

.contacts__head-contact-block:nth-child(3) .contacts__head-contact-block-anim
  animation: show-contact 1s ease-out forwards 1s

@keyframes show-contact
  0%
    opacity: 0
    transform: translateX(200px)
  100%
    opacity: 1
    transform: translateX(0)


@include mixin.tablet
  .contacts__head-contact-us
    display: none
  .contacts__container
    width: 100%

  .contacts__details
    flex-direction: column
  .contacts__details-card
    border-left: 1px solid color.$dark !important

    &:not(:first-child)
      border-top: none
  .contacts__description
    width: 100%
    align-items: flex-start

  .contacts__description-title
    text-align: left
    @include mixin.font-styles('Cygre', 36px, 700, 98%)
    text-transform: none
  .contacts__title
    margin-bottom: -20px
  .contacts__form-fields
    flex-direction: column
  .contacts__details-card-text
    font-size: 18px

    b
      font-size: 18px
  .contacts__form
    width: 100%
    max-width: 552px
  .contacts__form-img
    display: none
  .contacts__head-contact-block-label, .contacts__head-contact-block_link
    font-size: 16px

    b
      font-size: 16px

  .contacts__head
    margin-top: -20px
  .contacts__map
    height: 200px
    width: auto
    padding: 0 40px
  .contacts__head-contact-tags
    .tag
      flex: 1

@include mixin.mobile-mini
  .contacts__map
    padding: 0 10px
</style>
