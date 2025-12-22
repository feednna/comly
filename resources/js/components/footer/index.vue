<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3'
import { computed, onMounted, onUnmounted, ref, watch } from 'vue'
import type { Ref } from 'vue'
import MenuItem from './menuItem.vue'
import Logo from '~/assets/icons/logo.svg'

// Типизация для пунктов меню
interface NavItem {
    title: string
    link: string
    disabled?: boolean
}

const leftData = ref<NavItem[]>([]);

onMounted(async () => {
    const res = await fetch('/api/footer-services');
    leftData.value = await res.json();
});

interface MenuItem {
    title: string
    link: string
}

interface FooterContact {
    email: string
    phone: string
}

const footerContacts = ref<FooterContact[]>([]);

onMounted(async () => {
    const res = await fetch('/api/footer-contacts');
    footerContacts.value = await res.json();
});

const menuData = ref<MenuItem[]>([])

onMounted(async () => {
    const res = await fetch('/api/menu')
    menuData.value = await res.json()
})

const logo: Ref<HTMLElement | null> = ref(null)
let observer: IntersectionObserver | null = null
let prevY = 0

const setupObserver = () => {
    if (observer && logo.value) {
        observer.unobserve(logo.value)
        observer.disconnect()
    }

    observer = new IntersectionObserver(
        entries => {
            entries.forEach(entry => {
                if (entry.isIntersecting && entry.boundingClientRect.y < prevY) {
                    entry.target.classList.add('in-view')
                }
                prevY = entry.boundingClientRect.y
            })
        },
        { threshold: 0.9 }
    )

    if (logo.value) {
        observer.observe(logo.value)
    }
}

// Доступ к текущему пути через inertia
const page = usePage()
const currentUrl = computed(() => page.url)

const isHome = computed(() => currentUrl.value === '/')

watch(currentUrl, () => {
    if (logo.value) {
        logo.value.classList.remove('in-view')
        setTimeout(() => setupObserver(), 50)
    }
})

onMounted(() => setupObserver())
onUnmounted(() => {
    if (observer) observer.disconnect()
})
</script>

