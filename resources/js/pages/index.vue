<script setup lang="ts">
import AppLayout from '@/components/layouts/AppLayout.vue'
defineOptions({ layout: AppLayout })

import Layout from "@/components/content/pages/layout.vue";
import Cases from '@/components/main/cases/index.vue'
import ClientSlider from '@/components/main/clients.vue'
import Form from "@/components/elements/form.vue";
import Second from '@/components/main/second.vue'
import First from "@/components/main/first/index.vue";
import Service from "@/components/main/service.vue";
import News from "@/components/main/news.vue";

const props = defineProps<{
    groupTag: {
        second: any;
        cases: any;
        services: any;
        news: any;
        clients: any;
    };
}>();

</script>

<template>
  <Layout>
    <First/>
    <Second :group-tag="{ second: props.groupTag.second }" />
    <Cases :data="props.groupTag.cases" />
    <Service :data="props.groupTag.services" />
    <News :data="props.groupTag.news" />
    <ClientSlider :data="props.groupTag.clients" />
    <Form/>
  </Layout>
</template>

<style lang="sass">
@use '~/sass/styles/mixin'

.main-page-button.button
  @include mixin.font-styles('Manrope', 12px, 400, normal)
  letter-spacing: 0.6px
  padding: 14px 28px
</style>
