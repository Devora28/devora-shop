<script setup>
    import {Link} from "@inertiajs/vue3";
    import {calcDiscount, persianPrice} from "../Scripts/app.js";
    defineProps({
        product: Object,
    })
</script>

<template>
    <Link :href="route('product-details',{id: product.id,slug: product.slug})" class="relative block overflow-hidden bg-muted">
        <div class="mb-4 bg-secondary p-2 lg:p-4">
            <!-- Special Sale Percentage  -->
            <div class="absolute right-2 top-0 rounded-b-full bg-warning px-1 py-1.5 text-center text-sm font-medium text-white md:text-base">
                {{product.discount}}%
            </div>
            <!-- Image -->
            <img
                :src="`/storage/${product.main_image}`"
                :alt="product.title"
                class="aspect-[1/1] rounded-xl object-cover"
            />
        </div>
        <div class="mb-1 px-2 lg:px-4">
            <p class="line-clamp-2 h-10 text-sm xs:h-12 xs:text-base">
                {{product.title}}
            </p>

            <div class="gap-x-1 text-end font-bold text-primary">
                <div class="h-5 text-end text-sm text-text/50 xs:text-base">
                    <del>{{persianPrice(product.price)}}</del>
                </div>

                <span class="text-sm xs:text-base">{{persianPrice(calcDiscount(product.price,product.discount))}}</span>
                <span class="text-sm font-light">تومان</span>
            </div>
        </div>
        <div class="h-8 px-2 lg:px-4">
            <!-- Countdown -->
            <div class="product-special-timer text-end text-sm text-warning" dir="ltr" data-expire-date="2024-12-01T00:00:00"></div>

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
</template>

<style scoped>

</style>
