<script setup>
    import Main from "@/Layouts/Main.vue";
    import {Head, Link, router} from "@inertiajs/vue3";
    import {computed, nextTick, onMounted, onUnmounted, reactive, ref, watch} from "vue";
    import {initAllSwipers} from "@/Scripts/swiper.js";
    import ShopPageCategorySlider from "@/Components/ShopPageCategorySlider.vue";
    import {calcDiscount, persianPrice} from "../Scripts/app.js";
    import debounce from "lodash.debounce";
    import Slider from '@vueform/slider'
    import '@vueform/slider/themes/default.css'
    defineOptions({layout: Main});
    const props = defineProps({
        products: Object,
        brands: Object,
        section: String
    });
    const products = computed(() => props.products?.data ?? []);
    const loading = ref(false);
    const filters = reactive({
        sort: null,
        isStock: false,
        lowStock: false,
        price: [0, 100000000],
        brands: []
    });
    const setParams = () => {
        const params = {}
        Object.keys(filters).forEach(key => {
            const value = filters[key];
            if (key === 'price' && value[0] === 0 && value[1] === 100000000){
                return;
            }
            if (key === 'brands' && Array.isArray(value) && value.length) {
                params.brands = value.join(',');
                return;
            }
            if (Array.isArray(value)){
                params[key] = value;
                return;
            }
            if (value !== null && value !== '' && value !== undefined && value !== false){
                params[key] = value;
            }
        });
        return params;
    }
    const applyFilters = debounce(() => {
        router.get(route('shop-page',{section: props.section}),setParams(),{
            preserveState: true,
            preserveScroll: true,
            replace: true,
            only: ['products'],
            onStart: () => loading.value = true,
            onFinish: () => loading.value = false,
        });
    },350);
    const isDesktop = ref(true);
    const setSort = (value) => filters.sort = value;
    watch(
        () => [
            filters.sort,
            filters.isStock,
            filters.lowStock,
            filters.brands
        ],
        () => {
            if (isDesktop.value) {
                applyFilters();
            }
        },
        { deep: true }
    );
    const clearAllFilter = () => {
        Object.assign(filters,{
            sort: null,
            isStock: false,
            lowStock: false,
            price: [0,100000000],
            brands: []
        });
        router.get(route('shop-page',{section: props.section}),{},{
            preserveState: true,
            preserveScroll: true,
            replace: true,
            only: ['products'],
            onStart: () => loading.value = true,
            onFinish: () => loading.value = false,
        });
    }
    const checkScreen = () => {
        isDesktop.value = window.innerWidth >= 768;
    };
    const activeAccordion = ref(null);
    const contentRefs = ref({});
    const setRef = (id, el) => {
        if (el) contentRefs.value[id] = el
    }
    const toggle = async (id) => {
        const el = contentRefs.value[id]
        if (activeAccordion.value === id) {
            el.style.maxHeight = el.scrollHeight + 'px'
            requestAnimationFrame(() => {
                el.style.maxHeight = '0px'
            })
            activeAccordion.value = null
        } else {
            activeAccordion.value = id
            await nextTick()
            el.style.maxHeight = el.scrollHeight + 'px'
        }
    }
    onMounted(()=>{
        initAllSwipers();
        checkScreen();
        window.addEventListener('resize', checkScreen);
    });
    onUnmounted(() => {
        window.removeEventListener('resize', checkScreen);
    });
</script>

