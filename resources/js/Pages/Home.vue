<script setup>
    import {Head, Link} from "@inertiajs/vue3";
    import Main from "@/Layouts/Main.vue";
    import SpecialSaleSlider from "@/Components/SpecialSaleSlider.vue";
    import SelectedWondersSection from "@/Components/SelectedWondersSection.vue";
    import AmazingOffersSlider from "@/Components/AmazingOffersSlider.vue";
    import ScarceStockSlider from "@/Components/ScarceStockSlider.vue";
    import BrandSlider from "@/Components/BrandSlider.vue";
    import AuctionsGrid from "@/Components/AuctionsGrid.vue";
    import GamingProductsSlider from "@/Components/GamingProductsSlider.vue";
    import PostsSlider from "@/Components/PostsSlider.vue";
    import { Swiper, SwiperSlide } from 'swiper/vue';
    import { Autoplay, Pagination , Navigation } from 'swiper/modules';
    import 'swiper/css';
    import 'swiper/css/pagination';
    import 'swiper/css/navigation';
    defineOptions({layout:Main})
    const props = defineProps({
        specialSale: Object,
        selectedWonders: Object,
        selectedWondersCount: Number,
        amazingOffers: Object,
        scarceStocks: Object,
        brands: Object,
        auctions: Object,
        gamingProducts: Object,
        posts: Object,
    });

</script>

