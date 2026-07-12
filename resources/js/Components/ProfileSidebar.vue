<script setup>
    import {Link, router, usePage} from "@inertiajs/vue3";
    import {computed, ref} from "vue";
    import {
        Dialog,
        DialogPanel,
        TransitionChild,
        TransitionRoot,
    } from '@headlessui/vue';
    import {useCartStore} from "@/stores/cart.js";
    const cart = useCartStore();
    const logOut = () => {
        router.post(route('logout'),{},{
            onSuccess: () => {
                cart.clear();
            }
        })
    }
    const page = usePage();
    const props = defineProps({
        sidebarData: Object,
    });
    const userDisplay = computed(() => {
        const user = page.props.auth.user;
        const fullName = `${user.first_name ?? ''} ${user.last_name ?? ''}`.trim();
        const shortMail = user.email.length <= 15 ?
            user.email :
            `...${user.email.slice(0,15)}`;
        const shortName = fullName.length <= 20 ?
            fullName : `${fullName.slice(0,20)}...`
        return shortName || user.mobile || shortMail;
    });
    const open = ref(false);
</script>

<template>
    <!-- Sidebar -->
    <div class="col-span-12 lg:col-span-3">
        <!-- Profile, Edit, Menu -->
        <div class="mb-4 rounded-lg bg-muted p-4 shadow">
            <!-- Desktop -->
            <div class="hidden items-center justify-between gap-2 lg:flex">
                <div class="flex items-center gap-4">
                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-primary-btn text-center text-lg font-semibold text-white">
                        {{userDisplay.slice(0,2)}}
                    </div>
                    <p class="line-clamp-1">{{userDisplay}}</p>
                </div>
                <Link
                    :href="route('profile-edit-page')"
                    class="rounded-full text-sm text-primary duration-300 hover:text-primary/80"
                >
                    <div class="i-lucide-pen-line size-6"></div>
                </Link>
            </div>
            <!-- Mobile -->
            <div class="flex items-center justify-center lg:hidden">
                <div class="flex flex-col items-center justify-center gap-y-4">
                    <div class="relative">
                        <div class="flex h-16 w-16 items-center justify-center rounded-full bg-primary-btn text-center text-lg font-semibold text-white">
                            {{userDisplay.slice(0,2)}}
                        </div>
                        <Link
                            href=""
                            class="absolute -right-3 -top-2 rounded-full border bg-muted p-1.5 text-sm text-primary"
                        >
                            <div class="i-lucide-pen-line size-5"></div>
                        </Link>
                    </div>
                    <div>
                        <p class="text-text/95">{{userDisplay}}</p>
                    </div>
                    <div>
                        <button
                            type="button"
                            @click="open = true"
                            class="btn-primary flex items-center gap-1 px-4 py-2"
                        >
                            <div class="i-lucide-align-justify size-5"></div>
                            منوی پنل کاربری
                        </button>
                    </div>
                    <TransitionRoot :show="open" as="template">
                        <Dialog as="div" class="relative z-50" @close="open = false">
                            <TransitionChild
                                as="template"
                                enter="ease-out duration-300"
                                enter-from="opacity-0"
                                enter-to="opacity-100"
                                leave="ease-in duration-200"
                                leave-from="opacity-100"
                                leave-to="opacity-0"
                            >
                                <div class="fixed inset-0 bg-black/40" />
                            </TransitionChild>
                            <div class="fixed inset-0">
                                <div class="absolute inset-0" @click="open = false"></div>
                                <div class="absolute inset-x-0 bottom-0">
                                    <TransitionChild
                                        as="template"
                                        enter="transform transition ease-out duration-500"
                                        enter-from="translate-y-full"
                                        enter-to="translate-y-0"
                                        leave="transform transition ease-in duration-500"
                                        leave-from="translate-y-0"
                                        leave-to="translate-y-full"
                                    >
                                        <DialogPanel
                                            @click.stop
                                            class="w-full max-h-[80dvh] overflow-hidden rounded-t-xl border-t bg-muted"
                                        >
                                            <!-- Profile Link Drawer -->
                                            <div class="flex h-full max-h-[80dvh] flex-col gap-4">
                                                <!-- Items -->
                                                <div class="grow overflow-y-auto">
                                                    <ul class="space-y-2 p-4 pl-2">
                                                        <li>
                                                            <Link
                                                                :href="route('profile')"
                                                                class="inline-flex w-full items-center justify-between rounded-lg p-4 hover:text-primary duration-300"
                                                                :class="route().current('profile') ? 'bg-primary/5 text-primary' : 'text-text/80'"
                                                            >
                                                                <div class="flex items-center gap-4">
                                                                    <div class="i-solar-home-smile-linear size-6"></div>
                                                                    پیشخوان
                                                                </div>
                                                            </Link>
                                                        </li>
                                                        <li>
                                                            <Link
                                                                :href="route('profile-orders')"
                                                                class="inline-flex w-full items-center justify-between rounded-lg p-4 duration-300 hover:text-primary"
                                                                :class="route().current('profile-orders') ? 'bg-primary/5 text-primary' : 'text-text/80'"
                                                            >
                                                                <div class="flex items-center gap-4">
                                                                    <div class="i-mingcute-shopping-bag-3-line size-6"></div>
                                                                    سفارش ها
                                                                </div>
                                                                <div
                                                                    class="h-6 w-6 rounded-full bg-yellow-500 text-center leading-6 text-white dark:bg-yellow-600"
                                                                >
                                                                    {{sidebarData.orders_count}}
                                                                </div>
                                                            </Link>
                                                        </li>
                                                        <li>
                                                            <Link
                                                                href="#"
                                                                class="inline-flex w-full items-center justify-between rounded-lg p-4 duration-300 hover:text-primary"
                                                                :class="route().current('profile-notifications') ? 'bg-primary/5 text-primary' : 'text-text/80'"
                                                            >
                                                                <div class="flex items-center gap-4">
                                                                    <div class="i-lucide-bell size-6"></div>
                                                                    پیام ها
                                                                </div>
                                                                <div
                                                                    class="h-6 w-6 rounded-full bg-primary-btn text-center leading-6 text-white"
                                                                >
                                                                    2
                                                                </div>
                                                            </Link>
                                                        </li>
                                                        <li>
                                                            <Link
                                                                href="#"
                                                                class="inline-flex w-full items-center justify-between rounded-lg p-4 duration-300 hover:text-primary"
                                                                :class="route().current('profile-favorites') ? 'bg-primary/5 text-primary' : 'text-text/80'"
                                                            >
                                                                <div class="flex items-center gap-4">
                                                                    <div class="i-lucide-heart size-6"></div>
                                                                    علاقه‌‍مندی ها
                                                                </div>
                                                            </Link>
                                                        </li>
                                                        <li>
                                                            <Link
                                                                href="#"
                                                                class="inline-flex w-full items-center justify-between rounded-lg p-4 duration-300 hover:text-primary"
                                                                :class="route().current('profile-recents') ? 'bg-primary/5 text-primary' : 'text-text/80'"
                                                            >
                                                                <div class="flex items-center gap-4">
                                                                    <div class="i-lucide-mouse-pointer-click size-6"></div>
                                                                    بازدید های اخیر
                                                                </div>
                                                            </Link>
                                                        </li>
                                                        <li>
                                                            <Link
                                                                href="#"
                                                                class="inline-flex w-full items-center justify-between rounded-lg p-4 duration-300 hover:text-primary"
                                                                :class="route().current('profile-addresses') ? 'bg-primary/5 text-primary' : 'text-text/80'"
                                                            >
                                                                <div class="flex items-center gap-4">
                                                                    <div class="i-material-symbols-location-on-outline-rounded size-6"></div>
                                                                    آدرس ها
                                                                </div>
                                                            </Link>
                                                        </li>
                                                        <li>
                                                            <Link
                                                                :href="route('profile-edit-page')"
                                                                class="inline-flex w-full items-center justify-between rounded-lg p-4 duration-300 hover:text-primary"
                                                                :class="route().current('profile-edit') ? 'bg-primary/5 text-primary' : 'text-text/80'"
                                                            >
                                                                <div class="flex items-center gap-4">
                                                                    <div class="i-lucide-user-cog size-6"></div>
                                                                    اطلاعات حساب کاربری
                                                                </div>
                                                            </Link>
                                                        </li>
                                                        <li>
                                                            <button
                                                                @click="logOut"
                                                                type="button"
                                                                class="inline-flex w-full items-center justify-between p-4 text-warning hover:bg-warning/10 rounded-lg duration-300"
                                                            >
                                                                <div class="flex items-center gap-4">
                                                                    <div class="i-mingcute-exit-line size-6"></div>
                                                                    خروج
                                                                </div>
                                                            </button>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </DialogPanel>
                                    </TransitionChild>
                                </div>
                            </div>
                        </Dialog>
                    </TransitionRoot>
                </div>
            </div>
        </div>
        <!-- Desktop Links -->
        <div class="hidden rounded-lg shadow lg:block">
            <ul class="relative space-y-2 rounded-lg bg-muted p-2">
                <li>
                    <Link
                        :href="route('profile')"
                        class="inline-flex w-full items-center justify-between rounded-lg p-4 hover:text-primary duration-300"
                        :class="route().current('profile') ? 'bg-primary/5 text-primary' : 'text-text/80'"
                    >
                        <div class="flex items-center gap-4">
                            <div class="i-solar-home-smile-linear size-6"></div>
                            پیشخوان
                        </div>
                    </Link>
                </li>
                <li>
                    <Link
                        :href="route('profile-orders')"
                        class="inline-flex w-full items-center justify-between rounded-lg p-4 duration-300 hover:text-primary"
                        :class="route().current('profile-orders') ? 'bg-primary/5 text-primary' : 'text-text/80'"
                    >
                        <div class="flex items-center gap-4">
                            <div class="i-mingcute-shopping-bag-3-line size-6"></div>
                            سفارش ها
                        </div>
                        <div class="h-6 w-6 rounded-full bg-yellow-500 text-center leading-6 text-white dark:bg-yellow-600">
                            {{sidebarData.orders_count}}
                        </div>
                    </Link>
                </li>
                <li>
                    <Link
                        href=""
                        class="inline-flex w-full items-center justify-between rounded-lg p-4 duration-300 hover:text-primary"
                        :class="route().current('profile-notifications') ? 'bg-primary/5 text-primary' : 'text-text/80'"
                    >
                        <div class="flex items-center gap-4">
                            <div class="i-lucide-bell size-6"></div>
                            پیام ها
                        </div>
                        <div class="h-6 w-6 rounded-full bg-primary-btn text-center leading-6 text-white">
                            2
                        </div>
                    </Link>
                </li>
                <li>
                    <Link
                        href="./profile-favorite.html"
                        class="inline-flex w-full items-center justify-between rounded-lg p-4 duration-300 hover:text-primary"
                        :class="route().current('profile-favorites') ? 'bg-primary/5 text-primary' : 'text-text/80'"
                    >
                        <div class="flex items-center gap-4">
                            <div class="i-lucide-heart size-6"></div>
                            علاقه‌‍مندی ها
                        </div>
                    </Link>
                </li>
                <li>
                    <Link
                        href="./profile-recent.html"
                        class="inline-flex w-full items-center justify-between rounded-lg p-4 duration-300 hover:text-primary"
                        :class="route().current('profile-recents') ? 'bg-primary/5 text-primary' : 'text-text/80'"
                    >
                        <div class="flex items-center gap-4">
                            <div class="i-lucide-mouse-pointer-click size-6"></div>
                            بازدید های اخیر
                        </div>
                    </Link>
                </li>
                <li>
                    <Link
                        href="./profile-address.html"
                        class="inline-flex w-full items-center justify-between rounded-lg p-4 duration-300 hover:text-primary"
                        :class="route().current('profile-addresses') ? 'bg-primary/5 text-primary' : 'text-text/80'"
                    >
                        <div class="flex items-center gap-4">
                            <div class="i-material-symbols-location-on-outline-rounded size-6"></div>
                            آدرس ها
                        </div>
                    </Link>
                </li>
                <li>
                    <Link
                        :href="route('profile-edit-page')"
                        class="inline-flex w-full items-center justify-between rounded-lg p-4 duration-300 hover:text-primary"
                        :class="route().current('profile-edit') ? 'bg-primary/5 text-primary' : 'text-text/80'"
                    >
                        <div class="flex items-center gap-4">
                            <div class="i-lucide-user-cog size-6"></div>
                            اطلاعات حساب کاربری
                        </div>
                    </Link>
                </li>
                <li>
                    <button
                        @click="logOut"
                        type="button"
                        class="inline-flex w-full items-center justify-between p-4 text-warning hover:bg-warning/10 rounded-lg duration-300"
                    >
                        <div class="flex items-center gap-4">
                            <div class="i-mingcute-exit-line size-6"></div>
                            خروج
                        </div>
                    </button>
                </li>
            </ul>
        </div>
    </div>
</template>

<style scoped>

</style>