<template>
    <Head title="فروشگاه اینترنتی"/>
    <main class="flex-grow bg-background pt-[106px]">
        <div class="container pt-10">
            <!-- Page Title -->
            <Link href="" class="mb-10 inline-block pl-4 text-sm font-medium text-text/60">
                فروشگاه اینترنتی بلسر
            </Link>
            <!-- Categories -->
            <ShopPageCategorySlider/>
            <!-- Mobile Filters -->
            <div class="flex items-center gap-4 lg:hidden">
                <!-- Filter -->
                <button
                    type="button"
                    data-drawer-target="filter-drawer"
                    data-drawer-show="filter-drawer"
                    data-drawer-placement="bottom"
                    aria-controls="filter-drawer"
                    class="flex w-full items-center gap-2 rounded-lg bg-muted px-2 py-2"
                >
                    <div class="i-ion-ios-settings-strong size-6"></div>
                    فیلتر
                </button>
                <!-- Sort -->
                <button
                    type="button"
                    data-drawer-target="sort-drawer"
                    data-drawer-show="sort-drawer"
                    data-drawer-placement="bottom"
                    aria-controls="sort-drawer"
                    class="flex w-full items-center gap-2 rounded-lg bg-muted px-2 py-2"
                >
                    <div class="i-lucide-list-filter size-6"></div>
                    مرتب سازی
                </button>
            </div>
            <div class="grid grid-cols-12 grid-rows-[60px_min(500px,_1fr)] lg:gap-8">
                <!-- Desktop Filters -->
                <div class="col-span-4 row-span-2 hidden lg:block xl:col-span-3">
                    <div class="sticky top-32 mb-4 overflow-hidden rounded-lg bg-muted">
                        <div dir="ltr" class="flex max-h-[calc(90vh_-_100px)] flex-col overflow-y-auto overflow-x-hidden">
                            <!-- Filters Loading Animation -->
                            <div v-if="loading" class="animate-pulse rounded-md bg-secondary min-h-[calc(70vh_-_100px)]"></div>
                            <div v-else dir="rtl">
                                <div class="flex h-full flex-col gap-4">
                                    <div class="flex items-center justify-between p-4 pb-0">
                                        <div class="text-lg font-medium">فیلترها</div>
                                        <button @click="clearAllFilter" class="text-sm text-primary disabled:text-text/60">
                                            لغو فیلترها
                                        </button>
                                    </div>
                                    <!-- Filters -->
                                    <div class="grow overflow-y-auto">
                                        <ul class="divide-y">
                                            <li>
                                                <label
                                                    class="flex cursor-pointer items-center justify-between px-4 py-5"
                                                    for="onlyAvailableDesktop"
                                                >
                                                    <div>فقط کالا های موجود</div>
                                                    <div class="relative inline-flex cursor-pointer items-center">
                                                        <input
                                                            v-model="filters.isStock"
                                                            class="peer sr-only"
                                                            id="onlyAvailableDesktop"
                                                            type="checkbox"
                                                        />
                                                        <div
                                                            class="peer h-6 w-11 rounded-full bg-background after:absolute after:left-[2px] after:top-0.5 after:h-5 after:w-5 after:rounded-full after:bg-muted after:transition-all after:content-[''] peer-checked:bg-primary peer-checked:after:translate-x-full"
                                                        ></div>
                                                    </div>
                                                </label>
                                            </li>
                                            <li>
                                                <label
                                                    class="flex cursor-pointer items-center justify-between px-4 py-5"
                                                    for="onlySpecialDesktop"
                                                >
                                                    <div>فقط کالاهای در حال اتمام</div>
                                                    <div class="relative inline-flex cursor-pointer items-center">
                                                        <input
                                                            v-model="filters.lowStock"
                                                            class="peer sr-only"
                                                            id="onlySpecialDesktop"
                                                            type="checkbox"
                                                        />

                                                        <div
                                                            class="peer h-6 w-11 rounded-full bg-background after:absolute after:left-[2px] after:top-0.5 after:h-5 after:w-5 after:rounded-full after:bg-muted after:transition-all after:content-[''] peer-checked:bg-primary peer-checked:after:translate-x-full"
                                                        ></div>
                                                    </div>
                                                </label>
                                            </li>
                                            <li>
                                                <div class="relative rounded-lg bg-muted">
                                                    <button
                                                        type="button"
                                                        class="w-full px-4 py-5 text-right md:px-6 md:py-5"
                                                        @click="toggle('price')"
                                                    >
                                                        <div class="flex items-center justify-between gap-2 text-sm md:text-base">
                                                            <span> محدوده قیمت </span>
                                                            <div class="min-w-fit">
                                                                <span
                                                                    class="i-lucide-chevron-left duration-300"
                                                                    :style="{
                                                                        transform: activeAccordion === 'price'
                                                                            ? 'rotate(-90deg)'
                                                                            : 'rotate(0deg)'
                                                                    }"
                                                                >
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </button>
                                                    <div
                                                        :ref="el => setRef('price', el)"
                                                        class="overflow-hidden max-h-0 transition-all duration-300">
                                                        <div class="space-y-4 p-4">
                                                            <Slider
                                                                v-model="filters.price"
                                                                :min="0"
                                                                :max="100000000"
                                                                :step="1000"
                                                                :tooltips="false"
                                                                :lazy="false"
                                                                @change="applyFilters"
                                                                direction="rtl"
                                                            />
                                                            <div class="flex items-center justify-between">
                                                                <div class="text-primary">
                                                                    <span class="text-xs font-bold xl:text-sm">
                                                                        {{ Number(filters.price[0]).toLocaleString('fa-IR') }}
                                                                    </span>
                                                                    <span class="text-sm">تومان</span>
                                                                </div>
                                                                <div class="text-primary">
                                                                    <span class="text-xs font-bold xl:text-sm">
                                                                        {{ Number(filters.price[1]).toLocaleString('fa-IR') }}
                                                                    </span>
                                                                    <span class="text-sm">تومان</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="relative rounded-lg bg-muted">
                                                    <button
                                                        type="button"
                                                        class="w-full px-4 py-5 text-right md:px-6 md:py-5"
                                                        @click="toggle('brands')"
                                                    >
                                                        <div class="flex items-center justify-between gap-2 text-sm md:text-base">
                                                            <span> برند ها </span>
                                                            <div class="min-w-fit">
                                                                <span
                                                                    :style="{
                                                                        transform: activeAccordion === 'brands'
                                                                            ? 'rotate(-90deg)'
                                                                            : 'rotate(0deg)'
                                                                    }"
                                                                    class="i-lucide-chevron-left duration-300">
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </button>
                                                    <div
                                                        :ref="el => setRef('brands', el)"
                                                        class="relative max-h-0 overflow-hidden transition-all duration-300"
                                                    >
                                                        <ul class="max-h-40 space-y-2 overflow-y-auto py-3"
                                                        >
                                                            <li v-for="brand in brands">
                                                                <div class="inline-flex w-full items-center">
                                                                    <label
                                                                        class="flex w-full cursor-pointer items-center gap-4 px-4 py-2"
                                                                        for="checkbox-brand-desktop-1"
                                                                    >
                                                                        <div class="relative flex items-center">
                                                                            <input
                                                                                v-model="filters.brands"
                                                                                type="checkbox"
                                                                                class="before:content[''] peer relative h-5 w-5 cursor-pointer appearance-none rounded-md border transition-all before:absolute before:left-2/4 before:top-2/4 before:block before:h-12 before:w-12 before:-translate-x-2/4 before:-translate-y-2/4 before:rounded-full before:opacity-0 before:transition-opacity checked:border-primary-btn checked:bg-primary-btn checked:before:bg-primary-btn hover:before:opacity-10"
                                                                                id="checkbox-brand-desktop-1"
                                                                                :value="brand.id"
                                                                            />
                                                                            <div
                                                                                class="pointer-events-none absolute left-2/4 top-2/4 -translate-x-2/4 -translate-y-2/4 text-white opacity-0 transition-opacity peer-checked:opacity-100"
                                                                            >
                                                                                <div class="i-lucide-check h-4 w-4 stroke-2"></div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="flex w-full items-center justify-between">
                                                                            <span>{{brand.brand_name}}</span>
                                                                            <span>{{brand.brand_slug}}</span>
                                                                        </div>
                                                                    </label>
                                                                </div>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </li>
                                            <li>
                                                <div
                                                    class="relative rounded-lg bg-muted"
                                                    data-accordion-item
                                                >
                                                    <button
                                                        type="button"
                                                        class="w-full px-4 py-5 text-right md:px-6 md:py-5"
                                                        data-accordion-button
                                                    >
                                                        <div
                                                            class="flex items-center justify-between gap-2 text-sm md:text-base"
                                                        >
                                                            <span> رنگ ها </span>
                                                            <div class="min-w-fit">
                                    <span
                                        class="i-lucide-chevron-left duration-300"
                                        data-accordion-chevron
                                    ></span>
                                                            </div>
                                                        </div>
                                                    </button>
                                                    <div
                                                        class="relative max-h-0 overflow-hidden transition-all duration-300"
                                                        data-accordion-content
                                                    >
                                                        <div
                                                            data-search-item-input-wrapper
                                                            class="mb-4 px-4"
                                                        >
                                                            <input
                                                                class="w-full rounded-lg border bg-transparent px-4 py-2 outline-none duration-300 placeholder:duration-300 focus:border-primary focus:placeholder:-translate-x-2"
                                                                type="text"
                                                                placeholder="جستجوی رنگ ..."
                                                            />
                                                        </div>
                                                        <ul
                                                            data-search-items
                                                            class="max-h-40 space-y-2 overflow-y-auto py-3"
                                                        >
                                                            <li>
                                                                <div
                                                                    class="inline-flex w-full items-center"
                                                                >
                                                                    <label
                                                                        class="flex w-full cursor-pointer items-center gap-4 px-4 py-2"
                                                                        for="checkbox-color-desktop-1"
                                                                        data-ripple-dark="true"
                                                                    >
                                                                        <div class="relative flex items-center">
                                                                            <input
                                                                                name="brand-filter"
                                                                                type="checkbox"
                                                                                class="before:content[''] peer relative h-5 w-5 cursor-pointer appearance-none rounded-md border transition-all before:absolute before:left-2/4 before:top-2/4 before:block before:h-12 before:w-12 before:-translate-x-2/4 before:-translate-y-2/4 before:rounded-full before:opacity-0 before:transition-opacity checked:border-primary-btn checked:bg-primary-btn checked:before:bg-primary-btn hover:before:opacity-10"
                                                                                id="checkbox-color-desktop-1"
                                                                            />
                                                                            <div
                                                                                class="pointer-events-none absolute left-2/4 top-2/4 -translate-x-2/4 -translate-y-2/4 text-white opacity-0 transition-opacity peer-checked:opacity-100"
                                                                            >
                                                                                <div
                                                                                    class="i-lucide-check h-4 w-4 stroke-2"
                                                                                ></div>
                                                                            </div>
                                                                        </div>
                                                                        <div
                                                                            class="flex w-full items-center justify-between"
                                                                        >
                                                                            <span data-searchable> قرمز </span>
                                                                            <span
                                                                                class="size-6 rounded-full border"
                                                                                style="background: red"
                                                                            >
                                          </span>
                                                                        </div>
                                                                    </label>
                                                                </div>
                                                            </li>
                                                            <li>
                                                                <div
                                                                    class="inline-flex w-full items-center"
                                                                >
                                                                    <label
                                                                        class="flex w-full cursor-pointer items-center gap-4 px-4 py-2"
                                                                        for="checkbox-color-desktop-2"
                                                                        data-ripple-dark="true"
                                                                    >
                                                                        <div class="relative flex items-center">
                                                                            <input
                                                                                name="brand-filter"
                                                                                type="checkbox"
                                                                                class="before:content[''] peer relative h-5 w-5 cursor-pointer appearance-none rounded-md border transition-all before:absolute before:left-2/4 before:top-2/4 before:block before:h-12 before:w-12 before:-translate-x-2/4 before:-translate-y-2/4 before:rounded-full before:opacity-0 before:transition-opacity checked:border-primary-btn checked:bg-primary-btn checked:before:bg-primary-btn hover:before:opacity-10"
                                                                                id="checkbox-color-desktop-2"
                                                                            />
                                                                            <div
                                                                                class="pointer-events-none absolute left-2/4 top-2/4 -translate-x-2/4 -translate-y-2/4 text-white opacity-0 transition-opacity peer-checked:opacity-100"
                                                                            >
                                                                                <div
                                                                                    class="i-lucide-check h-4 w-4 stroke-2"
                                                                                ></div>
                                                                            </div>
                                                                        </div>
                                                                        <div
                                                                            class="flex w-full items-center justify-between"
                                                                        >
                                                                            <span data-searchable> سبز </span>
                                                                            <span
                                                                                class="size-6 rounded-full border"
                                                                                style="background: green"
                                                                            >
                                          </span>
                                                                        </div>
                                                                    </label>
                                                                </div>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </li>
                                            <li>
                                                <div
                                                    class="relative rounded-lg bg-muted"
                                                    data-accordion-item
                                                >
                                                    <button
                                                        type="button"
                                                        class="w-full px-4 py-5 text-right md:px-6 md:py-5"
                                                        data-accordion-button
                                                    >
                                                        <div
                                                            class="flex items-center justify-between gap-2 text-sm md:text-base"
                                                        >
                                                            <span> سایز ها </span>
                                                            <div class="min-w-fit">
                                    <span
                                        class="i-lucide-chevron-left duration-300"
                                        data-accordion-chevron
                                    ></span>
                                                            </div>
                                                        </div>
                                                    </button>
                                                    <div
                                                        class="relative max-h-0 overflow-hidden transition-all duration-300"
                                                        data-accordion-content
                                                    >
                                                        <div
                                                            data-search-item-input-wrapper
                                                            class="mb-4 px-4"
                                                        >
                                                            <input
                                                                class="w-full rounded-lg border bg-transparent px-4 py-2 outline-none duration-300 placeholder:duration-300 focus:border-primary focus:placeholder:-translate-x-2"
                                                                type="text"
                                                                placeholder="جستجوی سایز ..."
                                                            />
                                                        </div>
                                                        <ul
                                                            data-search-items
                                                            class="max-h-40 space-y-2 overflow-y-auto py-3"
                                                        >
                                                            <li>
                                                                <div
                                                                    class="inline-flex w-full items-center"
                                                                >
                                                                    <label
                                                                        class="flex w-full cursor-pointer items-center gap-4 px-4 py-2"
                                                                        for="checkbox-size-desktop-1"
                                                                        data-ripple-dark="true"
                                                                    >
                                                                        <div class="relative flex items-center">
                                                                            <input
                                                                                name="brand-filter"
                                                                                type="checkbox"
                                                                                class="before:content[''] peer relative h-5 w-5 cursor-pointer appearance-none rounded-md border transition-all before:absolute before:left-2/4 before:top-2/4 before:block before:h-12 before:w-12 before:-translate-x-2/4 before:-translate-y-2/4 before:rounded-full before:opacity-0 before:transition-opacity checked:border-primary-btn checked:bg-primary-btn checked:before:bg-primary-btn hover:before:opacity-10"
                                                                                id="checkbox-size-desktop-1"
                                                                            />
                                                                            <div
                                                                                class="pointer-events-none absolute left-2/4 top-2/4 -translate-x-2/4 -translate-y-2/4 text-white opacity-0 transition-opacity peer-checked:opacity-100"
                                                                            >
                                                                                <div
                                                                                    class="i-lucide-check h-4 w-4 stroke-2"
                                                                                ></div>
                                                                            </div>
                                                                        </div>
                                                                        <div
                                                                            class="flex w-full items-center justify-between"
                                                                        >
                                                                            <span data-searchable> 43 </span>
                                                                        </div>
                                                                    </label>
                                                                </div>
                                                            </li>
                                                            <li>
                                                                <div
                                                                    class="inline-flex w-full items-center"
                                                                >
                                                                    <label
                                                                        class="flex w-full cursor-pointer items-center gap-4 px-4 py-2"
                                                                        for="checkbox-size-desktop-2"
                                                                        data-ripple-dark="true"
                                                                    >
                                                                        <div class="relative flex items-center">
                                                                            <input
                                                                                name="brand-filter"
                                                                                type="checkbox"
                                                                                class="before:content[''] peer relative h-5 w-5 cursor-pointer appearance-none rounded-md border transition-all before:absolute before:left-2/4 before:top-2/4 before:block before:h-12 before:w-12 before:-translate-x-2/4 before:-translate-y-2/4 before:rounded-full before:opacity-0 before:transition-opacity checked:border-primary-btn checked:bg-primary-btn checked:before:bg-primary-btn hover:before:opacity-10"
                                                                                id="checkbox-size-desktop-2"
                                                                            />
                                                                            <div
                                                                                class="pointer-events-none absolute left-2/4 top-2/4 -translate-x-2/4 -translate-y-2/4 text-white opacity-0 transition-opacity peer-checked:opacity-100"
                                                                            >
                                                                                <div
                                                                                    class="i-lucide-check h-4 w-4 stroke-2"
                                                                                ></div>
                                                                            </div>
                                                                        </div>
                                                                        <div
                                                                            class="flex w-full items-center justify-between"
                                                                        >
                                                                            <span data-searchable> 44 </span>
                                                                        </div>
                                                                    </label>
                                                                </div>
                                                            </li>
                                                            <li>
                                                                <div
                                                                    class="inline-flex w-full items-center"
                                                                >
                                                                    <label
                                                                        class="flex w-full cursor-pointer items-center gap-4 px-4 py-2"
                                                                        for="checkbox-size-desktop-3"
                                                                        data-ripple-dark="true"
                                                                    >
                                                                        <div class="relative flex items-center">
                                                                            <input
                                                                                name="brand-filter"
                                                                                type="checkbox"
                                                                                class="before:content[''] peer relative h-5 w-5 cursor-pointer appearance-none rounded-md border transition-all before:absolute before:left-2/4 before:top-2/4 before:block before:h-12 before:w-12 before:-translate-x-2/4 before:-translate-y-2/4 before:rounded-full before:opacity-0 before:transition-opacity checked:border-primary-btn checked:bg-primary-btn checked:before:bg-primary-btn hover:before:opacity-10"
                                                                                id="checkbox-size-desktop-3"
                                                                            />
                                                                            <div
                                                                                class="pointer-events-none absolute left-2/4 top-2/4 -translate-x-2/4 -translate-y-2/4 text-white opacity-0 transition-opacity peer-checked:opacity-100"
                                                                            >
                                                                                <div
                                                                                    class="i-lucide-check h-4 w-4 stroke-2"
                                                                                ></div>
                                                                            </div>
                                                                        </div>
                                                                        <div
                                                                            class="flex w-full items-center justify-between"
                                                                        >
                                                                            <span data-searchable> M </span>
                                                                        </div>
                                                                    </label>
                                                                </div>
                                                            </li>
                                                            <li>
                                                                <div
                                                                    class="inline-flex w-full items-center"
                                                                >
                                                                    <label
                                                                        class="flex w-full cursor-pointer items-center gap-4 px-4 py-2"
                                                                        for="checkbox-size-desktop-4"
                                                                        data-ripple-dark="true"
                                                                    >
                                                                        <div class="relative flex items-center">
                                                                            <input
                                                                                name="brand-filter"
                                                                                type="checkbox"
                                                                                class="before:content[''] peer relative h-5 w-5 cursor-pointer appearance-none rounded-md border transition-all before:absolute before:left-2/4 before:top-2/4 before:block before:h-12 before:w-12 before:-translate-x-2/4 before:-translate-y-2/4 before:rounded-full before:opacity-0 before:transition-opacity checked:border-primary-btn checked:bg-primary-btn checked:before:bg-primary-btn hover:before:opacity-10"
                                                                                id="checkbox-size-desktop-4"
                                                                            />
                                                                            <div
                                                                                class="pointer-events-none absolute left-2/4 top-2/4 -translate-x-2/4 -translate-y-2/4 text-white opacity-0 transition-opacity peer-checked:opacity-100"
                                                                            >
                                                                                <div
                                                                                    class="i-lucide-check h-4 w-4 stroke-2"
                                                                                ></div>
                                                                            </div>
                                                                        </div>
                                                                        <div
                                                                            class="flex w-full items-center justify-between"
                                                                        >
                                                                            <span data-searchable> L </span>
                                                                        </div>
                                                                    </label>
                                                                </div>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>

                                    <!-- Confirm -->
                                    <!--                                    <div class="p-4">-->
                                    <!--                                        <button type="button" data-drawer-hide="filter-drawer"-->
                                    <!--                                                class="btn-primary w-full py-2">-->
                                    <!--                                            نمایش 300 کالا-->
                                    <!--                                        </button>-->
                                    <!--                                    </div>-->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-span-12 space-y-4 lg:col-span-8 xl:col-span-9">
                    <!-- Desktop Sort -->
                    <div class="hidden lg:block">
                        <div
                            class="flex h-14 items-center gap-x-2 rounded-lg bg-muted px-2 shadow lg:px-4"
                        >
                            <div class="flex items-center gap-x-2 text-sm lg:text-base">
                                <div class="i-lucide-list-filter size-6"></div>
                                <p>مرتب سازی بر اساس</p>
                            </div>
                            <button
                                @click="setSort('newest')"
                                class="rounded-lg px-1 py-1.5 text-sm hover:text-primary duration-200 lg:px-4 lg:text-base"
                                :class="filters.sort === 'newest' ? 'bg-primary/15 text-primary' : ''"
                            >
                                جدید ترین
                            </button>
                            <button
                                @click="setSort('top-sellers')"
                                class="rounded-lg px-1 py-1.5 text-sm duration-200 hover:text-primary lg:px-4 lg:text-base"
                                :class="filters.sort === 'top-sellers' ? 'bg-primary/15 text-primary' : ''"
                            >
                                پرفروش ترین
                            </button>
                            <button
                                @click="setSort('highest')"
                                class="rounded-lg px-1 py-1.5 text-sm duration-200 hover:text-primary lg:px-4 lg:text-base"
                                :class="filters.sort === 'highest' ? 'bg-primary/15 text-primary' : ''"
                            >
                                گران ترین
                            </button>
                            <button
                                @click="setSort('lowest')"
                                class="rounded-lg px-1 py-1.5 text-sm duration-200 hover:text-primary lg:px-4 lg:text-base"
                                :class="filters.sort === 'lowest' ? 'bg-primary/15 text-primary' : ''"
                            >
                                ارزان ترین
                            </button>
                        </div>
                    </div>
                    <!-- Empty Search Result -->
                    <div v-if="products.length === 0" class="flex flex-col gap-y-4 items-center justify-center text-text">
                        <div class="i-ic-outline-search-off size-24"></div>
                        <div class="text-2xl"> محصولی یافت نشد!</div>
                    </div>
                    <!-- Loading Product Card-->
                    <div v-if="loading" class="grid grid-cols-2 gap-2 gap-y-2 xs:gap-4 sm:grid-cols-3 lg:grid-cols-3 xl:grid-cols-4">
                        <div class="relative bg-muted rounded-xl overflow-hidden"
                             v-for="i in 12"
                             :key="i"
                        >
                            <div class="flex flex-col">
                                <div class="mb-4 p-2 lg:p-4 bg-secondary flex justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                         fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                         stroke-linejoin="round"
                                         class="lucide lucide-image-icon w-full h-auto max-w-50 max-h-50 text-text/60/10 animate-pulse">
                                        <rect width="18" height="18" x="3" y="3" rx="2" ry="2"></rect>
                                        <circle cx="9" cy="9" r="2"></circle>
                                        <path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"></path>
                                    </svg>
                                </div>
                                <div class="px-2 lg:px-4 flex flex-col justify-between gap-3 h-10 lg:h-12">
                                    <div class="animate-pulse rounded-md bg-background h-full"></div>
                                    <div class="animate-pulse rounded-md bg-background h-full"></div>
                                </div>
                                <div class="flex flex-col px-2 lg:px-4">
                                    <div class="h-5 flex justify-end items-center">
                                        <div class="animate-pulse rounded-md bg-background h-2 w-10"></div>
                                    </div>
                                    <div class="flex justify-end items-center">
                                        <div class="animate-pulse rounded-md bg-background h-5 w-2/3"></div>
                                    </div>
                                    <div class="h-8 flex justify-center items-center">
                                        <div class="animate-pulse rounded-md bg-background h-2 w-full"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div v-else class="grid grid-cols-2 gap-2 gap-y-2 xs:gap-4 sm:grid-cols-3 lg:grid-cols-3 xl:grid-cols-4">
                        <!-- Search Result -->
                        <div
                            v-for="product in products"
                            :key="product.id"
                            class="border-gradient relative rounded-[--product-card-radius] p-px [--product-card-radius:theme(borderRadius.2xl)] before:absolute before:-inset-px before:h-[calc(100%+2px)] before:w-[calc(100%+2px)] before:rounded-[--product-card-radius] before:content-['']"
                        >
                            <Link :href="route('product-details',{id:product.id,slug:product.slug})" class="relative block overflow-hidden rounded-[calc(var(--product-card-radius)-1px)] bg-muted">
                                <div class="mb-4 bg-secondary p-2 lg:p-4">
                                    <!-- Percentage -->
                                    <div v-if="product.discount > 0" class="absolute right-2 top-0 rounded-b-full bg-warning px-1 py-1.5 text-center text-sm font-medium text-white md:text-base">
                                        {{product.discount}}%
                                    </div>
                                    <!-- Image -->
                                    <img
                                        src="/images/images (6).avif"
                                        alt="Blesser"
                                        class="aspect-[1/1] w-full rounded-xl object-cover"
                                    />
                                </div>
                                <div class="mb-1 px-2 lg:px-4">
                                    <p class="line-clamp-2 h-10 text-sm xs:h-12 xs:text-base">
                                        {{product.title}}
                                    </p>
                                    <div class="gap-x-1 text-end font-bold text-primary">
                                        <div class="h-5 text-end text-sm text-text/50 xs:text-base">
                                            <del v-if="product.discount > 0">{{persianPrice(product.price)}}</del>
                                        </div>
                                        <span class="text-sm xs:text-base">{{persianPrice(calcDiscount(product.price,product.discount))}}</span>
                                        <span class="text-sm font-light">تومان</span>
                                    </div>
                                </div>
                                <div class="h-8 px-2 lg:px-4">
                                    <!-- Countdown -->
                                    <div
                                        class="product-special-timer text-end text-sm text-warning"
                                        dir="ltr"
                                        data-expire-date="2024-12-01T00:00:00"
                                    ></div>

                                    <!-- Proccess Bar -->
                                    <div class="h-1 w-full rounded-full bg-secondary" dir="ltr">
                                        <div
                                            class="progress-bar h-1 rounded-full bg-warning transition-all duration-1000"
                                            data-start-date="2024-05-01T00:00:00"
                                            data-expire-date="2024-12-01T00:00:00"
                                        ></div>
                                    </div>
                                </div>
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <!-- Drawers -->
    <div
        id="filter-drawer"
        class="fixed inset-x-0 bottom-0 z-40 h-[90dvh] w-full translate-y-full overflow-y-auto rounded-t-xl border-t bg-muted transition-transform duration-500"
        tabindex="-1"
        aria-labelledby="filter-drawer"
    >
        <div class="flex h-full flex-col gap-4">
            <div class="flex items-center justify-between p-4">
                <div class="text-lg font-medium">فیلترها</div>
                <button class="text-sm text-primary disabled:text-text/60">
                    لغو فیلترها
                </button>
            </div>
            <!-- Filters -->
            <div class="grow overflow-y-auto">
                <ul class="divide-y">
                    <li>
                        <label
                            class="flex cursor-pointer items-center justify-between px-4 py-5"
                            for="onlyAvailableMobile"
                        >
                            <div>فقط کالا های موجود</div>
                            <div class="relative inline-flex cursor-pointer items-center">
                                <input
                                    class="peer sr-only"
                                    id="onlyAvailableMobile"
                                    type="checkbox"
                                />

                                <div
                                    class="peer h-6 w-11 rounded-full bg-background after:absolute after:left-[2px] after:top-0.5 after:h-5 after:w-5 after:rounded-full after:bg-muted after:transition-all after:content-[''] peer-checked:bg-primary peer-checked:after:translate-x-full"
                                ></div>
                            </div>
                        </label>
                    </li>
                    <li>
                        <label
                            class="flex cursor-pointer items-center justify-between px-4 py-5"
                            for="onlySpecialMobile"
                        >
                            <div>فقط کالا های فروش ویژه</div>
                            <div class="relative inline-flex cursor-pointer items-center">
                                <input
                                    class="peer sr-only"
                                    id="onlySpecialMobile"
                                    type="checkbox"
                                />

                                <div
                                    class="peer h-6 w-11 rounded-full bg-background after:absolute after:left-[2px] after:top-0.5 after:h-5 after:w-5 after:rounded-full after:bg-muted after:transition-all after:content-[''] peer-checked:bg-primary peer-checked:after:translate-x-full"
                                ></div>
                            </div>
                        </label>
                    </li>
                    <li>
                        <div class="relative rounded-lg bg-muted" data-accordion-item>
                            <button
                                type="button"
                                class="w-full px-4 py-5 text-right md:px-6 md:py-5"
                                data-accordion-button
                            >
                                <div
                                    class="flex items-center justify-between gap-2 text-sm md:text-base"
                                >
                                    <span> محدوده قیمت </span>
                                    <div class="min-w-fit">
                      <span
                          class="i-lucide-chevron-left duration-300"
                          data-accordion-chevron
                      ></span>
                                    </div>
                                </div>
                            </button>
                            <div
                                class="relative max-h-0 overflow-hidden transition-all duration-300"
                                data-accordion-content
                            >
                                <div class="space-y-4 p-4">
                                    <div data-id="shop-price-slider"></div>
                                    <div class="flex items-center justify-between">
                                        <div class="text-primary">
                        <span
                            class="text-xs font-bold xl:text-sm"
                            data-id="shop-price-slider-min"
                        >
                        </span>
                                            <span class="text-sm">تومان</span>
                                        </div>
                                        <div class="text-primary">
                        <span
                            class="text-xs font-bold xl:text-sm"
                            data-id="shop-price-slider-max"
                        >
                        </span>
                                            <span class="text-sm">تومان</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>
                    <li>
                        <div class="relative rounded-lg bg-muted" data-accordion-item>
                            <button
                                type="button"
                                class="w-full px-4 py-5 text-right md:px-6 md:py-5"
                                data-accordion-button
                            >
                                <div
                                    class="flex items-center justify-between gap-2 text-sm md:text-base"
                                >
                                    <span> جنسیت </span>
                                    <div class="min-w-fit">
                      <span
                          class="i-lucide-chevron-left duration-300"
                          data-accordion-chevron
                      ></span>
                                    </div>
                                </div>
                            </button>
                            <div
                                class="relative max-h-0 overflow-hidden transition-all duration-300"
                                data-accordion-content
                            >
                                <ul class="space-y-2 py-3">
                                    <li>
                                        <div class="inline-flex w-full items-center">
                                            <label
                                                class="flex w-full cursor-pointer items-center gap-4 px-4 py-2"
                                                for="checkbox-male"
                                                data-ripple-dark="true"
                                            >
                                                <div class="relative flex items-center">
                                                    <input
                                                        name="gender-filter"
                                                        type="checkbox"
                                                        class="before:content[''] peer relative h-5 w-5 cursor-pointer appearance-none rounded-md border transition-all before:absolute before:left-2/4 before:top-2/4 before:block before:h-12 before:w-12 before:-translate-x-2/4 before:-translate-y-2/4 before:rounded-full before:opacity-0 before:transition-opacity checked:border-primary-btn checked:bg-primary-btn checked:before:bg-primary-btn hover:before:opacity-10"
                                                        id="checkbox-male"
                                                    />
                                                    <div
                                                        class="pointer-events-none absolute left-2/4 top-2/4 -translate-x-2/4 -translate-y-2/4 text-white opacity-0 transition-opacity peer-checked:opacity-100"
                                                    >
                                                        <div
                                                            class="i-lucide-check h-4 w-4 stroke-2"
                                                        ></div>
                                                    </div>
                                                </div>
                                                مردانه
                                            </label>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="inline-flex w-full items-center">
                                            <label
                                                class="flex w-full cursor-pointer items-center gap-4 px-4 py-2"
                                                for="checkbox-female"
                                                data-ripple-dark="true"
                                            >
                                                <div class="relative flex items-center">
                                                    <input
                                                        type="checkbox"
                                                        name="gender-filter"
                                                        class="before:content[''] peer relative h-5 w-5 cursor-pointer appearance-none rounded-md border transition-all before:absolute before:left-2/4 before:top-2/4 before:block before:h-12 before:w-12 before:-translate-x-2/4 before:-translate-y-2/4 before:rounded-full before:opacity-0 before:transition-opacity checked:border-primary-btn checked:bg-primary-btn checked:before:bg-primary-btn hover:before:opacity-10"
                                                        id="checkbox-female"
                                                    />
                                                    <div
                                                        class="pointer-events-none absolute left-2/4 top-2/4 -translate-x-2/4 -translate-y-2/4 text-white opacity-0 transition-opacity peer-checked:opacity-100"
                                                    >
                                                        <div
                                                            class="i-lucide-check h-4 w-4 stroke-2"
                                                        ></div>
                                                    </div>
                                                </div>
                                                زنانه
                                            </label>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </li>
                    <li>
                        <div class="relative rounded-lg bg-muted" data-accordion-item>
                            <button
                                type="button"
                                class="w-full px-4 py-5 text-right md:px-6 md:py-5"
                                data-accordion-button
                            >
                                <div
                                    class="flex items-center justify-between gap-2 text-sm md:text-base"
                                >
                                    <span> برند ها </span>
                                    <div class="min-w-fit">
                      <span
                          class="i-lucide-chevron-left duration-300"
                          data-accordion-chevron
                      ></span>
                                    </div>
                                </div>
                            </button>
                            <div
                                class="relative max-h-0 overflow-hidden transition-all duration-300"
                                data-accordion-content
                            >
                                <div data-search-item-input-wrapper class="mb-4 px-4">
                                    <input
                                        class="w-full rounded-lg border bg-transparent px-4 py-2 outline-none duration-300 placeholder:duration-300 focus:border-primary focus:placeholder:-translate-x-2"
                                        type="text"
                                        placeholder="جستجوی برند ..."
                                    />
                                </div>
                                <ul
                                    data-search-items
                                    class="max-h-40 space-y-2 overflow-y-auto py-3"
                                >
                                    <li>
                                        <div class="inline-flex w-full items-center">
                                            <label
                                                class="flex w-full cursor-pointer items-center gap-4 px-4 py-2"
                                                for="checkbox-brand-1"
                                                data-ripple-dark="true"
                                            >
                                                <div class="relative flex items-center">
                                                    <input
                                                        name="brand-filter"
                                                        type="checkbox"
                                                        class="before:content[''] peer relative h-5 w-5 cursor-pointer appearance-none rounded-md border transition-all before:absolute before:left-2/4 before:top-2/4 before:block before:h-12 before:w-12 before:-translate-x-2/4 before:-translate-y-2/4 before:rounded-full before:opacity-0 before:transition-opacity checked:border-primary-btn checked:bg-primary-btn checked:before:bg-primary-btn hover:before:opacity-10"
                                                        id="checkbox-brand-1"
                                                    />
                                                    <div
                                                        class="pointer-events-none absolute left-2/4 top-2/4 -translate-x-2/4 -translate-y-2/4 text-white opacity-0 transition-opacity peer-checked:opacity-100"
                                                    >
                                                        <div
                                                            class="i-lucide-check h-4 w-4 stroke-2"
                                                        ></div>
                                                    </div>
                                                </div>
                                                <div class="flex w-full items-center justify-between">
                                                    <span data-searchable> نایک </span>
                                                    <span data-searchable> Nike </span>
                                                </div>
                                            </label>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="inline-flex w-full items-center">
                                            <label
                                                class="flex w-full cursor-pointer items-center gap-4 px-4 py-2"
                                                for="checkbox-brand-2"
                                                data-ripple-dark="true"
                                            >
                                                <div class="relative flex items-center">
                                                    <input
                                                        name="brand-filter"
                                                        type="checkbox"
                                                        class="before:content[''] peer relative h-5 w-5 cursor-pointer appearance-none rounded-md border transition-all before:absolute before:left-2/4 before:top-2/4 before:block before:h-12 before:w-12 before:-translate-x-2/4 before:-translate-y-2/4 before:rounded-full before:opacity-0 before:transition-opacity checked:border-primary-btn checked:bg-primary-btn checked:before:bg-primary-btn hover:before:opacity-10"
                                                        id="checkbox-brand-2"
                                                    />
                                                    <div
                                                        class="pointer-events-none absolute left-2/4 top-2/4 -translate-x-2/4 -translate-y-2/4 text-white opacity-0 transition-opacity peer-checked:opacity-100"
                                                    >
                                                        <div
                                                            class="i-lucide-check h-4 w-4 stroke-2"
                                                        ></div>
                                                    </div>
                                                </div>
                                                <div class="flex w-full items-center justify-between">
                                                    <span data-searchable> آدیداس </span>
                                                    <span data-searchable> Adidas </span>
                                                </div>
                                            </label>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="inline-flex w-full items-center">
                                            <label
                                                class="flex w-full cursor-pointer items-center gap-4 px-4 py-2"
                                                for="checkbox-brand-3"
                                                data-ripple-dark="true"
                                            >
                                                <div class="relative flex items-center">
                                                    <input
                                                        name="brand-filter"
                                                        type="checkbox"
                                                        class="before:content[''] peer relative h-5 w-5 cursor-pointer appearance-none rounded-md border transition-all before:absolute before:left-2/4 before:top-2/4 before:block before:h-12 before:w-12 before:-translate-x-2/4 before:-translate-y-2/4 before:rounded-full before:opacity-0 before:transition-opacity checked:border-primary-btn checked:bg-primary-btn checked:before:bg-primary-btn hover:before:opacity-10"
                                                        id="checkbox-brand-3"
                                                    />
                                                    <div
                                                        class="pointer-events-none absolute left-2/4 top-2/4 -translate-x-2/4 -translate-y-2/4 text-white opacity-0 transition-opacity peer-checked:opacity-100"
                                                    >
                                                        <div
                                                            class="i-lucide-check h-4 w-4 stroke-2"
                                                        ></div>
                                                    </div>
                                                </div>
                                                <div class="flex w-full items-center justify-between">
                                                    <span data-searchable> نیوبالانس </span>
                                                    <span data-searchable> New balance </span>
                                                </div>
                                            </label>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="inline-flex w-full items-center">
                                            <label
                                                class="flex w-full cursor-pointer items-center gap-4 px-4 py-2"
                                                for="checkbox-brand-4"
                                                data-ripple-dark="true"
                                            >
                                                <div class="relative flex items-center">
                                                    <input
                                                        name="brand-filter"
                                                        type="checkbox"
                                                        class="before:content[''] peer relative h-5 w-5 cursor-pointer appearance-none rounded-md border transition-all before:absolute before:left-2/4 before:top-2/4 before:block before:h-12 before:w-12 before:-translate-x-2/4 before:-translate-y-2/4 before:rounded-full before:opacity-0 before:transition-opacity checked:border-primary-btn checked:bg-primary-btn checked:before:bg-primary-btn hover:before:opacity-10"
                                                        id="checkbox-brand-4"
                                                    />
                                                    <div
                                                        class="pointer-events-none absolute left-2/4 top-2/4 -translate-x-2/4 -translate-y-2/4 text-white opacity-0 transition-opacity peer-checked:opacity-100"
                                                    >
                                                        <div
                                                            class="i-lucide-check h-4 w-4 stroke-2"
                                                        ></div>
                                                    </div>
                                                </div>
                                                <div class="flex w-full items-center justify-between">
                                                    <span data-searchable> پوما </span>
                                                    <span data-searchable> Puma </span>
                                                </div>
                                            </label>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </li>
                    <li>
                        <div class="relative rounded-lg bg-muted" data-accordion-item>
                            <button
                                type="button"
                                class="w-full px-4 py-5 text-right md:px-6 md:py-5"
                                data-accordion-button
                            >
                                <div
                                    class="flex items-center justify-between gap-2 text-sm md:text-base"
                                >
                                    <span> رنگ ها </span>
                                    <div class="min-w-fit">
                      <span
                          class="i-lucide-chevron-left duration-300"
                          data-accordion-chevron
                      ></span>
                                    </div>
                                </div>
                            </button>
                            <div
                                class="relative max-h-0 overflow-hidden transition-all duration-300"
                                data-accordion-content
                            >
                                <div data-search-item-input-wrapper class="mb-4 px-4">
                                    <input
                                        class="w-full rounded-lg border bg-transparent px-4 py-2 outline-none duration-300 placeholder:duration-300 focus:border-primary focus:placeholder:-translate-x-2"
                                        type="text"
                                        placeholder="جستجوی رنگ ..."
                                    />
                                </div>
                                <ul
                                    data-search-items
                                    class="max-h-40 space-y-2 overflow-y-auto py-3"
                                >
                                    <li>
                                        <div class="inline-flex w-full items-center">
                                            <label
                                                class="flex w-full cursor-pointer items-center gap-4 px-4 py-2"
                                                for="checkbox-color-1"
                                                data-ripple-dark="true"
                                            >
                                                <div class="relative flex items-center">
                                                    <input
                                                        name="brand-filter"
                                                        type="checkbox"
                                                        class="before:content[''] peer relative h-5 w-5 cursor-pointer appearance-none rounded-md border transition-all before:absolute before:left-2/4 before:top-2/4 before:block before:h-12 before:w-12 before:-translate-x-2/4 before:-translate-y-2/4 before:rounded-full before:opacity-0 before:transition-opacity checked:border-primary-btn checked:bg-primary-btn checked:before:bg-primary-btn hover:before:opacity-10"
                                                        id="checkbox-color-1"
                                                    />
                                                    <div
                                                        class="pointer-events-none absolute left-2/4 top-2/4 -translate-x-2/4 -translate-y-2/4 text-white opacity-0 transition-opacity peer-checked:opacity-100"
                                                    >
                                                        <div
                                                            class="i-lucide-check h-4 w-4 stroke-2"
                                                        ></div>
                                                    </div>
                                                </div>
                                                <div class="flex w-full items-center justify-between">
                                                    <span data-searchable> قرمز </span>
                                                    <span
                                                        class="size-6 rounded-full border"
                                                        style="background: red"
                                                    >
                            </span>
                                                </div>
                                            </label>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="inline-flex w-full items-center">
                                            <label
                                                class="flex w-full cursor-pointer items-center gap-4 px-4 py-2"
                                                for="checkbox-color-2"
                                                data-ripple-dark="true"
                                            >
                                                <div class="relative flex items-center">
                                                    <input
                                                        name="brand-filter"
                                                        type="checkbox"
                                                        class="before:content[''] peer relative h-5 w-5 cursor-pointer appearance-none rounded-md border transition-all before:absolute before:left-2/4 before:top-2/4 before:block before:h-12 before:w-12 before:-translate-x-2/4 before:-translate-y-2/4 before:rounded-full before:opacity-0 before:transition-opacity checked:border-primary-btn checked:bg-primary-btn checked:before:bg-primary-btn hover:before:opacity-10"
                                                        id="checkbox-color-2"
                                                    />
                                                    <div
                                                        class="pointer-events-none absolute left-2/4 top-2/4 -translate-x-2/4 -translate-y-2/4 text-white opacity-0 transition-opacity peer-checked:opacity-100"
                                                    >
                                                        <div
                                                            class="i-lucide-check h-4 w-4 stroke-2"
                                                        ></div>
                                                    </div>
                                                </div>
                                                <div class="flex w-full items-center justify-between">
                                                    <span data-searchable> سبز </span>
                                                    <span
                                                        class="size-6 rounded-full border"
                                                        style="background: green"
                                                    >
                            </span>
                                                </div>
                                            </label>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </li>
                    <li>
                        <div class="relative rounded-lg bg-muted" data-accordion-item>
                            <button
                                type="button"
                                class="w-full px-4 py-5 text-right md:px-6 md:py-5"
                                data-accordion-button
                            >
                                <div
                                    class="flex items-center justify-between gap-2 text-sm md:text-base"
                                >
                                    <span> سایز ها </span>
                                    <div class="min-w-fit">
                      <span
                          class="i-lucide-chevron-left duration-300"
                          data-accordion-chevron
                      ></span>
                                    </div>
                                </div>
                            </button>
                            <div
                                class="relative max-h-0 overflow-hidden transition-all duration-300"
                                data-accordion-content
                            >
                                <div data-search-item-input-wrapper class="mb-4 px-4">
                                    <input
                                        class="w-full rounded-lg border bg-transparent px-4 py-2 outline-none duration-300 placeholder:duration-300 focus:border-primary focus:placeholder:-translate-x-2"
                                        type="text"
                                        placeholder="جستجوی سایز ..."
                                    />
                                </div>
                                <ul
                                    data-search-items
                                    class="max-h-40 space-y-2 overflow-y-auto py-3"
                                >
                                    <li>
                                        <div class="inline-flex w-full items-center">
                                            <label
                                                class="flex w-full cursor-pointer items-center gap-4 px-4 py-2"
                                                for="checkbox-size-1"
                                                data-ripple-dark="true"
                                            >
                                                <div class="relative flex items-center">
                                                    <input
                                                        name="brand-filter"
                                                        type="checkbox"
                                                        class="before:content[''] peer relative h-5 w-5 cursor-pointer appearance-none rounded-md border transition-all before:absolute before:left-2/4 before:top-2/4 before:block before:h-12 before:w-12 before:-translate-x-2/4 before:-translate-y-2/4 before:rounded-full before:opacity-0 before:transition-opacity checked:border-primary-btn checked:bg-primary-btn checked:before:bg-primary-btn hover:before:opacity-10"
                                                        id="checkbox-size-1"
                                                    />
                                                    <div
                                                        class="pointer-events-none absolute left-2/4 top-2/4 -translate-x-2/4 -translate-y-2/4 text-white opacity-0 transition-opacity peer-checked:opacity-100"
                                                    >
                                                        <div
                                                            class="i-lucide-check h-4 w-4 stroke-2"
                                                        ></div>
                                                    </div>
                                                </div>
                                                <div class="flex w-full items-center justify-between">
                                                    <span data-searchable> 43 </span>
                                                </div>
                                            </label>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="inline-flex w-full items-center">
                                            <label
                                                class="flex w-full cursor-pointer items-center gap-4 px-4 py-2"
                                                for="checkbox-size-2"
                                                data-ripple-dark="true"
                                            >
                                                <div class="relative flex items-center">
                                                    <input
                                                        name="brand-filter"
                                                        type="checkbox"
                                                        class="before:content[''] peer relative h-5 w-5 cursor-pointer appearance-none rounded-md border transition-all before:absolute before:left-2/4 before:top-2/4 before:block before:h-12 before:w-12 before:-translate-x-2/4 before:-translate-y-2/4 before:rounded-full before:opacity-0 before:transition-opacity checked:border-primary-btn checked:bg-primary-btn checked:before:bg-primary-btn hover:before:opacity-10"
                                                        id="checkbox-size-2"
                                                    />
                                                    <div
                                                        class="pointer-events-none absolute left-2/4 top-2/4 -translate-x-2/4 -translate-y-2/4 text-white opacity-0 transition-opacity peer-checked:opacity-100"
                                                    >
                                                        <div
                                                            class="i-lucide-check h-4 w-4 stroke-2"
                                                        ></div>
                                                    </div>
                                                </div>
                                                <div class="flex w-full items-center justify-between">
                                                    <span data-searchable> 44 </span>
                                                </div>
                                            </label>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="inline-flex w-full items-center">
                                            <label
                                                class="flex w-full cursor-pointer items-center gap-4 px-4 py-2"
                                                for="checkbox-size-3"
                                                data-ripple-dark="true"
                                            >
                                                <div class="relative flex items-center">
                                                    <input
                                                        name="brand-filter"
                                                        type="checkbox"
                                                        class="before:content[''] peer relative h-5 w-5 cursor-pointer appearance-none rounded-md border transition-all before:absolute before:left-2/4 before:top-2/4 before:block before:h-12 before:w-12 before:-translate-x-2/4 before:-translate-y-2/4 before:rounded-full before:opacity-0 before:transition-opacity checked:border-primary-btn checked:bg-primary-btn checked:before:bg-primary-btn hover:before:opacity-10"
                                                        id="checkbox-size-3"
                                                    />
                                                    <div
                                                        class="pointer-events-none absolute left-2/4 top-2/4 -translate-x-2/4 -translate-y-2/4 text-white opacity-0 transition-opacity peer-checked:opacity-100"
                                                    >
                                                        <div
                                                            class="i-lucide-check h-4 w-4 stroke-2"
                                                        ></div>
                                                    </div>
                                                </div>
                                                <div class="flex w-full items-center justify-between">
                                                    <span data-searchable> M </span>
                                                </div>
                                            </label>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="inline-flex w-full items-center">
                                            <label
                                                class="flex w-full cursor-pointer items-center gap-4 px-4 py-2"
                                                for="checkbox-size-4"
                                                data-ripple-dark="true"
                                            >
                                                <div class="relative flex items-center">
                                                    <input
                                                        name="brand-filter"
                                                        type="checkbox"
                                                        class="before:content[''] peer relative h-5 w-5 cursor-pointer appearance-none rounded-md border transition-all before:absolute before:left-2/4 before:top-2/4 before:block before:h-12 before:w-12 before:-translate-x-2/4 before:-translate-y-2/4 before:rounded-full before:opacity-0 before:transition-opacity checked:border-primary-btn checked:bg-primary-btn checked:before:bg-primary-btn hover:before:opacity-10"
                                                        id="checkbox-size-4"
                                                    />
                                                    <div
                                                        class="pointer-events-none absolute left-2/4 top-2/4 -translate-x-2/4 -translate-y-2/4 text-white opacity-0 transition-opacity peer-checked:opacity-100"
                                                    >
                                                        <div
                                                            class="i-lucide-check h-4 w-4 stroke-2"
                                                        ></div>
                                                    </div>
                                                </div>
                                                <div class="flex w-full items-center justify-between">
                                                    <span data-searchable> L </span>
                                                </div>
                                            </label>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </li>
                </ul>
            </div>

            <!-- Confirm -->
            <div class="border-t p-4">
                <button
                    type="button"
                    data-drawer-hide="filter-drawer"
                    class="btn-primary w-full py-2"
                >
                    نمایش 300 کالا
                </button>
            </div>
        </div>
    </div>
    <div
        id="sort-drawer"
        class="fixed inset-x-0 bottom-0 z-40 w-full translate-y-full overflow-y-auto rounded-t-xl border-t bg-muted p-4 transition-transform duration-500"
        tabindex="-1"
        aria-labelledby="filter-drawer"
    >
        <div>
            <fieldset class="mb-4 flex flex-col space-y-2">
                <legend class="sr-only">Sort</legend>
                <div>
                    <input
                        id="sort-1"
                        class="peer hidden"
                        name="sort"
                        type="radio"
                        value="1"
                    /><label
                    class="relative block w-full cursor-pointer rounded-lg border p-4 text-text/95 transition-all duration-200 peer-checked:border-transparent peer-checked:bg-primary/15 peer-checked:text-primary"
                    for="sort-1"
                >
                    <p class="text-center">جدید ترین</p>
                </label>
                </div>
                <div>
                    <input
                        id="sort-2"
                        class="peer hidden"
                        name="sort"
                        type="radio"
                        value="2"
                    /><label
                    class="relative block w-full cursor-pointer rounded-lg border p-4 text-text/95 transition-all duration-200 peer-checked:border-transparent peer-checked:bg-primary/15 peer-checked:text-primary"
                    for="sort-2"
                >
                    <p class="text-center">پرفروش ترین</p>
                </label>
                </div>
                <div>
                    <input
                        id="sort-3"
                        class="peer hidden"
                        name="sort"
                        type="radio"
                        value="3"
                    /><label
                    class="relative block w-full cursor-pointer rounded-lg border p-4 text-text/95 transition-all duration-200 peer-checked:border-transparent peer-checked:bg-primary/15 peer-checked:text-primary"
                    for="sort-3"
                >
                    <p class="text-center">گران ترین</p>
                </label>
                </div>
                <div>
                    <input
                        id="sort-4"
                        class="peer hidden"
                        name="sort"
                        type="radio"
                        value="4"
                    /><label
                    class="relative block w-full cursor-pointer rounded-lg border p-4 text-text/95 transition-all duration-200 peer-checked:border-transparent peer-checked:bg-primary/15 peer-checked:text-primary"
                    for="sort-4"
                >
                    <p class="text-center">ارزان ترین</p>
                </label>
                </div>
            </fieldset>
            <button
                type="button"
                data-drawer-hide="sort-drawer"
                class="btn-primary w-full py-2"
            >
                نمایش
            </button>
        </div>
    </div>
</template>

<style scoped>

</style>