<template>
    <Head title="فروشگاه اینترنتی Devora " />
    <main class="flex-grow bg-background pt-[106px]">
        <!-- Story Section -->
        <section class="container pt-6 lg:pt-13 2xl:pt-18"></section>
        <!-- Banners Section -->
        <section>
            <Swiper
                :modules="[Autoplay, Pagination , Navigation]"
                :slides-per-view="1"
                :loop="true"
                :autoplay="{
                delay: 5000,
                disableOnInteraction: false,
            }"
                :pagination="{ clickable: true }"
                class="main-banner group"
            >
                <SwiperSlide>
                    <Link href="#">
                        <!-- Desktop -->
                        <img
                            src="/images/banner-1.webp"
                            alt="Banner 1"
                            class="mx-auto hidden aspect-[2/1] object-cover sm:block md:aspect-[3/1] lg:aspect-auto"
                        />

                        <!-- Mobile -->
                        <img
                            src="/images/banner-small-1.webp"
                            alt="Banner 1"
                            class="aspect-[2/1] object-cover sm:hidden"
                        />
                    </Link>
                </SwiperSlide>
                <SwiperSlide>
                    <Link href="#">
                        <!-- Desktop -->
                        <img
                            src="/images/banner-2.webp"
                            alt="Banner 2"
                            class="mx-auto hidden aspect-[2/1] object-cover sm:block md:aspect-[3/1] lg:aspect-auto"
                        />

                        <!-- Mobile -->
                        <img
                            src="/images/banner-small-2.webp"
                            alt="Banner 2"
                            class="aspect-[2/1] object-cover sm:hidden"
                        />
                    </Link>
                </SwiperSlide>
            </Swiper>
        </section>
        <!-- Special Sale Section -->
        <section v-show="specialSale.length" class="container py-10">
            <div class="mb-6 flex items-center justify-between gap-x-6 text-nowrap">
                <h4 class="font-semiBold lg:text-xl">فروش ویژه</h4>
                <div class="h-[0.25px] w-full bg-border"></div>
                <Link :href="route('shop-page','special-sale')">
                    <div class="flex cursor-pointer items-center gap-x-2 text-sm text-primary duration-200 hover:text-primary/80 lg:text-base">
                        <p>مشاهده همه</p>
                        <i class="i-carbon-chevron-left"></i>
                    </div>
                </Link>
            </div>
            <div>
                <Swiper
                    :free-mode="true"
                    :breakpoints="{
                        0: { slidesPerView: 2.1, spaceBetween: 6 },
                        480: { slidesPerView: 2.8, spaceBetween: 15 },
                        640: { slidesPerView: 3.3, spaceBetween: 15 },
                        768: { slidesPerView: 4, spaceBetween: 15 },
                        1024: { slidesPerView: 5, spaceBetween: 20 },
                        1280: { slidesPerView: 6, spaceBetween: 20 }
                    }"
                >
                    <SwiperSlide
                        v-for="special in specialSale"
                        :key="special.id"
                    >
                        <SpecialSaleSlider :product="special" />
                    </SwiperSlide>
                </Swiper>
            </div>
        </section>
        <!-- special offer selected products Section -->
        <SelectedWondersSection
            v-show="selectedWondersCount > 0"
            :products="selectedWonders"
            :count="selectedWondersCount"
        />
        <!-- 4 Banner Section -->
        <section class="container py-10">
            <div class="grid grid-cols-2 gap-6 lg:grid-cols-4">
                <Link href="#">
                    <img
                        src="/images/smb1.webp"
                        alt="Small Banner 1"
                        class="rounded-lg"
                    />
                </Link>
                <Link href="#">
                    <img
                        src="/images/smb2.webp"
                        alt="Small Banner 1"
                        class="rounded-lg"
                    />
                </Link>
                <Link href="#">
                    <img
                        src="/images/smb3.webp"
                        alt="Small Banner 1"
                        class="rounded-lg"
                    />
                </Link>
                <Link href="#">
                    <img
                        src="/images/sbm4.webp"
                        alt="Small Banner 1"
                        class="rounded-lg"
                    />
                </Link>
            </div>
        </section>
        <!-- Category Section -->
        <section class="container py-10">
            <div class="mb-10 text-center text-lg font-medium lg:text-xl">
                خرید بر اساس دسته بندی
            </div>

            <div class="flex flex-col items-center justify-center">
                <div
                    class="flex w-full flex-wrap items-center justify-center gap-8"
                >
                    <div class="h-40 w-28">
                        <Link
                            class="flex w-full select-none flex-col items-center"
                            href=""
                        >
                            <img
                                class="mx-auto inline-block h-25 h-full w-25 w-full object-contain"
                                src="/images/c1.png"
                                alt="موبایل"
                            />

                            <p class="mt-2 line-clamp-2 text-center">موبایل</p>
                        </Link>
                    </div>
                    <div class="h-40 w-28">
                        <Link
                            class="flex w-full select-none flex-col items-center"
                            href=""
                        >
                            <img
                                class="mx-auto inline-block h-25 h-full w-25 w-full object-contain"
                                src="/images/c2.png"
                                alt="موبایل"
                            />

                            <p class="mt-2 line-clamp-2 text-center">
                                کتاب، لوازم تحریر و هنر
                            </p>
                        </Link>
                    </div>
                    <div class="h-40 w-28">
                        <Link
                            class="flex w-full select-none flex-col items-center"
                            href=""
                        >
                            <img
                                class="mx-auto inline-block h-25 h-full w-25 w-full object-contain"
                                src="/images/c3.png"
                                alt="موبایل"
                            />

                            <p class="mt-2 line-clamp-2 text-center">کالای دیجیتال</p>
                        </Link>
                    </div>
                    <div class="h-40 w-28">
                        <Link
                            class="flex w-full select-none flex-col items-center"
                            href=""
                        >
                            <img
                                class="mx-auto inline-block h-25 h-full w-25 w-full object-contain"
                                src="/images/c4.png"
                                alt="موبایل"
                            />

                            <p class="mt-2 line-clamp-2 text-center">خانه و آشپزخانه</p>
                        </Link>
                    </div>
                    <div class="h-40 w-28">
                        <Link
                            class="flex w-full select-none flex-col items-center"
                            href=""
                        >
                            <img
                                class="mx-auto inline-block h-25 h-full w-25 w-full object-contain"
                                src="/images/c17.png"
                                alt="موبایل"
                            />

                            <p class="mt-2 line-clamp-2 text-center">لوازم خانگی برقی</p>
                        </Link>
                    </div>
                    <div class="h-40 w-28">
                        <Link
                            class="flex w-full select-none flex-col items-center"
                            href=""
                        >
                            <img
                                class="mx-auto inline-block h-25 h-full w-25 w-full object-contain"
                                src="/images/c7.png"
                                alt="موبایل"
                            />

                            <p class="mt-2 line-clamp-2 text-center">مد و پوشاک</p>
                        </Link>
                    </div>
                    <div class="h-40 w-28">
                        <Link
                            class="flex w-full select-none flex-col items-center"
                            href=""
                        >
                            <img
                                class="mx-auto inline-block h-25 h-full w-25 w-full object-contain"
                                src="/images/c6.png"
                                alt="موبایل"
                            />

                            <p class="mt-2 line-clamp-2 text-center">
                                ساعت، طلا و جواهرات
                            </p>
                        </Link>
                    </div>
                    <div class="h-40 w-28">
                        <Link
                            class="flex w-full select-none flex-col items-center"
                            href=""                                >
                            <img
                                class="mx-auto inline-block h-25 h-full w-25 w-full object-contain"
                                src="/images/c8.png"
                                alt="موبایل"
                            />

                            <p class="mt-2 line-clamp-2 text-center">آرایشی بهداشتی</p>
                        </Link>
                    </div>
                    <div class="h-40 w-28">
                        <Link
                            class="flex w-full select-none flex-col items-center"
                            href=""
                        >
                            <img
                                class="mx-auto inline-block h-25 h-full w-25 w-full object-contain"
                                src="/images/c9.png"
                                alt="موبایل"
                            />

                            <p class="mt-2 line-clamp-2 text-center">
                                تجهیزات پزشکی و سلامت
                            </p>
                        </Link>
                    </div>
                    <div class="h-40 w-28">
                        <Link
                            class="flex w-full select-none flex-col items-center"
                            href=""
                        >
                            <img
                                class="mx-auto inline-block h-25 h-full w-25 w-full object-contain"
                                src="/images/c10.jpg"
                                alt="موبایل"
                            />

                            <p class="mt-2 line-clamp-2 text-center">ورزش و سفر</p>
                        </Link>
                    </div>
                    <div class="h-40 w-28">
                        <Link
                            class="flex w-full select-none flex-col items-center"
                            href=""
                        >
                            <img
                                class="mx-auto inline-block h-25 h-full w-25 w-full object-contain"
                                src="/images/c11.png"
                                alt="موبایل"
                            />

                            <p class="mt-2 line-clamp-2 text-center">کارت هدیه</p>
                        </Link>
                    </div>
                    <div class="h-40 w-28">
                        <Link
                            class="flex w-full select-none flex-col items-center"
                            href=""
                        >
                            <img
                                class="mx-auto inline-block h-25 h-full w-25 w-full object-contain"
                                src="/images/c12.png"
                                alt="موبایل"
                            />

                            <p class="mt-2 line-clamp-2 text-center">
                                کالای خوراکی و اساسی
                            </p>
                        </Link>
                    </div>
                    <div class="h-40 w-28">
                        <Link
                            class="flex w-full select-none flex-col items-center"
                            href=""
                        >
                            <img
                                class="mx-auto inline-block h-25 h-full w-25 w-full object-contain"
                                src="/images/c13.png"
                                alt="موبایل"
                            />

                            <p class="mt-2 line-clamp-2 text-center">
                                اسباب بازی، کودک و نوزاد
                            </p>
                        </Link>
                    </div>
                    <div class="h-40 w-28">
                        <Link
                            class="flex w-full select-none flex-col items-center"
                            href=""
                        >
                            <img
                                class="mx-auto inline-block h-25 h-full w-25 w-full object-contain"
                                src="/images/c14.png"
                                alt="موبایل"
                            />

                            <p class="mt-2 line-clamp-2 text-center">
                                ابزار آلات و تجهیزات
                            </p>
                        </Link>
                    </div>
                    <div class="h-40 w-28">
                        <Link
                            class="flex w-full select-none flex-col items-center"
                            href=""
                        >
                            <img
                                class="mx-auto inline-block h-25 h-full w-25 w-full object-contain"
                                src="/images/c15.png"
                                alt="موبایل"
                            />

                            <p class="mt-2 line-clamp-2 text-center">
                                خودرو و موتورسیکلت
                            </p>
                        </Link>
                    </div>
                    <div class="h-40 w-28">
                        <Link
                            class="flex w-full select-none flex-col items-center"
                            href=""
                        >
                            <img
                                class="mx-auto inline-block h-25 h-full w-25 w-full object-contain"
                                src="/images/c16.png"
                                alt="موبایل"
                            />

                            <p class="mt-2 line-clamp-2 text-center">
                                محصولات بومی و محلی
                            </p>
                        </Link>
                    </div>
                </div>
            </div>
        </section>
        <!-- Incredible Offer Section -->
        <section v-show="amazingOffers.length" class="container py-10">
            <div class="flex gap-x-4 rounded-lg bg-gradient-to-l from-rose-500 to-red-500 px-1 py-3 shadow">
                <Swiper
                    :modules="[Navigation]"
                    :slidesPerView="1.7"
                    :spaceBetween="2"
                    :freeMode="true"
                    :breakpoints="{
                        360: { slidesPerView: 2, spaceBetween: 2 },
                        460: { slidesPerView: 2.5, spaceBetween: 2 },
                        640: { slidesPerView: 3.3, spaceBetween: 2 },
                        768: { slidesPerView: 3.8, spaceBetween: 2 },
                        1024: { slidesPerView: 5.5, spaceBetween: 2 },
                        1280: { slidesPerView: 6.5, spaceBetween: 2 },
                        1380: { slidesPerView: 7, spaceBetween: 2 }
                    }"
                    class="product-slider-wrapped grow rounded-base p-px [&_.swiper-wrapper>div:last-child_a]:rounded-l-lg [&_.swiper-wrapper>div:nth-child(2)_a]:rounded-r-lg"
                >
                    <!-- First Slide -->
                    <SwiperSlide>
                        <div class="flex h-full items-center justify-center">
                            <div
                                class="flex flex-col items-center justify-center space-y-4 text-white"
                            >
                                <div class="i-solar-fire-outline size-12 stroke-2"></div>

                                <div
                                    class="flex select-none flex-col items-center justify-center space-y-2 text-lg font-semibold md:text-xl xl:text-2xl"
                                >
                                    <p>پیشنهادات</p>
                                    <p>شگفت</p>
                                    <p>انگیز</p>

                                    <div
                                        data-expire-date="2027-05-01T00:00:00"
                                        class="countdown-wrapper flex gap-1 text-sm text-text"
                                    >
                                        <div
                                            data-id="seconds"
                                            class="flex size-8 items-center justify-center rounded-lg bg-muted"
                                        ></div>
                                        <div
                                            data-id="minutes"
                                            class="flex size-8 items-center justify-center rounded-lg bg-muted"
                                        ></div>
                                        <div
                                            data-id="hours"
                                            class="flex size-8 items-center justify-center rounded-lg bg-muted"
                                        ></div>
                                        <div
                                            data-id="days"
                                            class="flex size-8 items-center justify-center rounded-lg bg-muted"
                                        ></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </SwiperSlide>

                    <!-- Products -->
                    <SwiperSlide
                        v-for="amazingOffer in amazingOffers"
                        :key="amazingOffer.id"
                    >
                        <AmazingOffersSlider :product="amazingOffer" />
                    </SwiperSlide>

                    <!-- Show More -->
                    <SwiperSlide>
                        <Link
                            :href="route('shop-page', 'amazing-offers')"
                            class="flex h-full items-center justify-center bg-muted"
                        >
                            <div
                                class="flex flex-col items-center justify-center gap-y-4 text-primary"
                            >
                                <div class="rounded-full border-2 border-primary p-2">
                                    <div class="i-lucide-chevron-left size-8"></div>
                                </div>

                                <div class="text-lg font-medium">
                                    مشاهده بیشتر
                                </div>
                            </div>
                        </Link>
                    </SwiperSlide>
                </Swiper>
            </div>
        </section>
        <!-- 2 Banner Section -->
        <section class="container py-10">
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                <Link href="#">
                    <img
                        src="/images/lgb1.webp"
                        alt="Small Banner 1"
                        class="rounded-lg"
                    />
                </Link>
                <Link href="#">
                    <img
                        src="/images/lgb2.gif"
                        alt="Small Banner 1"
                        class="rounded-lg"
                    />
                </Link>
            </div>
        </section>
        <!-- scarce stock Section -->
        <section v-show="scarceStocks.length" class="container py-10">
            <div class="mb-6 flex items-center justify-between gap-x-6 text-nowrap">
                <h4 class="font-semiBold lg:text-xl">موجودی کمیاب</h4>
                <div class="h-[0.25px] w-full bg-secondary"></div>
                <Link :href="route('shop-page','scarce-stocks')">
                    <div class="flex cursor-pointer items-center gap-x-2 text-sm text-primary duration-200 hover:text-primary/80 lg:text-base">
                        <p>مشاهده همه</p>
                        <i class="i-carbon-chevron-left"></i>
                    </div>
                </Link>
            </div>
            <div>
                <Swiper
                    :space-between="20"
                    :breakpoints="{
                        0: { slidesPerView: 2.1, spaceBetween: 6 },
                        480: { slidesPerView: 2.8, spaceBetween: 15 },
                        640: { slidesPerView: 3.3, spaceBetween: 15 },
                        768: { slidesPerView: 4, spaceBetween: 15 },
                        1024: { slidesPerView: 5, spaceBetween: 20 },
                        1280: { slidesPerView: 6, spaceBetween: 20 }
                    }"
                    :freeMode="true"
                    class="product-slider !px-px pt-4"
                >
                    <SwiperSlide
                        v-for="scarceStock in scarceStocks"
                        :key="scarceStock.id"
                    >
                        <ScarceStockSlider :product="scarceStock" />
                    </SwiperSlide>
                </Swiper>
            </div>
        </section>
        <!-- Brands -->
        <section v-show="brands.length" class="container py-10">
            <div class="mb-8 text-center text-sm font-semibold lg:text-lg">
                برند ها
            </div>
            <Swiper
                :space-between="20"
                :breakpoints="{
                    0: { slidesPerView: 2.1, spaceBetween: 6 },
                    480: { slidesPerView: 2.8, spaceBetween: 15 },
                    640: { slidesPerView: 3.3, spaceBetween: 15 },
                    768: { slidesPerView: 4, spaceBetween: 15 },
                    1024: { slidesPerView: 5, spaceBetween: 20 },
                    1280: { slidesPerView: 6, spaceBetween: 20 }
                }"
                :freeMode="true"
                class="brand-slider"
            >
                <SwiperSlide
                    v-for="brand in brands"
                    :key="brand.id"
                >
                    <BrandSlider :theBrand="brand" />
                </SwiperSlide>
            </Swiper>
        </section>
        <!-- Chosen Hot Products  Section -->
        <section v-show="auctions.length" class="container py-10">
            <div class="rounded-lg border bg-muted px-5 shadow lg:px-3">
                <!-- Title -->
                <div class="mb-8 mt-6 flex items-center justify-center gap-2 font-medium lg:text-lg xl:text-xl">
                    <div class="i-hugeicons-coupon-percent size-7 stroke-2 text-warning"></div>
                    <div>منتخب محصولات تخفیف و حراج</div>
                </div>
                <div class="grid grid-cols-2 gap-px bg-secondary lg:grid-cols-6 [&>*]:bg-muted">
                    <!-- Product Card -->
                    <AuctionsGrid
                        v-for="auction in auctions"
                        :key="auction.id"
                        :product="auction"
                    />
                </div>
            </div>
        </section>
        <!-- gaming Section -->
        <section v-show="gamingProducts.length" class="container py-10">
            <div class="mb-6 flex items-center justify-between gap-x-6 text-nowrap">
                <h4 class="font-semiBold lg:text-xl">محصولات گیمینگ</h4>
                <div class="h-[0.25px] w-full bg-secondary"></div>
                <Link :href="route('shop-page','gaming')">
                    <div class="flex cursor-pointer items-center gap-x-2 text-sm text-primary duration-200 hover:text-primary/80 lg:text-base">
                        <p>مشاهده همه</p>
                        <i class="i-carbon-chevron-left"></i>
                    </div>
                </Link>
            </div>
            <div>
                <Swiper
                    :space-between="20"
                    :breakpoints="{
                        0: { slidesPerView: 2.1, spaceBetween: 6 },
                        480: { slidesPerView: 2.8, spaceBetween: 15 },
                        640: { slidesPerView: 3.3, spaceBetween: 15 },
                        768: { slidesPerView: 4, spaceBetween: 15 },
                        1024: { slidesPerView: 5, spaceBetween: 20 },
                        1280: { slidesPerView: 6, spaceBetween: 20 }
                    }"
                    :free-mode="true"
                    class="product-slider !px-px pt-4"
                >
                    <SwiperSlide
                        v-for="gamingProduct in gamingProducts"
                        :key="gamingProduct.id"
                    >
                        <GamingProductsSlider :product="gamingProduct" />
                    </SwiperSlide>
                </Swiper>
            </div>
        </section>
        <!-- Blog Section -->
        <section v-show="posts.length" class="container py-10">
            <div class="mb-6 flex items-center justify-between gap-x-6 text-nowrap">
                <h4 class="font-semiBold lg:text-xl">خواندنی ها</h4>
                <div class="h-[0.25px] w-full bg-secondary"></div>
                <Link href="">
                    <div class="flex cursor-pointer items-center gap-x-2 text-sm text-primary duration-200 hover:text-primary/80 lg:text-base">
                        <p>مشاهده همه</p>
                        <i class="i-carbon-chevron-left"></i>
                    </div>
                </Link>
            </div>
            <div>
                <Swiper
                    :slides-per-view="1.3"
                    :space-between="14"
                    :breakpoints="{
                        360: { slidesPerView: 1.4, spaceBetween: 10 },
                        460: { slidesPerView: 1.8, spaceBetween: 15 },
                        640: { slidesPerView: 2.4, spaceBetween: 10 },
                        768: { slidesPerView: 2.8, spaceBetween: 15 },
                        1024: { slidesPerView: 4, spaceBetween: 20 },
                        1380: { slidesPerView: 4, spaceBetween: 20 }
                    }"
                    :free-mode="true"
                    class="blog-swiper !px-px pt-4"
                >
                    <SwiperSlide
                        v-for="post in posts"
                        :key="post.id"
                    >
                        <PostsSlider :thePost="post" />
                    </SwiperSlide>
                </Swiper>
            </div>
        </section>
    </main>
</template>
<style scoped>

</style>
