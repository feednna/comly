import { createInertiaApp } from '@inertiajs/vue3';
import createServer from '@inertiajs/vue3/server';
import { renderToString } from 'vue/server-renderer';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { createSSRApp, DefineComponent, h } from 'vue';
import { ZiggyVue } from 'ziggy-js';

import { createPinia } from 'pinia';
// ⚠️ НИЧЕГО из стилей/плагинов, требующих window, тут не импортируем.

const appName = import.meta.env.VITE_APP_NAME || 'Laravel';

createServer((page) =>
        createInertiaApp({
            page,
            render: renderToString,
            title: (title) => (title ? `${title} - ${appName}` : appName),
            resolve: resolvePage,
            setup: ({ App, props, plugin }) => {
                const app = createSSRApp({ render: () => h(App, props) });

                // Inertia + Ziggy
                app.use(plugin);
                app.use(ZiggyVue, {
                    ...page.props.ziggy,
                    location: new URL(page.props.ziggy.location),
                });

                // ✅ Pinia — можно и нужно на сервере
                const pinia = createPinia();
                app.use(pinia);

                // ⛔ НЕ подключаем тут vue-yandex-maps (использует window)
                // ⛔ Директиву vue-the-mask тоже лучше вешать только на клиенте

                return app;
            },
        }),
    { cluster: true },
);

function resolvePage(name: string) {
    const pages = import.meta.glob<DefineComponent>('./pages/**/*.vue');
    return resolvePageComponent<DefineComponent>(`./pages/${name}.vue`, pages);
}
