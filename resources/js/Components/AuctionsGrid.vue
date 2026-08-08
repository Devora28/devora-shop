<script setup>
    import {Link} from "@inertiajs/vue3";
    import {calcDiscount, persianPrice} from "../Scripts/app.js";
    defineProps({
        product: Object,
    })
</script>

<template>
    <Link
        :href="route('product-details',{id: product.id,slug: product.slug})"
        class="bg flex grow flex-col gap-6 px-4 py-3 lg:px-2"
    >
        <!-- Image -->
        <img
            :src="`/storage/${product.main_image}`"
            :alt="product.title"
            class="rounded-lg"
        />
        <div class="gap-x-1 text-end font-bold text-primary">
            <div v-show="product.discount > 0" class="flex h-5 items-center justify-between text-sm text-text/50 xs:text-base">
                <div class="rounded-full bg-warning px-2 py-px text-sm font-normal text-white">
                    {{product.discount}}%
                </div>
                <del>{{persianPrice(product.price)}}</del>
            </div>
            <span class="text-sm xs:text-base">{{persianPrice(calcDiscount(product.price,product.discount))}}</span>
            <span class="text-sm font-light">تومان</span>
        </div>
    </Link>
</template>

<style scoped>

</style>