<template>
    <footer ref="logo" class="footer">
        <div class="container footer__container">
            <div class="footer__bottom">
                <nav class="footer__nav">
                    <div class="footer__nav-left">
                        <MenuItem
                            v-for="item in leftData"
                            :key="item.link"
                            :disabled="item.disabled"
                            :title="item.title"
                            :link="item.link"
                        />
                    </div>
                    <div class="footer__nav-right">
                        <MenuItem
                            v-for="(item, index) in menuData"
                            :title="item.title"
                            :link="item.link"
                        />
                    </div>
                </nav>

                <div class="footer__contacts">
                    <a
                        v-if="footerContacts[0]?.email"
                        class="footer__contacts-mail"
                        :href="`mailto:${footerContacts[0].email}`">
                        {{ footerContacts[0].email }}
                    </a>
                    <a
                        v-if="footerContacts[0]?.phone"
                        class="footer__contacts-phone"
                        :href="`tel:${footerContacts[0].phone}`">
                        {{ footerContacts[0].phone }}
                    </a>

                    <component
                        :is="isHome ? 'div' : Link"
                        :href="!isHome ? '/' : undefined"
                        class="footer__logo"
                    >
                        <Logo />
                    </component>
                </div>

                <div class="footer__divider-block">
                    <div class="footer__divider"></div>
                </div>

                <div class="footer__policy">
                    <MenuItem link="/policy" title="Политика конфиденциальнсти" />
                    <span class="footer__policy-info">© Comly 2025, Все права защищены.</span>
                </div>
            </div>
        </div>

        <div class="footer__bottom-logo-overflow">
            <svg class="footer__bottom-logo" fill="none" height="128" viewBox="0 0 1440 128"
                 width="1440" xmlns="http://www.w3.org/2000/svg">
                <path
                    d="M13.8606 161.049C4.62019 144.694 0 126.511 0 106.5C0 86.4892 4.62019 68.4024 13.8606 52.2398C23.1009 35.8848 35.7102 23.0894 51.6883 13.8537C67.859 4.61788 85.6659 0 105.109 0C126.67 0 146.306 5.86856 164.017 17.6057C181.727 29.1504 195.107 45.0244 204.154 65.2276L166.615 78.7927C161.033 65.9011 152.755 55.7995 141.782 48.4878C130.809 41.1761 118.489 37.5203 104.82 37.5203C85.9547 37.5203 69.9766 44.0623 56.886 57.1463C43.988 70.2304 37.539 86.6816 37.539 106.5C37.539 126.318 43.988 142.77 56.886 155.854C69.9766 168.938 85.9547 175.48 104.82 175.48C118.874 175.48 131.483 171.631 142.648 163.935C153.814 156.046 162.188 145.271 167.771 131.61L205.598 144.886C196.743 165.859 183.267 182.503 165.172 194.817C147.268 206.939 127.248 213 105.109 213C85.6659 213 67.859 208.382 51.6883 199.146C35.7102 189.911 23.1009 177.211 13.8606 161.049Z"
                    fill="#3430E9"/>
                <path
                    d="M262.288 105.923C262.288 126.318 268.737 143.058 281.635 156.142C294.533 169.034 310.319 175.48 328.992 175.48C347.665 175.48 363.451 169.034 376.349 156.142C389.247 143.058 395.696 126.318 395.696 105.923C395.696 85.9119 389.247 69.5569 376.349 56.8577C363.451 43.9661 347.665 37.5203 328.992 37.5203C310.319 37.5203 294.533 43.9661 281.635 56.8577C268.737 69.5569 262.288 85.9119 262.288 105.923ZM224.749 105.923C224.749 85.5271 229.465 67.248 238.898 51.0854C248.331 34.7304 260.94 22.1274 276.726 13.2764C292.512 4.42547 309.934 0 328.992 0C348.05 0 365.472 4.42547 381.258 13.2764C397.043 22.1274 409.653 34.7304 419.086 51.0854C428.518 67.248 433.235 85.5271 433.235 105.923C433.235 121.316 430.444 135.747 424.861 149.215C419.471 162.492 412.059 173.844 402.626 183.272C393.193 192.508 382.124 199.82 369.419 205.207C356.713 210.402 343.238 213 328.992 213C314.746 213 301.271 210.402 288.565 205.207C275.86 199.82 264.791 192.508 255.358 183.272C245.925 173.844 238.417 162.492 232.834 149.215C227.444 135.747 224.749 121.316 224.749 105.923Z"
                    fill="#3430E9"/>
                <path
                    d="M456.361 207.805V5.77235H499.964L563.491 126.703L627.019 5.77235H670.622V207.805H633.372V66.6707L575.908 176.923H551.363L493.611 66.6707V207.805H456.361Z"
                    fill="#3430E9"/>
                <path d="M737.019 170.862H840.973V207.805H699.48V5.77235H737.019V170.862Z" fill="#3430E9"/>
                <path
                    d="M887.18 207.805V142.289L811.813 5.77235H855.993L905.949 96.9756L950.418 5.77235H994.31L924.719 142.289V207.805H887.18Z"
                    fill="#3430E9"/>
                <path
                    d="M1010.66 187.024C1010.66 179.52 1012.97 173.267 1017.59 168.264C1022.4 163.262 1028.37 160.76 1035.49 160.76C1043 160.76 1049.26 163.262 1054.26 168.264C1059.46 173.267 1062.06 179.52 1062.06 187.024C1062.06 194.336 1059.56 200.493 1054.55 205.496C1049.74 210.306 1043.67 212.711 1036.36 212.711C1029.04 212.711 1022.88 210.306 1017.88 205.496C1013.07 200.493 1010.66 194.336 1010.66 187.024Z"
                    fill="#3430E9"/>
                <path
                    d="M1172.72 42.7154H1123.91V100.15H1172.72C1182.53 100.15 1190.71 97.3604 1197.26 91.7805C1204 86.2005 1207.37 79.2737 1207.37 71C1207.37 62.9187 1204.09 56.1843 1197.55 50.7967C1191 45.4092 1182.73 42.7154 1172.72 42.7154ZM1194.08 132.764L1246.64 207.805H1203.32L1153.08 136.516H1123.91V207.805H1086.38V5.77235H1175.6C1196.39 5.77235 1213.43 11.8333 1226.71 23.9553C1240 36.0772 1246.64 52.0474 1246.64 71.8659C1246.64 87.6436 1241.73 101.209 1231.91 112.561C1222.09 123.721 1209.48 130.455 1194.08 132.764Z"
                    fill="#3430E9"/>
                <path
                    d="M1415.74 187.313C1399.57 203.091 1379.55 210.98 1355.68 210.98C1331.81 210.98 1311.79 203.091 1295.62 187.313C1279.45 171.343 1271.36 151.236 1271.36 126.992V5.77235H1308.9V124.106C1308.9 139.499 1313.23 151.621 1321.9 160.472C1330.75 169.13 1342.01 173.459 1355.68 173.459C1369.35 173.459 1380.52 169.13 1389.18 160.472C1398.03 151.621 1402.46 139.499 1402.46 124.106V5.77235H1440V126.992C1440 151.236 1431.91 171.343 1415.74 187.313Z"
                    fill="#3430E9"/>
            </svg>
        </div>
    </footer>
