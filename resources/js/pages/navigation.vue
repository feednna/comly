<script setup type="ts">
import { Link } from '@inertiajs/vue3'

</script>

<template>
  <nav class="menu page-fit-block">
    <ul>
      <li><Link class="footer__nav-item" href="/">Главная</Link></li>
      <li><Link class="footer__nav-item" href="/about/about">О компании</Link></li>
      <li><Link class="footer__nav-item" href="/policy/policy">Политика</Link></li>
      <li><Link class="footer__nav-item" href="/technical-support">Техническая поддержка</Link></li>
      <li><Link class="footer__nav-item" href="/b2b">Разработка сайтов и B2B кабинетов</Link></li>
      <li><Link class="footer__nav-item" href="/contact/contact">Контакты</Link></li>
      <li><Link class="footer__nav-item" href="/services">Услуги</Link></li>
      <li><Link class="footer__nav-item" href="/cases">Кейсы</Link></li>
      <li><Link class="footer__nav-item" href="/blog/blog">Блог</Link></li>
      <li><Link class="footer__nav-item" href="/bitrix">Внедрение Битрикс24</Link></li>
      <li><Link class="footer__nav-item" href="/cases/case-detail">Деталка кейса</Link></li>
      <li><Link class="footer__nav-item" href="/partners/partners">Партнерам</Link></li>
      <li><Link class="footer__nav-item" href="/error">Ошибка 500</Link></li>
      <li><Link class="footer__nav-item" href="/errr">Ошибка 404</Link></li>
    </ul>
  </nav>
</template>

<style scoped lang="sass">
@use '~/sass/styles/mixin'
@use '~/sass/styles/color'
.menu ul
  outline: 1px solid color.$blue
  border-radius: 10px
  list-style: none
  display: grid
  grid-template-columns: 1fr 1fr
  margin: 50px auto
  @include mixin.tablet
    grid-template-columns: 1fr
.footer__nav-item
  height: 46px
  @include mixin.resetText
  @include mixin.transition
  @include mixin.font-styles('Manrope', 16px, 500, normal)
  display: flex
  align-items: center
  color: color.$dark
  @include mixin.hover
    color: color.$blue
  &.disabled
    color: color.$secondary-colors-grey
    pointer-events: none
  @include mixin.mobile-mini
    height: 44px
</style>
