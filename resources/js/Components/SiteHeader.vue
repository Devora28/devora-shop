<script setup>
    import {Link, router, usePage} from "@inertiajs/vue3";
    import ToggleTheme from "@/Components/ToggleTheme.vue";
    import {initDesktopNavbarIndicator} from "@/Scripts/header/indicator.js";
    import {desktopMegamenuHidden, desktopMegamenuShow, initDesktopMegamenu} from "@/Scripts/header/magaMenu.js";
    import {computed, onMounted, ref, watch} from "vue";
    import {
        Menu,
        MenuButton,
        MenuItems,
        MenuItem,
        TransitionRoot,
        PopoverButton,
        Popover,
        PopoverPanel,
    } from '@headlessui/vue';
    import {initScrollClass} from "@/Scripts/scroll.js";
    import {useCartStore} from "../stores/cart.js";
    import {persianPrice} from "../Scripts/app.js";
    import {
        desktopSearchClearValue, desktopSearchFocus, desktopSearchOnType, desktopSearchUnFocus, mobileSearchClearValue, mobileSearchOnFocus, mobileSearchOnType, mobileSearchUnFocus
    } from "@/Scripts/header/search.js";
    import debounce from "lodash.debounce";
    import axios from "axios";
    import { Swiper, SwiperSlide } from 'swiper/vue';
    import 'swiper/css';
    import {FreeMode} from "swiper/modules";
    const cart = useCartStore();
    const page = usePage();
    const logOut = () => {
        router.post(route('logout'),{},{
            onSuccess: () => {
                cart.clear();
            }
        })
    }
    onMounted(async ()=>{
        initDesktopNavbarIndicator();
        initScrollClass();
        initDesktopMegamenu();
        if (page.props.auth?.user && localStorage.getItem('cart')) {
            await cart.merge();
            await cart.load();
        }
        await cart.load();
    });
    const userDropDownDetail = computed(() => {
        const detail = page.props.auth?.user?.mobile ?? page.props.auth?.user?.email;
        if (!detail) return 'کاربر';
        return '...' + detail.slice(0,10);
    });
    const dropDownTitle = ref(page.props.auth?.user?.mobile ?? page.props.auth?.user?.email);
    const search = ref('');
    const searchResults = ref([]);
    const globalSearch = debounce(async (value) => {
        const {data} = await axios.get(route('global-search'),{
            params: {q: value}
        });
        searchResults.value = data;
    },500);
    watch(search, async (value) => {
        globalSearch(value);
    });
</script>

