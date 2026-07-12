import '../css/app.css';
import '../css/base.css';
import '../css/fonts/fonts.css';
import '../css/dependencies/nouislider.min.css';
import './bootstrap';
import '../js/Scripts/theme.js';
import { createInertiaApp } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { createApp, h } from 'vue';
import { Toaster } from 'vue-sonner';
import 'vue-sonner/style.css';
import { ZiggyVue } from '../../vendor/tightenco/ziggy';
import { createPinia } from 'pinia'
const pinia = createPinia();

createInertiaApp({
    resolve: (name) =>
        resolvePageComponent(
            `./Pages/${name}.vue`,
            import.meta.glob('./Pages/**/*.vue'),
        ),
    setup({ el, App, props, plugin }) {
        return createApp({ render: () => [
            h(App, props),
            h(Toaster, {
                position: 'top-right',
                richColors: true,
                duration: 3500,
            })],
        })
            .use(plugin)
            .use(pinia)
            .use(ZiggyVue)
            .mount(el);
    },
    progress: {
        color: '#1d7bfd',
    },
});
