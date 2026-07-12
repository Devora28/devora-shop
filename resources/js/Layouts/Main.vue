<script setup>
    import SiteHeader from "@/Components/SiteHeader.vue";
    import {initAllSwipers} from "@/Scripts/swiper.js";
    import {initFlowbite} from "flowbite";
    import {
        initBorderAnimation,
        initSpecialCountdown,
        initProgressBar,
        initCountdownWrappers,
        initAccordion,
        initSearchFilter,
        initCopyToClipboard,
        initScrollToElement,
        initShowMore,
        setupScrollToTop
    } from '@/Scripts/app.js'
    import {onMounted} from "vue";
    import SiteFooter from "@/Components/SiteFooter.vue";
    import {Link} from "@inertiajs/vue3";
    onMounted(() => {
        setupScrollToTop()
        initBorderAnimation()
        initSpecialCountdown()
        initProgressBar()
        initCountdownWrappers()
        initAccordion()
        initSearchFilter()
        initCopyToClipboard()
        initScrollToElement()
        initShowMore()
    });
</script>

<template>
    <div class="flex min-h-screen flex-col">
        <SiteHeader>
            <template v-slot:add-banner>
                <div v-if="$page.component === 'Home'" class="hidden lg:block">
                    <img
                        src="/images/ad-banner.gif"
                        alt="ad gif"
                        class="inline-block w-full object-cover"
                    />
                </div>
            </template>
        </SiteHeader>
        <slot/>
        <SiteFooter/>
        <div
            data-onscrollclass="translate-y-full"
            class="fixed inset-x-0 bottom-0 z-20 bg-muted duration-300 lg:hidden"
        >
            <div class="container flex items-center text-sm">
                <div
                    class="w-1/4 border-b-2 border-primary py-1 font-medium text-primary"
                >
                    <Link
                        href=""
                        class="flex flex-col items-center justify-center"
                    >
                        <i class="i-solar-home-smile-linear size-6 items-center justify-center"></i>
                        <p class="pt-2 text-xs xs:text-sm">خانه</p>
                    </Link>
                </div>
                <div class="w-1/4 py-1">
                    <Link
                        href=""
                        class="flex flex-col items-center justify-center"
                    >
                        <i class="i-iconamoon-category-light size-6"></i>
                        <p class="pt-2 text-xs xs:text-sm">دسته ها</p>
                    </Link>
                </div>
                <div class="w-1/4 py-1">
                    <Link
                        href=""
                        class="flex flex-col items-center justify-center"
                    >
                        <i class="i-lucide-shopping-cart size-6"></i>
                        <p class="pt-2 text-xs xs:text-sm">سبد خرید</p>
                    </Link>
                </div>
                <div class="w-1/4 py-1">
                    <Link
                        href=""
                        class="flex flex-col items-center justify-center"
                    >
                        <i class="i-lucide-user-round size-6"></i>
                        <p class="pt-2 text-xs xs:text-sm">حساب من</p>
                    </Link>
                </div>
            </div>
        </div>
    </div>
    <!-- Drawers -->
    <!-- Compare -->
    <div
        id="compare-drawer"
        class="fixed inset-x-0 bottom-0 z-40 max-h-[80dvh] w-full translate-y-full rounded-t-xl border-t bg-muted transition-transform duration-500"
        tabindex="-1"
        aria-labelledby="compare-drawer"
    >
        <div class="flex h-full max-h-[80dvh] flex-col gap-4">
            <div class="flex items-center justify-between px-4 pb-2 pt-3">
                <div>لیست مقایسه</div>
                <button class="btn-warning px-4 py-2 text-sm">حذف همه</button>
            </div>
            <!-- Items -->
            <div class="grow overflow-y-auto">
                <ul class="space-y-2 divide-y p-5 pl-2">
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
                                <Link href="" class="line-clamp-2 text-text"
                                >نایک زوم پگاسوس توربو مشکی</Link>
                                <div class="flex items-center justify-between gap-x-2">
                                    <div class="flex items-center gap-x-2 text-primary">
                      <span class="text-lg font-bold">900,000</span
                      ><span class="text-sm">تومان</span>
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
                                <Link href="" class="line-clamp-2 text-text"
                                >نایک زوم پگاسوس توربو مشکی</Link>
                                <div class="flex items-center justify-between gap-x-2">
                                    <div class="flex items-center gap-x-2 text-primary">
                      <span class="text-lg font-bold">900,000</span
                      ><span class="text-sm">تومان</span>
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
                                <Link href="" class="line-clamp-2 text-text"
                                >نایک زوم پگاسوس توربو مشکی</Link>
                                <div class="flex items-center justify-between gap-x-2">
                                    <div class="flex items-center gap-x-2 text-primary">
                      <span class="text-lg font-bold">900,000</span
                      ><span class="text-sm">تومان</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>
                </ul>
            </div>

            <div class="border-t p-4">
                <Link href="" class="btn-primary block w-full py-2">
                    نمایش نتیجه
                </Link>
            </div>
        </div>
    </div>
    <!-- Favorite -->
    <div
        id="favorite-drawer"
        class="fixed inset-x-0 bottom-0 z-40 max-h-[80dvh] w-full translate-y-full rounded-t-xl border-t bg-muted transition-transform duration-500"
        tabindex="-1"
        aria-labelledby="favorite-drawer"
    >
        <div class="flex h-full max-h-[80dvh] flex-col gap-4">
            <div class="flex items-center justify-between px-4 pb-2 pt-3">
                <div>لیست علاقه‌مندی</div>
                <button class="btn-warning px-4 py-2 text-sm">حذف همه</button>
            </div>
            <!-- Items -->
            <div class="grow overflow-y-auto">
                <ul class="space-y-2 divide-y p-5 pl-2">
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
                                <Link href="" class="line-clamp-2 text-text"
                                >نایک زوم پگاسوس توربو مشکی</Link>
                                <div class="flex items-center justify-between gap-x-2">
                                    <div class="flex items-center gap-x-2 text-primary">
                      <span class="text-lg font-bold">900,000</span
                      ><span class="text-sm">تومان</span>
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
                                <Link href="" class="line-clamp-2 text-text"
                                >نایک زوم پگاسوس توربو مشکی</Link>
                                <div class="flex items-center justify-between gap-x-2">
                                    <div class="flex items-center gap-x-2 text-primary">
                      <span class="text-lg font-bold">900,000</span
                      ><span class="text-sm">تومان</span>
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
                                <Link href="" class="line-clamp-2 text-text"
                                >نایک زوم پگاسوس توربو مشکی</Link>
                                <div class="flex items-center justify-between gap-x-2">
                                    <div class="flex items-center gap-x-2 text-primary">
                      <span class="text-lg font-bold">900,000</span
                      ><span class="text-sm">تومان</span>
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
                                <Link href="" class="line-clamp-2 text-text"
                                >نایک زوم پگاسوس توربو مشکی</Link>
                                <div class="flex items-center justify-between gap-x-2">
                                    <div class="flex items-center gap-x-2 text-primary">
                      <span class="text-lg font-bold">900,000</span
                      ><span class="text-sm">تومان</span>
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
                                <Link href="" class="line-clamp-2 text-text"
                                >نایک زوم پگاسوس توربو مشکی</Link>
                                <div class="flex items-center justify-between gap-x-2">
                                    <div class="flex items-center gap-x-2 text-primary">
                      <span class="text-lg font-bold">900,000</span
                      ><span class="text-sm">تومان</span>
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
                                <Link href="" class="line-clamp-2 text-text"
                                >نایک زوم پگاسوس توربو مشکی</Link>
                                <div class="flex items-center justify-between gap-x-2">
                                    <div class="flex items-center gap-x-2 text-primary">
                      <span class="text-lg font-bold">900,000</span
                      ><span class="text-sm">تومان</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</template>

<style scoped>

</style>
