<script setup lang="ts">
import Item from "@/components/header/mobileMenu/item.vue"

import { useBurgerMenuStore } from '@/store/header/burgerMenu.ts'

const burgerMenuStore = useBurgerMenuStore()

const onNavigate = () => {
  document.body.classList.remove('scroll-disabled')
  burgerMenuStore.toggleMenu(false)
}

interface MobMenuItem {
    title: string
    link: string
}
const menuDataFirst: MobMenuItem[] = [
  {
    title: 'О компании',
    link: '/about'
  },
  {
    title: 'Услуги',
    link: '/services'
  },
  {
    title: 'Партнерам',
    link: '/partners'
  },
  {
    title: 'Кейсы',
    link: '/cases'
  },
  {
    title: 'Контакты',
    link: '/contact'
  },
]

const menuDataSecond = [
  {
    title: 'Все услуги',
    link: '/services'
  },
  {
    title: 'Разработка сайтов и B2B кабинетов',
    link: '/b2b'
  },
  {
    title: 'Настройка Битрикс 24',
    link: '/bitrix'
  },
  {
    title: 'Техподдержка',
    link: '/technical-support'
  },
  {
    title: 'Интеграции (Скоро)',
    link: '/',
    disabled: true
  },
]

</script>

<template>
  <div class="mobile-menu">
    <div class="mobile-menu__block">
      <Item
        v-for="(item, index) in menuDataFirst"
        :title="item.title"
        :link="item.link"
        :disabled="item?.disabled"
        @click="onNavigate"
      />
    </div>
    <div class="mobile-menu__divider"></div>
    <div class="mobile-menu__block">
      <Item
        v-for="(item, index) in menuDataSecond"
        :title="item.title"
        :link="item.link"
        :disabled="item?.disabled"
        @click="onNavigate"
      />
    </div>
  </div>
</template>

<style lang="sass" scoped>

@use '~/sass/styles/color'
@use '~/sass/styles/mixin'

.mobile-menu__divider
  background-color: color.$secondary-colors-grey
  height: 1px

.mobile-menu__block
  display: flex
  flex-direction: column
  gap: 18px

.mobile-menu
  display: flex
  flex-direction: column
  gap: 24px

</style>
