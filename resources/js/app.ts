import '../sass/app.sass';

import { createInertiaApp } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import type { DefineComponent, Directive } from 'vue';
import { createApp, h } from 'vue';

import { createPinia } from 'pinia';
import { mask } from 'vue-the-mask';
import { createYmaps } from 'vue-yandex-maps';

const appName = import.meta.env.VITE_APP_NAME || 'Laravel';

createInertiaApp({
    title: (title) => (title ? `${title} - ${appName}` : appName),
    resolve: (name) =>
        resolvePageComponent(`./pages/${name}.vue`, import.meta.glob<DefineComponent>('./pages/**/*.vue')),
    setup({ el, App, props, plugin }) {
        const app = createApp({ render: () => h(App, props) });
        app.use(plugin);
        app.use(createPinia());
        app.directive('mask', mask as unknown as Directive<HTMLElement, any>);
        app.use(createYmaps({ apikey: '865974a3-4b83-4040-817e-8155dda12ab6' }));
        app.mount(el);
    },
    progress: { color: '#4B5563' },
});
