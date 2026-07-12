<script setup>
    import {Link} from "@inertiajs/vue3";
</script>

<template>
    <div class="mb-6">
        <div class="mb-6 text-lg font-medium">کالای دیجیتال</div>
        <div class="swiper shop-category-slider px-px py-1">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <div>
                        <Link
                            href="#"
                            class="flex flex-col items-center justify-center rounded-lg bg-muted px-5 py-5 shadow"
                        >
                            <img
                                src="/images/shop-c1.jpg"
                                class="mb-4 h-[85px]"
                                alt="brand 1"
                            />
                            <div class="h-10 text-center text-sm">
                                تبلت و کتابخوان
                            </div>
                        </Link>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div>
                        <Link
                            href="#"
                            class="flex flex-col items-center justify-center rounded-lg bg-muted px-5 py-5 shadow"
                        >
                            <img
                                src="/images/shop-c2.jpg"
                                class="mb-4 h-[85px] rounded-lg"
                                alt="brand 1"
                            />
                            <div class="h-10 text-center text-sm">
                                هدفون، هدست و هندزفری
                            </div>
                        </Link>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div>
                        <Link
                            href="#"
                            class="flex flex-col items-center justify-center rounded-lg bg-muted px-5 py-5 shadow"
                        >
                            <img
                                src="/images/shop-c3.jpg"
                                class="mb-4 h-[85px] rounded-lg"
                                alt="brand 1"
                            />
                            <div class="h-10 text-center text-sm">لپ تاپ</div>
                        </Link>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div>
                        <Link
                            href="#"
                            class="flex flex-col items-center justify-center rounded-lg bg-muted px-5 py-5 shadow"
                        >
                            <img
                                src="/images/shop-c4.jpg"
                                class="mb-4 h-[85px] rounded-lg"
                                alt="brand 1"
                            />
                            <div class="h-10 text-center text-sm">دوربین</div>
                        </Link>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div>
                        <Link
                            href="#"
                            class="flex flex-col items-center justify-center rounded-lg bg-muted px-5 py-5 shadow"
                        >
                            <img
                                src="/images/shop-c5.jpg"
                                class="mb-4 h-[85px] rounded-lg"
                                alt="brand 1"
                            />
                            <div class="h-10 text-center text-sm">کنسول بازی</div>
                        </Link>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div>
                        <Link
                            href="#"
                            class="flex flex-col items-center justify-center rounded-lg bg-muted px-5 py-5 shadow"
                        >
                            <img
                                src="/images/shop-c6.jpg"
                                class="mb-4 h-[85px] rounded-lg"
                                alt="brand 1"
                            />
                            <div class="h-10 text-center text-sm">
                                کامپیوتر و تجهیزات جانبی
                            </div>
                        </Link>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div>
                        <Link
                            href="#"
                            class="flex flex-col items-center justify-center rounded-lg bg-muted px-5 py-5 shadow"
                        >
                            <img
                                src="/images/shop-c7.jpg"
                                class="mb-4 h-[85px] rounded-lg"
                                alt="brand 1"
                            />
                            <div class="h-10 text-center text-sm">
                                ماشین های اداری
                            </div>
                        </Link>
                    </div>
                </div>
            </div>
            <div class="swiper-button-next main-slider-nav-button"></div>
            <div class="swiper-button-prev main-slider-nav-button"></div>
        </div>
    </div>
</template>

<style scoped>

</style>
