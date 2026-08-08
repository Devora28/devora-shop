<script setup>
    import {Link} from "@inertiajs/vue3";
    import {calcDiscount, persianPrice} from "@/Scripts/app.js";
    defineProps({
        product: Object,
    })
</script>

<template>
    <div
        class="border-gradient relative rounded-[--product-card-radius] p-px [--product-card-radius:theme(borderRadius.2xl)] before:absolute before:-inset-px before:h-[calc(100%+2px)] before:w-[calc(100%+2px)] before:rounded-[--product-card-radius] before:content-['']"
    >
        <Link
            :href="route('product-details',{id: product.id,slug: product.slug})"
            class="relative block overflow-hidden rounded-[calc(var(--product-card-radius)-1px)] bg-muted"
        >
            <div class="mb-4 bg-secondary p-2 lg:p-4">
                <!-- Special Sale Percentage  -->
                <div v-show="product.discount !== 0" class="absolute right-2 top-0 rounded-b-full bg-warning px-1 py-1.5 text-center text-sm font-medium text-white md:text-base">
                    {{product.discount}}%
                </div>
                <!-- Image -->
                <img
                    :src="`/storage/${product.main_image}`"
                    :alt="product.title"
                    class="aspect-[1/1] w-full rounded-xl object-cover"
                />
            </div>
            <div class="mb-1 px-2 lg:px-4">
                <p class="line-clamp-2 h-10 text-sm xs:h-12 xs:text-base">
                    {{product.title}}
                </p>
                <div class="gap-x-1 text-end font-bold text-primary">
                    <div class="h-5 text-end text-sm text-text/50 xs:text-base">
                        <del v-show="product.discount !== 0" >{{persianPrice(product.price)}}</del>
                    </div>
                    <span class="text-sm xs:text-base">{{persianPrice(calcDiscount(product.price,product.discount))}}</span>
                    <span class="text-sm font-light">تومان</span>
                </div>
            </div>
            <div class="h-8 px-2 lg:px-4"></div>
        </Link>
    </div>
</template>

<style scoped>

</style>