<template>
    <header class="fixed inset-x-0 top-0 z-30 bg-muted">
        <!-- Ad Banner -->
        <slot name="add-banner"/>
        <!-- Desktop -->
        <div class="hidden lg:block">
            <!-- Top -->
            <div
                class="container relative z-30 flex items-center justify-between gap-6 bg-muted py-4"
            >
                <!-- Logo -->
                <Link :href="route('home')">
                    <img src="/images/logo.png" alt="Logo" class="w-40" />
                </Link>
                <!-- Search Wrapper -->
                <div class="flex-grow">
                    <div class="relative">
                        <div
                            id="desktopSearchInputWrapper"
                            class="group relative z-20 flex items-center overflow-hidden rounded-lg border bg-background pr-2 duration-150"
                        >
                            <div class="i-carbon-search h-6 w-6 text-text/60"></div>
                            <label for="desktopSearchInput" class="sr-only">header Search Label</label>
                            <input
                                v-model="search"
                                id="desktopSearchInput"
                                @focus="desktopSearchFocus"
                                @keyup="desktopSearchOnType"
                                type="text"
                                placeholder="جستجو در "
                                class="h-12 w-full bg-transparent px-2 outline-none placeholder:text-sm placeholder:text-text/60 placeholder:duration-200 group-focus-within:placeholder:-translate-x-2"
                            />

                            <button
                                id="desktopSearchClearButton"
                                @click="desktopSearchClearValue"
                                class="ml-2 hidden h-6 w-6 items-center justify-center rounded-lg border bg-muted p-px text-text/60 duration-200 hover:border-primary hover:bg-background"
                            >
                                <span class="i-lucide-x h-4 w-4"></span>
                            </button>
                        </div>

                        <!-- Result Drop down -->
                        <div
                            id="desktopSearchResult"
                            class="absolute left-0 top-16 z-20 hidden w-full space-y-8 rounded-lg bg-muted p-4"
                        >
                            <!-- Product Result -->
                            <Swiper
                                :space-between="10"
                                :free-mode="true"
                                :breakpoints="{
                                    360: { slidesPerView: 1.5 },
                                    460: { slidesPerView: 2.2 },
                                    640: { slidesPerView: 2.5 },
                                    1024: { slidesPerView: 2.8 },
                                    1380: { slidesPerView: 3.5 }
                                 }"
                            >
                                <SwiperSlide
                                    v-for="result in searchResults"
                                    :key="result.id"
                                >
                                    <Link
                                        href=""
                                        class="flex items-center gap-x-2 rounded-xl border p-2 hover:border-border/50"
                                    >
                                        <img
                                            src="/images/p1.png"
                                            :alt="result.title"
                                            class="h-20 w-20 rounded-lg object-cover"
                                        />

                                        <p class="line-clamp-2 text-text/95">
                                            {{ result.title }}
                                        </p>
                                    </Link>
                                </SwiperSlide>
                            </Swiper>
                        </div>
                    </div>
                    <div
                        @click="desktopSearchUnFocus"
                        id="desktopSearchResultOverlay"
                        class="relative z-10 hidden"
                    >
                        <div class="fixed inset-0 bg-black/40"></div>
                    </div>
                </div>
                <!-- Account, Cart, Theme -->
                <div class="flex items-center gap-2">
                    <!-- Account Logged in -->
                    <div v-if="$page.props.auth.user">
                        <Menu as="div" class="relative">
                            <MenuButton class="icon-btn h-10 w-10">
                                <div class="i-lucide-user-round h-6 w-6"></div>
                            </MenuButton>
                            <TransitionRoot
                                enter="transition ease-out duration-50"
                                enter-from="opacity-0 scale-95"
                                enter-to="opacity-100 scale-100"
                                leave="transition ease-in duration-50"
                                leave-from="opacity-100 scale-100"
                                leave-to="opacity-0 scale-95"
                            >
                                <MenuItems class="absolute left-0 mt-2 z-10 w-60 origin-top-left rounded-lg border bg-muted shadow focus:outline-none">
                                    <!-- Dropdown menu -->
                                    <ul class="flex flex-col justify-between divide-y">
                                        <!-- user -->
                                        <MenuItem v-slot="{close}" as="template">
                                            <li class="group">
                                                <Link
                                                    :href="route('profile')"
                                                    @click="close()"
                                                    class="flex items-center justify-between px-5 py-4 transition-all group-hover:text-primary"
                                                >
                                                    <div class="flex items-center gap-x-3">
                                                        <img
                                                            class="h-8 w-8"
                                                            src="/images/user.png"
                                                            alt="Profile"
                                                        />
                                                        <p class="w-32 overflow-hidden font-semibold" :title="dropDownTitle">
                                                            {{userDropDownDetail}}
                                                        </p>
                                                    </div>
                                                    <div
                                                        class="i-lucide-chevron-left min-w-fit text-text/60 group-hover:text-primary"
                                                    ></div>
                                                </Link>
                                            </li>
                                        </MenuItem>
                                        <!-- order -->
                                        <MenuItem v-slot="{close}" as="template">
                                            <li class="group">
                                                <Link
                                                    :href="route('profile-orders')"
                                                    @click="close()"
                                                    class="flex items-center justify-between px-5 py-4 transition-all group-hover:text-primary"
                                                >
                                                    <div class="flex items-center gap-x-3">
                                                        <svg
                                                            class="i-mingcute-shopping-bag-3-line h-6 w-6 text-text/70 group-hover:text-primary">
                                                        </svg>
                                                        <p>سفارش ها</p>
                                                    </div>
                                                    <svg
                                                        class="i-lucide-chevron-left text-text/60 group-hover:text-primary">
                                                    </svg>
                                                </Link>
                                            </li>
                                        </MenuItem>
                                        <!-- favorite -->
                                        <MenuItem v-slot="{close}" as="template">
                                            <li class="group">
                                                <Link
                                                    href=""
                                                    @click="close()"
                                                    class="flex items-center justify-between px-5 py-4 transition-all group-hover:text-primary"
                                                >
                                                    <div class="flex items-center gap-x-3">
                                                        <svg
                                                            class="i-ic-baseline-favorite-border h-6 w-6 text-text/70 group-hover:text-primary">
                                                        </svg>
                                                        <p>علاقه‌مندی ها</p>
                                                    </div>
                                                    <svg
                                                        class="i-lucide-chevron-left text-text/60 group-hover:text-primary">
                                                    </svg>
                                                </Link>
                                            </li>
                                        </MenuItem>
                                        <!-- recent searches -->
                                        <MenuItem v-slot="{close}" as="template">
                                            <li class="group">
                                                <Link
                                                    href=""
                                                    @click="close()"
                                                    class="flex items-center justify-between px-5 py-4 transition-all group-hover:text-primary"
                                                >
                                                    <div class="flex items-center gap-x-3">
                                                        <svg
                                                            class="i-lucide-mouse-pointer-click h-6 w-6 text-text/70 group-hover:text-primary"
                                                        ></svg>
                                                        <p>بازدید های‌ اخیر</p>
                                                    </div>
                                                    <svg
                                                        class="i-lucide-chevron-left text-text/60 group-hover:text-primary"
                                                    ></svg>
                                                </Link>
                                            </li>
                                        </MenuItem>
                                        <!-- exit -->
                                        <li>
                                            <button
                                                @click="logOut"
                                                class="my-1 flex items-center justify-between px-5 py-3 text-warning duration-150 hover:bg-warning/10 w-full"
                                            >
                                                <div class="flex items-center gap-x-3">
                                                    <svg class="i-mingcute-exit-line h-6 w-6"></svg>
                                                    <p>خروج</p>
                                                </div>
                                                <svg class="i-lucide-chevron-left"></svg>
                                            </button>
                                        </li>
                                    </ul>
                                </MenuItems>
                            </TransitionRoot>
                        </Menu>
                    </div>
                    <!-- Account Logged out -->
                    <div v-else>
                        <Link :href="route('auth-page')"
                              class="h-10 flex items-center gap-2 border px-4 rounded-lg text-text/80 hover:bg-background duration-200 ">
                            <div class="i-lucide-user-round w-6 h-6"></div>
                            ورود \ ثبت نام
                        </Link>
                    </div>
                    <!-- Favorite -->
                    <Menu as="div" class="relative">
                        <MenuButton class="icon-btn relative h-10 w-10 border-primary">
                            <span class="i-lucide-heart h-6 w-6"></span>
                            <span
                                class="absolute -right-1.5 -top-2.5 h-5 w-5 items-center justify-center rounded-full bg-primary-btn text-center text-sm leading-6 text-white"
                            >
                                5
                            </span>
                        </MenuButton>
                        <Transition
                            enter-active-class="transition duration-50 ease-out"
                            enter-from-class="opacity-0 translate-y-2 scale-95"
                            enter-to-class="opacity-100 translate-y-0 scale-100"
                            leave-active-class="transition duration-50 ease-in"
                            leave-from-class="opacity-100 translate-y-0 scale-100"
                            leave-to-class="opacity-0 translate-y-2 scale-95"
                        >
                            <MenuItems
                                class="absolute left-0 z-50 mt-2 ml-5 w-[420px] origin-top-left rounded-lg border bg-muted shadow focus:outline-none"
                            >
                                <div>
                                    <div
                                        class="flex items-center justify-between px-4 pb-2 pt-3"
                                    >
                                        <div>لیست علاقه‌مندی</div>
                                        <button class="btn-warning px-4 py-2 text-sm">
                                            حذف همه
                                        </button>
                                    </div>
                                    <div class="h-60">
                                        <ul
                                            class="h-full space-y-2 divide-y overflow-y-auto p-5 pb-0 pl-2"
                                        >
                                            <li>
                                                <div class="flex gap-x-2 py-5">
                                                    <div class="relative min-w-fit">
                                                        <Link href="">
                                                            <img
                                                                src="/images/p1.png"
                                                                alt="نایک زوم پگاسوس توربو مشکی"
                                                                loading="lazy"
                                                                class="h-25 w-25 rounded-3xl"
                                                            />
                                                        </Link>
                                                        <button
                                                            class="absolute -top-2 right-0 rounded-lg border bg-muted duration-200 hover:bg-background"
                                                        >
                                                            <div
                                                                class="i-lucide-trash m-2 h-4 w-4 text-warning"
                                                            ></div>
                                                        </button>
                                                    </div>
                                                    <div class="w-full space-y-4">
                                                        <Link
                                                            href=""
                                                            class="line-clamp-2 text-text">
                                                            نایک زوم پگاسوس توربو مشکی
                                                        </Link>
                                                        <div class="flex items-center justify-between gap-x-2">
                                                            <div class="flex items-center gap-x-2 text-primary">
                                                                <span class="text-lg font-bold">900,000</span>
                                                                <span class="text-sm">تومان</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="flex gap-x-2 py-5">
                                                    <div class="relative min-w-fit">
                                                        <Link href="">
                                                            <img
                                                                src="/images/p1.png"
                                                                alt="نایک زوم پگاسوس توربو مشکی"
                                                                loading="lazy"
                                                                class="h-25 w-25 rounded-3xl"
                                                            />
                                                        </Link>
                                                        <button
                                                            class="absolute -top-2 right-0 rounded-lg border bg-muted duration-200 hover:bg-background"
                                                        >
                                                            <div class="i-lucide-trash m-2 h-4 w-4 text-warning"></div>
                                                        </button>
                                                    </div>
                                                    <div class="w-full space-y-4">
                                                        <Link
                                                            href=""
                                                            class="line-clamp-2 text-text"
                                                        >
                                                            نایک زوم پگاسوس توربو مشکی
                                                        </Link>
                                                        <div class="flex items-center justify-between gap-x-2">
                                                            <div class="flex items-center gap-x-2 text-primary">
                                                                <span class="text-lg font-bold">900,000</span>
                                                                <span class="text-sm">تومان</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="flex gap-x-2 py-5">
                                                    <div class="relative min-w-fit">
                                                        <Link href="">
                                                            <img
                                                                src="/images/p1.png"
                                                                alt="نایک زوم پگاسوس توربو مشکی"
                                                                loading="lazy"
                                                                class="h-25 w-25 rounded-3xl"
                                                            />
                                                        </Link>
                                                        <button
                                                            class="absolute -top-2 right-0 rounded-lg border bg-muted duration-200 hover:bg-background"
                                                        >
                                                            <div class="i-lucide-trash m-2 h-4 w-4 text-warning"></div>
                                                        </button>
                                                    </div>
                                                    <div class="w-full space-y-4">
                                                        <Link
                                                            href=""
                                                            class="line-clamp-2 text-text"
                                                        >
                                                            نایک زوم پگاسوس توربو مشکی
                                                        </Link>
                                                        <div class="flex items-center justify-between gap-x-2">
                                                            <div class="flex items-center gap-x-2 text-primary">
                                                                <span class="text-lg font-bold">900,000</span>
                                                                <span class="text-sm">تومان</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </MenuItems>
                        </Transition>
                    </Menu>
                    <!-- Compare -->
                    <Menu as="div" class="relative">
                        <MenuButton class="icon-btn relative h-10 w-10 border-primary">
                            <span class="i-lucide-align-horizontal-justify-center h-6 w-6"></span>
                            <span
                                class="absolute -right-1.5 -top-2.5 h-5 w-5 items-center justify-center rounded-full bg-primary-btn text-center text-sm leading-6 text-white"
                            >
                                5
                            </span>
                        </MenuButton>
                        <Transition
                            enter-active-class="transition duration-50 ease-out"
                            enter-from-class="opacity-0 translate-y-2 scale-95"
                            enter-to-class="opacity-100 translate-y-0 scale-100"
                            leave-active-class="transition duration-50 ease-in"
                            leave-from-class="opacity-100 translate-y-0 scale-100"
                            leave-to-class="opacity-0 translate-y-2 scale-95"
                        >
                            <MenuItems
                                class="absolute left-0 z-50 mt-2 ml-5 w-[420px] origin-top-left rounded-lg border bg-muted shadow focus:outline-none"
                            >
                                <div>
                                    <div
                                        class="flex items-center justify-between px-4 pb-2 pt-3"
                                    >
                                        <div>لیست مقایسه</div>
                                        <button class="btn-warning px-4 py-2 text-sm">
                                            حذف همه
                                        </button>
                                    </div>
                                    <div class="h-60">
                                        <ul
                                            class="h-full space-y-2 divide-y overflow-y-auto p-5 pl-2"
                                        >
                                            <li>
                                                <div class="flex gap-x-2 py-5">
                                                    <div class="relative min-w-fit">
                                                        <Link href="">
                                                            <img
                                                                src="/images/p1.png"
                                                                alt="نایک زوم پگاسوس توربو مشکی"
                                                                loading="lazy"
                                                                class="h-25 w-25 rounded-3xl"
                                                            />
                                                        </Link>
                                                        <button
                                                            class="absolute -top-2 right-0 rounded-lg border bg-muted duration-200 hover:bg-background"
                                                        >
                                                            <div class="i-lucide-trash m-2 h-4 w-4 text-warning"></div>
                                                        </button>
                                                    </div>
                                                    <div class="w-full space-y-4">
                                                        <Link
                                                            href=""
                                                            class="line-clamp-2 text-text">
                                                            نایک زوم پگاسوس توربو مشکی
                                                        </Link>
                                                        <div class="flex items-center justify-between gap-x-2">
                                                            <div class="flex items-center gap-x-2 text-primary">
                                                                <span class="text-lg font-bold">900,000</span>
                                                                <span class="text-sm">تومان</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="border-t p-2">
                                        <Link
                                            href=""
                                            class="btn-primary block w-full py-2"
                                        >
                                            نمایش نتیجه
                                        </Link>
                                    </div>
                                </div>
                            </MenuItems>
                        </Transition>
                    </Menu>
                    <!-- Cart -->
                    <Popover as="div" class="relative" v-slot="{ close }">
                        <PopoverButton class="icon-btn relative h-10 w-10 border-primary focus:outline-none">
                            <span class="i-lucide-shopping-cart h-6 w-6"></span>
                            <span
                                class="absolute -right-1.5 -top-2.5 h-5 w-5 items-center justify-center rounded-full bg-primary-btn text-center text-sm leading-6 text-white"
                            >
                                {{ cart.count ?? 0 }}
                            </span>
                        </PopoverButton>
                        <Transition
                            enter-active-class="transition duration-50 ease-out"
                            enter-from-class="opacity-0 translate-y-2 scale-95"
                            enter-to-class="opacity-100 translate-y-0 scale-100"
                            leave-active-class="transition duration-50 ease-in"
                            leave-from-class="opacity-100 translate-y-0 scale-100"
                            leave-to-class="opacity-0 translate-y-2 scale-95"
                        >
                            <PopoverPanel
                                class="absolute left-0 z-50 mt-2 ml-5 w-[420px] origin-top-left rounded-lg border bg-muted shadow focus:outline-none"
                            >
                                <!-- Dropdown Shopping -->
                                <div v-if="cart.items?.length" class="flex flex-col justify-between text-sm">
                                    <!-- header -->
                                    <div class="flex justify-between px-5 py-4">
                                        <div>{{ cart.count ?? 0 }} مورد</div>
                                        <Link
                                            :href="route('checkout-cart')"
                                            @click="close()"
                                            class="flex items-center text-primary duration-200 hover:text-primary/80"
                                        >
                                            <p>مشاهده سبد خرید</p>
                                            <div class="i-lucide-chevron-left"></div>
                                        </Link>
                                    </div>
                                    <!-- Products -->
                                    <ul class="max-h-60 divide-y overflow-y-auto p-5">
                                        <!-- product1 -->
                                        <li v-for="item in cart.items" :key="`${item.product_id}-${item.variant_id ?? 'no-variant'}`" class="flex gap-x-3 pb-5 pt-8">
                                            <!-- Image -->
                                            <div class="relative min-w-fit">
                                                <button
                                                    @click="cart.remove(item.product_id,item.variant_id)"
                                                    class="absolute -top-2 right-0 rounded-lg border bg-muted duration-200 hover:bg-background"
                                                >
                                                    <div class="i-lucide-trash m-2 h-4 w-4 text-warning"></div>
                                                </button>
                                                <Link :href="route('product-details',{id: item.product_id,slug: item.slug})">
                                                    <img
                                                        class="h-[120px] w-[120px] rounded-2xl"
                                                        src="/images/p1.png"
                                                        alt="Blesser"
                                                    />
                                                </Link>
                                            </div>
                                            <!-- Information -->
                                            <div class="flex w-full flex-col">
                                                <Link
                                                    href=""
                                                    class="line-clamp-2 h-10"
                                                >
                                                    {{item.title}}
                                                </Link>
                                                <div v-show="item.size && item.color" class="flex items-center gap-x-4 pt-3 text-text/80">
                                                    <p>سایز : {{item.size}}</p>
                                                    <div class="h-3 w-0.5 bg-secondary"></div>
                                                    <p>رنگ : {{item.color}}</p>
                                                </div>
                                                <div class="flex items-center justify-between gap-x-5 py-3">
                                                    <!-- price -->
                                                    <div class="flex items-center gap-x-2">
                                                        <div class="text-lg font-medium text-primary">
                                                            {{persianPrice(item.finalPrice * item.quantity)}}
                                                        </div>
                                                        <p class="text-sm text-primary">تومان</p>
                                                    </div>
                                                    <!-- Quantity -->
                                                    <div class="flex h-10 w-24 items-center justify-between rounded-lg border px-2 py-1">
                                                        <button
                                                            @click="cart.updateQty(item.product_id,item.variant_id,item.quantity + 1)"
                                                            type="button"
                                                            class="i-lucide-plus size-6 text-success">
                                                        </button>
                                                        <input
                                                            :value="item.quantity"
                                                            disabled=""
                                                            type="number"
                                                            class="flex h-5 w-full grow select-none items-center justify-center bg-transparent text-center text-sm outline-none"
                                                        />
                                                        <button
                                                            @click="cart.updateQty(item.product_id,item.variant_id,item.quantity - 1)"
                                                            type="button"
                                                            class="i-lucide-minus size-6 text-warning">
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                    </ul>
                                    <!-- footer -->
                                    <div class="flex items-center justify-between border-t p-5">
                                        <div class="flex flex-col items-center">
                                            <p class="text-text/60">مبلغ قابل پرداخت</p>
                                            <div class="flex items-center gap-x-1 text-primary">
                                                <p class="text-lg font-bold">{{persianPrice(cart.totalPrice)}}</p>
                                                <p class="text-sm">تومان</p>
                                            </div>
                                        </div>
                                        <button
                                            @click="() => {
                                                    close()
                                                    router.get(route('checkout-shipping'))
                                                }"
                                            class="w-32 rounded-md bg-primary-btn py-3 text-white duration-200 hover:bg-primary-btn/80"
                                        >
                                            ثبت سفارش
                                        </button>
                                    </div>
                                </div>
                                <div v-else class="flex flex-col justify-between text-sm">
                                    <div class="flex justify-between px-5 py-4">
                                        <div>سبد خرید خالی</div>
                                        <Link
                                            :href="route('checkout-cart')"
                                            @click="close()"
                                            class="flex items-center text-primary duration-200 hover:text-primary/80"
                                        >
                                            <p>مشاهده سبد خرید</p>
                                            <div class="i-lucide-chevron-left"></div>
                                        </Link>
                                    </div>
                                </div>

                            </PopoverPanel>
                        </Transition>
                    </Popover>
                    <!-- Theme -->
                    <div>
                        <ToggleTheme/>
                    </div>
                </div>
            </div>
            <!-- Bottom -->
            <div
                data-onscrollclass="-translate-y-full"
                class="absolute inset-x-0 top-full z-20 bg-muted duration-300"
            >
                <nav class="container flex items-center gap-2 text-text/80">
                    <!-- indicator -->
                    <div
                        id="line"
                        class="absolute bottom-0 end-0 top-full h-1 rounded-xl bg-primary transition-all duration-300"
                    ></div>
                    <!-- Mega Menu -->
                    <ul
                        class="desktop-nav-item relative z-10"
                        @mouseenter="desktopMegamenuShow"
                        @mouseleave="desktopMegamenuHidden"
                    >
                        <!-- category-->
                        <div class="flex cursor-pointer items-center gap-2 pb-2 pl-2">
                            <div class="i-lucide-align-justify h-4 w-4"></div>
                            <div>دسته بندی‌ها</div>
                        </div>

                        <div
                            id="desktop-mega-menu"
                            class="absolute right-0 top-full hidden h-[400px] w-[900px] overflow-hidden rounded-b-lg bg-muted"
                        >
                            <!-- menu -->
                            <div class="flex">
                                <!-- right Menu -->
                                <div
                                    dir="ltr"
                                    class="max-h-[400px] min-h-[400px] min-w-[200px] overflow-y-auto bg-background"
                                >
                                    <ul
                                        id="desktopMegamenuCategory"
                                        dir="rtl"
                                        class="flex flex-col"
                                    >
                                        <li>
                                            <Link href="" class="mega-menu-link">
                                                مردانه
                                            </Link>
                                        </li>
                                        <li>
                                            <Link href="" class="mega-menu-link">زنانه</Link>
                                        </li>
                                        <li>
                                            <Link href="" class="mega-menu-link">
                                                بچه گانه
                                            </Link>
                                        </li>
                                        <li>
                                            <Link href="" class="mega-menu-link">ساعت</Link>
                                        </li>
                                        <li>
                                            <Link href="" class="mega-menu-link">کیف</Link>
                                        </li>
                                        <li>
                                            <Link href="" class="mega-menu-link">
                                                آرایشی و بهداشتی
                                            </Link>
                                        </li>
                                        <li>
                                            <Link href="" class="mega-menu-link">
                                                عطر و ادکلن
                                            </Link>
                                        </li>
                                    </ul>
                                </div>
                                <!-- left Menu -->
                                <div
                                    dir="ltr"
                                    class="max-h-[400px] min-h-[400px] overflow-y-auto p-6"
                                >
                                    <div dir="rtl" id="desktopMegamenuSubCategory">
                                        <!-- man menu -->
                                        <div class="hidden">
                                            <div class="mb-6">
                                                <Link
                                                    href=""
                                                    class="flex items-center gap-x-1 text-sm text-primary duration-200 hover:text-primary/80"
                                                >
                                                    <span>مشاهده همه</span>
                                                    <i class="i-lucide-chevron-left"></i>
                                                </Link>
                                            </div>

                                            <div class="flex flex-wrap gap-x-14 gap-y-8">
                                                <!-- man menu 1 -->
                                                <ul class="flex flex-col space-y-4">
                                                    <li>
                                                        <Link
                                                            href=""
                                                            class="flex items-center gap-x-2 duration-200 hover:text-primary"
                                                        >
                                                            <span class="h-5 w-0.5 rounded-full bg-primary">
                                                            </span>
                                                            <span>لباس مردانه</span>
                                                            <i class="i-lucide-chevron-left text-sm"></i>
                                                        </Link>
                                                    </li>
                                                    <li>
                                                        <Link
                                                            href=""
                                                            class="block text-sm duration-200 hover:text-primary">
                                                            شلوار
                                                        </Link>
                                                    </li>
                                                    <li>
                                                        <Link
                                                            href=""
                                                            class="block text-sm duration-200 hover:text-primary">
                                                            لباس زیر
                                                        </Link>
                                                    </li>
                                                    <li>
                                                        <Link
                                                            href=""
                                                            class="block text-sm duration-200 hover:text-primary">
                                                            جوراب
                                                        </Link>
                                                    </li>
                                                    <li>
                                                        <Link
                                                            href=""
                                                            class="block text-sm duration-200 hover:text-primary">
                                                            جلیقه
                                                        </Link>
                                                    </li>
                                                    <li>
                                                        <Link
                                                            href=""
                                                            class="block text-sm duration-200 hover:text-primary">
                                                            شلوارک
                                                        </Link>
                                                    </li>
                                                    <li>
                                                        <Link
                                                            href=""
                                                            class="block text-sm duration-200 hover:text-primary">
                                                            هودی
                                                        </Link>
                                                    </li>
                                                </ul>
                                                <!-- man menu 2 -->
                                                <ul class="flex flex-col space-y-4">
                                                    <li>
                                                        <Link
                                                            href=""
                                                            class="flex items-center gap-x-2 duration-200 hover:text-primary">
                                                            <span class="h-5 w-0.5 rounded-full bg-primary">
                                                            </span>
                                                            <span>لباس مردانه</span>
                                                            <i class="i-lucide-chevron-left text-sm"></i>
                                                        </Link>
                                                    </li>
                                                    <li>
                                                        <Link
                                                            href=""
                                                            class="block text-sm duration-200 hover:text-primary">
                                                            شلوار
                                                        </Link>
                                                    </li>
                                                    <li>
                                                        <Link
                                                            href=""
                                                            class="block text-sm duration-200 hover:text-primary">
                                                            لباس زیر
                                                        </Link>
                                                    </li>
                                                </ul>
                                                <!-- man menu 3 -->
                                                <ul class="flex flex-col space-y-4">
                                                    <li>
                                                        <Link
                                                            href=""
                                                            class=" flex items-center gap-x-2 duration-200 hover:text-primary">
                                                            <span class="h-5 w-0.5 rounded-full bg-primary">
                                                            </span>
                                                            <span>اکسسوری</span>
                                                            <i class="i-lucide-chevron-left text-sm"></i>
                                                        </Link>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <!-- woman menu -->
                                        <div class="hidden">
                                            <div class="mb-6">
                                                <Link
                                                    href=""
                                                    class="flex items-center gap-x-1 text-sm text-primary duration-200 hover:text-primary/80"
                                                >
                                                    <span>مشاهده همه</span>
                                                    <i class="i-lucide-chevron-left"></i>
                                                </Link>
                                            </div>

                                            <div class="flex flex-wrap gap-x-14 gap-y-8">
                                                <!-- woman menu 1 -->
                                                <ul class="flex flex-col space-y-4">
                                                    <li>
                                                        <Link
                                                            href=""
                                                            class="flex items-center gap-x-2 duration-200 hover:text-primary">
                                                            <span class="h-5 w-0.5 rounded-full bg-primary">
                                                            </span>
                                                            <span>لباس زنانه</span>
                                                            <i class="i-lucide-chevron-left text-sm"></i>
                                                        </Link>
                                                    </li>
                                                </ul>
                                                <!-- woman menu 2 -->
                                                <ul class="flex flex-col space-y-4">
                                                    <li>
                                                        <Link
                                                            href=""
                                                            class="flex items-center gap-x-2 duration-200 hover:text-primary">
                                                            <span class="h-5 w-0.5 rounded-full bg-primary">
                                                            </span>
                                                            <span>کفش زنانه</span>
                                                            <i class="i-lucide-chevron-left text-sm"></i>
                                                        </Link>
                                                    </li>
                                                </ul>
                                                <!-- woman menu 3 -->
                                                <ul class="flex flex-col space-y-4">
                                                    <li>
                                                        <Link
                                                            href=""
                                                            class="flex items-center gap-x-2 duration-200 hover:text-primary">
                                                            <span class="h-5 w-0.5 rounded-full bg-primary">
                                                            </span>
                                                            <span>اکسسوری</span>
                                                            <i class="i-lucide-chevron-left text-sm"></i>
                                                        </Link>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <!-- kid menu -->
                                        <div class="hidden">
                                            <div class="mb-6">
                                                <Link
                                                    href=""
                                                    class="flex items-center gap-x-1 text-sm text-primary duration-200 hover:text-primary/80"
                                                >
                                                    <span>مشاهده همه</span>
                                                    <i class="i-lucide-chevron-left"></i>
                                                </Link>
                                            </div>

                                            <div class="flex flex-wrap gap-x-14 gap-y-8">
                                                <!-- kid menu 1 -->
                                                <ul class="flex flex-col space-y-4">
                                                    <li>
                                                        <Link
                                                            href=""
                                                            class="flex items-center gap-x-2 duration-200 hover:text-primary">
                                                            <span class="h-5 w-0.5 rounded-full bg-primary">
                                                            </span>
                                                            <span>لباس پسرانه</span>
                                                            <i class="i-lucide-chevron-left text-sm"></i>
                                                        </Link>
                                                    </li>
                                                </ul>
                                                <!-- kid menu 2 -->
                                                <ul class="flex flex-col space-y-4">
                                                    <li>
                                                        <Link
                                                            href=""
                                                            class="flex items-center gap-x-2 duration-200 hover:text-primary">
                                                            <span class="h-5 w-0.5 rounded-full bg-primary">
                                                            </span>
                                                            <span>لباس دخترانه</span>
                                                            <i class="i-lucide-chevron-left text-sm"></i>
                                                        </Link>
                                                    </li>
                                                </ul>
                                                <!-- kid menu 3 -->
                                                <ul class="flex flex-col space-y-4">
                                                    <li>
                                                        <Link
                                                            href=""
                                                            class="flex items-center gap-x-2 duration-200 hover:text-primary">
                                                            <span class="h-5 w-0.5 rounded-full bg-primary">
                                                            </span>
                                                            <span>کفش دخترانه</span>
                                                            <i class="i-lucide-chevron-left text-sm"></i>
                                                        </Link>
                                                    </li>
                                                </ul>
                                                <!-- kid menu 4 -->
                                                <ul class="flex flex-col space-y-4">
                                                    <li>
                                                        <Link
                                                            href=""
                                                            class="flex items-center gap-x-2 duration-200 hover:text-primary">
                                                            <span class="h-5 w-0.5 rounded-full bg-primary">
                                                            </span>
                                                            <span>کفش پسرانه</span>
                                                            <i class="i-lucide-chevron-left text-sm"></i>
                                                        </Link>
                                                    </li>

                                                </ul>
                                                <!-- kid menu 5 -->
                                                <ul class="flex flex-col space-y-4">
                                                    <li>
                                                        <Link
                                                            href=""
                                                            class="flex items-center gap-x-2 duration-200 hover:text-primary">
                                                            <span class="h-5 w-0.5 rounded-full bg-primary">
                                                            </span>
                                                            <span>اکسسوری پسرانه</span>
                                                            <i class="i-lucide-chevron-left text-sm"></i>
                                                        </Link>
                                                    </li>
                                                </ul>
                                                <!-- kid menu 6 -->
                                                <ul class="flex flex-col space-y-4">
                                                    <li>
                                                        <Link
                                                            href=""
                                                            class="flex items-center gap-x-2 duration-200 hover:text-primary"
                                                        >
                                  <span
                                      class="h-5 w-0.5 rounded-full bg-primary"
                                  ></span>
                                                            <span>اکسسوری دخترانه</span>
                                                            <i class="i-lucide-chevron-left text-sm"></i>
                                                        </Link>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <!-- clock menu -->
                                        <div class="hidden">
                                            <div class="mb-6">
                                                <Link
                                                    href=""
                                                    class="flex items-center gap-x-1 text-sm text-primary duration-200 hover:text-primary/80"
                                                >
                                                    <span>مشاهده همه</span>
                                                    <i class="i-lucide-chevron-left"></i>
                                                </Link>
                                            </div>

                                            <div class="flex flex-wrap gap-x-14 gap-y-8">
                                                <!-- clock menu 1 -->
                                                <ul class="flex flex-col space-y-4">
                                                    <li>
                                                        <Link
                                                            href=""
                                                            class="flex items-center gap-x-2 duration-200 hover:text-primary"
                                                        >
                                  <span
                                      class="h-5 w-0.5 rounded-full bg-primary"
                                  ></span>
                                                            <span>ساعت مردانه</span>
                                                            <i class="i-lucide-chevron-left text-sm"></i>
                                                        </Link>
                                                    </li>
                                                </ul>
                                                <!-- clock menu 2 -->
                                                <ul class="flex flex-col space-y-4">
                                                    <li>
                                                        <Link
                                                            href=""
                                                            class="flex items-center gap-x-2 duration-200 hover:text-primary"
                                                        >
                                  <span
                                      class="h-5 w-0.5 rounded-full bg-primary"
                                  ></span>
                                                            <span>ساعت زنانه</span>
                                                            <i class="i-lucide-chevron-left text-sm"></i>
                                                        </Link>
                                                    </li>
                                                </ul>
                                                <!-- clock menu 3 -->
                                                <ul class="flex flex-col space-y-4">
                                                    <li>
                                                        <Link
                                                            href=""
                                                            class="flex items-center gap-x-2 duration-200 hover:text-primary"
                                                        >
                                  <span
                                      class="h-5 w-0.5 rounded-full bg-primary"
                                  ></span>
                                                            <span>ساعت پسرانه</span>
                                                            <i class="i-lucide-chevron-left text-sm"></i>
                                                        </Link>
                                                    </li>

                                                </ul>
                                                <!-- clock menu 4 -->
                                                <ul class="flex flex-col space-y-4">
                                                    <li>
                                                        <Link
                                                            href=""
                                                            class="flex items-center gap-x-2 duration-200 hover:text-primary"
                                                        >
                                  <span
                                      class="h-5 w-0.5 rounded-full bg-primary"
                                  ></span>
                                                            <span>ساعت دخترانه</span>
                                                            <i class="i-lucide-chevron-left text-sm"></i>
                                                        </Link>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <!-- bag menu -->
                                        <div class="hidden">
                                            <div class="mb-6">
                                                <Link
                                                    href=""
                                                    class="flex items-center gap-x-1 text-sm text-primary duration-200 hover:text-primary/80"
                                                >
                                                    <span>مشاهده همه</span>
                                                    <i class="i-lucide-chevron-left"></i>
                                                </Link>
                                            </div>

                                            <div class="flex flex-wrap gap-x-14 gap-y-8">
                                                <!-- bag menu 1 -->
                                                <ul class="flex flex-col space-y-4">
                                                    <li>
                                                        <Link
                                                            href=""
                                                            class="flex items-center gap-x-2 duration-200 hover:text-primary"
                                                        ><span
                                      class="h-5 w-0.5 rounded-full bg-primary"
                                  ></span>
                                                            <span>کیف مردانه</span>
                                                            <i class="i-lucide-chevron-left text-sm"></i>
                                                        </Link>
                                                    </li>
                                                </ul>
                                                <!-- bag menu 2 -->
                                                <ul class="flex flex-col space-y-4">
                                                    <li>
                                                        <Link
                                                            href=""
                                                            class="flex items-center gap-x-2 duration-200 hover:text-primary"
                                                        >
                                  <span
                                      class="h-5 w-0.5 rounded-full bg-primary"
                                  ></span>
                                                            <span>کیف زنانه</span>
                                                            <i class="i-lucide-chevron-left text-sm"></i>
                                                        </Link>
                                                    </li>
                                                </ul>
                                                <!-- bag menu 3 -->
                                                <ul class="flex flex-col space-y-4">
                                                    <li>
                                                        <Link
                                                            href=""
                                                            class="flex items-center gap-x-2 duration-200 hover:text-primary"
                                                        >
                                  <span
                                      class="h-5 w-0.5 rounded-full bg-primary"
                                  ></span>
                                                            <span>کیف پسرانه</span>
                                                            <i class="i-lucide-chevron-left text-sm"></i>
                                                        </Link>
                                                    </li>
                                                </ul>
                                                <!-- bag menu 4 -->
                                                <ul class="flex flex-col space-y-4">
                                                    <li>
                                                        <Link
                                                            href=""
                                                            class="flex items-center gap-x-2 duration-200 hover:text-primary"
                                                        >
                                  <span
                                      class="h-5 w-0.5 rounded-full bg-primary"
                                  ></span>
                                                            <span>کیف دخترانه</span>
                                                            <i class="i-lucide-chevron-left text-sm"></i>
                                                        </Link>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <!-- make up menu -->
                                        <div class="hidden">
                                            <div class="mb-6">
                                                <Link
                                                    href=""
                                                    class="flex items-center gap-x-1 text-sm text-primary duration-200 hover:text-primary/80"
                                                >
                                                    <span>مشاهده همه</span>
                                                    <i class="i-lucide-chevron-left"></i>
                                                </Link>
                                            </div>

                                            <div class="flex flex-wrap gap-x-14 gap-y-8">
                                                <!-- make up menu 1 -->
                                                <ul class="flex flex-col space-y-4">
                                                    <li>
                                                        <Link
                                                            href=""
                                                            class="flex items-center gap-x-2 duration-200 hover:text-primary"
                                                        >
                                  <span
                                      class="h-5 w-0.5 rounded-full bg-primary"
                                  ></span>
                                                            <span>آرایشی</span>
                                                            <i class="i-lucide-chevron-left text-sm"></i>
                                                        </Link>
                                                    </li>
                                                </ul>
                                                <!-- make up menu 2 -->
                                                <ul class="flex flex-col space-y-4">
                                                    <li>
                                                        <Link
                                                            href=""
                                                            class="flex items-center gap-x-2 duration-200 hover:text-primary"
                                                        >
                                  <span
                                      class="h-5 w-0.5 rounded-full bg-primary"
                                  ></span>
                                                            <span>پوست</span>
                                                            <i class="i-lucide-chevron-left text-sm"></i>
                                                        </Link>
                                                    </li>
                                                </ul>
                                                <!-- make up menu 3 -->
                                                <ul class="flex flex-col space-y-4">
                                                    <li>
                                                        <Link
                                                            href=""
                                                            class="flex items-center gap-x-2 duration-200 hover:text-primary"
                                                        >
                                  <span
                                      class="h-5 w-0.5 rounded-full bg-primary"
                                  ></span>
                                                            <span>مو</span>
                                                            <i class="i-lucide-chevron-left text-sm"></i>
                                                        </Link>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <!-- attar menu -->
                                        <div class="hidden">
                                            <div class="mb-6">
                                                <Link
                                                    href=""
                                                    class="flex items-center gap-x-1 text-sm text-primary duration-200 hover:text-primary/80"
                                                >
                                                    <span>مشاهده همه</span>
                                                    <i class="i-lucide-chevron-left"></i>
                                                </Link>
                                            </div>

                                            <div class="flex flex-wrap gap-x-14 gap-y-8">
                                                <!-- attar menu 1 -->
                                                <ul class="flex flex-col space-y-4">
                                                    <li>
                                                        <Link
                                                            href=""
                                                            class="flex items-center gap-x-2 duration-200 hover:text-primary"
                                                        >
                                  <span
                                      class="h-5 w-0.5 rounded-full bg-primary"
                                  ></span>
                                                            <span>عطر مردانه</span>
                                                            <i class="i-lucide-chevron-left text-sm"></i>
                                                        </Link>
                                                    </li>
                                                </ul>
                                                <!-- attar menu 2 -->
                                                <ul class="flex flex-col space-y-4">
                                                    <li>
                                                        <Link
                                                            href=""
                                                            class="flex items-center gap-x-2 duration-200 hover:text-primary"
                                                        >
                                  <span
                                      class="h-5 w-0.5 rounded-full bg-primary"
                                  ></span>
                                                            <span>عطر زنانه</span>
                                                            <i class="i-lucide-chevron-left text-sm"></i>
                                                        </Link>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </ul>
                    <ul class="desktop-nav-item">
                        <Link href="" class="inline-block px-2 pb-2">
                            چرا Devora
                        </Link>
                    </ul>
                    <ul class="desktop-nav-item" data-color="hsl(var(--warning))">
                        <Link href="" class="inline-block px-2 pb-2">
                            فروش ویژه
                        </Link>
                    </ul>
                    <ul class="desktop-nav-item z-10">
                        <div class="group relative">
                            <div class="flex cursor-pointer gap-2 px-2 pb-2">
                                سایر
                                <div class="text-primary">...</div>
                            </div>
                            <!-- Dropdown -->
                            <div
                                class="absolute right-0 top-full hidden w-40 rounded-b-lg bg-muted group-hover:block"
                            >
                                <ul class="space-y-2">
                                    <li>
                                        <Link
                                            href=""
                                            class="z-10 block rounded-lg px-4 py-3 duration-200 hover:text-primary"
                                        >
                                            تماس با ما
                                        </Link>
                                    </li>
                                    <li>
                                        <Link
                                            href=""
                                            class="z-10 block rounded-lg px-4 py-3 duration-200 hover:text-primary"
                                        >
                                            سوالات متداول
                                        </Link>
                                    </li>
                                    <li>
                                        <Link
                                            href=""
                                            class="z-10 block rounded-lg px-4 py-3 duration-200 hover:text-primary"
                                        >
                                            درباره ما
                                        </Link>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </ul>

                    <!-- Indicator -->
                    <div
                        id="desktopNavbarIndicator"
                        class="absolute bottom-0 end-0 z-0 h-[0.15625rem] w-0 touch-none rounded-full bg-primary transition-all duration-300 ease-[ease]"
                    ></div>
                </nav>
            </div>
        </div>
        <!-- Mobile-->
        <div class="block lg:hidden">
            <!-- Top -->
            <div
                id="headerMobileTop"
                class="container relative inset-x-0 z-30 bg-muted pb-4 pt-2 transition-transform duration-300"
            >
                <div class="flex items-center justify-between">
                    <!-- Image -->
                    <Link href="">
                        <img class="h-6" src="/images/logo.png" alt="Blesser" />
                    </Link>
                    <div class="flex gap-2">
                        <!-- Favorite -->
                        <button
                            type="button"
                            data-drawer-target="favorite-drawer"
                            data-drawer-show="favorite-drawer"
                            data-drawer-placement="bottom"
                            aria-controls="favorite-drawer"
                            class="icon-btn relative h-10 w-10 border-primary"
                        >
                            <div class="i-lucide-heart h-6 w-6"></div>
                            <div
                                class="absolute -right-1.5 -top-1.5 h-5 w-5 items-center justify-center rounded-full bg-primary-btn text-center text-sm leading-6 text-white"
                            >
                                3
                            </div>
                        </button>
                        <!-- Compare -->
                        <button
                            type="button"
                            data-drawer-target="compare-drawer"
                            data-drawer-show="compare-drawer"
                            data-drawer-placement="bottom"
                            aria-controls="compare-drawer"
                            class="icon-btn relative h-10 w-10 border-primary"
                        >
                            <div class="i-lucide-align-horizontal-justify-center h-6 w-6"></div>
                            <div
                                class="absolute -right-1.5 -top-1.5 h-5 w-5 items-center justify-center rounded-full bg-primary-btn text-center text-sm leading-6 text-white"
                            >
                                3
                            </div>
                        </button>

                        <!-- Theme -->
                        <ToggleTheme/>
                    </div>
                </div>
            </div>
            <!-- Bottom -->
            <div class="px-3">
                <div
                    id="headerMobileNavigation"
                    data-onscrollclass="-translate-y-full"
                    class="absolute inset-x-0 top-full flex-grow bg-muted pb-1.5 transition-all duration-200"
                >
                    <div>
                        <div class="container flex items-center">
                            <div
                                @click="mobileSearchUnFocus"
                                id="headerMobileSearchCloseIcon"
                                class="i-lucide-arrow-right h-0 w-0 text-text/80 duration-200"
                            ></div>
                            <div
                                class="group flex w-full items-center overflow-hidden rounded-lg border bg-background pr-2 duration-200 focus-within:border-primary"
                            >
                                <div class="i-carbon-search h-6 w-6 text-text/60"></div>
                                <label for="mobileSearchInput" class="sr-only">
                                    Mobile Search
                                </label>
                                <input
                                    v-model="search"
                                    id="mobileSearchInput"
                                    type="text"
                                    autocomplete="off"
                                    @keyup="mobileSearchOnType"
                                    @focus="mobileSearchOnFocus"
                                    placeholder="جستجو در بلسر"
                                    class="duration-400 h-10 w-full bg-transparent px-2 outline-none placeholder:text-sm placeholder:duration-200 focus:placeholder:-translate-x-2"
                                />
                                <button
                                    id="mobileSearchClearButton"
                                    @click="mobileSearchClearValue"
                                    class="ml-2 hidden h-6 w-6 items-center justify-center rounded-lg border bg-background p-px text-text/60"
                                >
                                    <span class="i-lucide-x h-4 w-4"></span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Search Result -->
            <div id="headerMobileSearchResult" class="relative z-40 hidden px-3">
                <div class="fixed inset-0 mt-[64px] h-[calc(100dvh-64px)] bg-muted">
                    <div class="h-full space-y-6 overflow-y-auto p-5">
                        <!-- Product Result -->
                        <Swiper
                            :free-mode="true"
                            :space-between="10"
                            :breakpoints="{
                                 360: { slidesPerView: 1.5 },
                                 460: { slidesPerView: 2.2 },
                                 640: { slidesPerView: 2.5 },
                                 1024: { slidesPerView: 2.8 },
                                 1380: { slidesPerView: 3.5 }
                            }"
                        >
                            <SwiperSlide v-for="result in searchResults" :key="result.id">
                                <Link
                                    href=""
                                    class="flex items-center gap-x-2 rounded-xl border p-2 hover:border-border/50"
                                >
                                    <img
                                        src="/images/p1.png"
                                        :alt="result.title"
                                        class="h-20 w-20 rounded-lg object-cover"
                                    />
                                    <p class="line-clamp-2 text-text/95">
                                        {{ result.title }}
                                    </p>
                                </Link>
                            </SwiperSlide>
                        </Swiper>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <!-- Mega menu Overlay -->
    <div id="desktop-mega-menu-overlay"
         class="fixed inset-0 z-20 hidden bg-black/40 backdrop-blur-md">
    </div>
</template>

<style scoped>

</style>