</template>

<style lang="sass" scoped>

@use '~/sass/styles/color'
@use '~/sass/styles/mixin'

.footer
  display: flex
  flex-direction: column

.footer__container
  display: flex
  flex-direction: column
  gap: 80px
  @include mixin.tablet
    gap: 78px

.footer__bottom
  display: flex
  flex-wrap: wrap

.footer__divider-block
  width: 100%

.footer__divider
  width: 0
  height: 1px
  margin: 30px 0
  background-color: color.$dark
  @include mixin.transitionLong
  @include mixin.tablet
    margin: 30px 0 40px 0
  @include mixin.mobile-mini
    margin: 20px 0

.footer__logo
  margin-top: auto
  @include mixin.tablet
    display: none

.footer__policy
  width: 100%
  display: flex
  justify-content: space-between
  @include mixin.mobile-mini
    flex-direction: column
    gap: 20px

.footer__nav
  max-width: 585px
  flex: 1
  display: flex
  gap: 30px
  @include mixin.tablet
    max-width: 664px
    justify-content: flex-start
  @include mixin.mobile-mini
    max-width: 100%
    flex-direction: column
    gap: 0

.footer__nav-left
  flex: 1
  max-width: 380px
  @include mixin.tablet
    max-width: 317px

.footer__nav-left, .footer__nav-right
  display: flex
  flex-direction: column

.footer__contacts
  margin-left: auto
  display: flex
  flex-direction: column
  gap: 2px
  align-items: flex-end
  padding-left: 60px
  @include mixin.tablet
    padding-left: 0
    margin: 40px 0 0 0
    width: 100%
    align-items: flex-start
  @include mixin.mobile-mini
    margin: 30px 0 0 0

.footer__contacts-phone, .footer__contacts-mail
  @include mixin.resetText
  @include mixin.font-styles('Cygre', 54px, 700, 110%)
  text-transform: uppercase
  @include mixin.tablet
    @include mixin.font-styles('Cygre', 40px, 700, 110%)
  @include mixin.mobile-mini
    @include mixin.font-styles('Cygre', 36px, 700, 98%)

.footer__contacts-phone
  color: color.$dark

.footer__contacts-mail
  color: color.$blue

.footer__policy-link, .footer__policy-info
  @include mixin.resetText
  @include mixin.font-styles('Manrope', 16px, 500, normal)

.footer__policy-info
  color: color.$secondary-text-grey

.footer__bottom-logo-overflow
  overflow: hidden
  display: flex
  flex-direction: column
  justify-content: flex-end

.footer__bottom-logo
  margin: 30px auto 0 auto
  //width: 1440px
  width: 100%
  transform: translateY(100%)
  @include mixin.transition

.footer.in-view
  .footer__bottom-logo
    transform: translateY(0)

  .footer__divider
    width: 100%

@media (max-width: 1459px)
  .footer__bottom-logo
    //width: 744px
    height: auto
    margin: 40px auto 0 auto

@media (max-width: 763px)
  .footer__bottom-logo
    //width: 320px
    height: auto
    margin: 20px auto 0 auto

@include mixin.mobile-mini
  .footer__contacts-mail
    text-transform: none

</style>

