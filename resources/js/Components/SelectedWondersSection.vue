<script setup>
    import {Link} from "@inertiajs/vue3";
    defineProps({
        products: Object,
        count: Number,
    })
</script>

<template>
    <section class="container">
        <div class="relative flex w-full flex-col items-center justify-between gap-y-10 overflow-hidden rounded-lg bg-muted p-4 lg:flex-row lg:p-6">
            <div class="absolute right-0 top-0 size-20 rounded-full bg-success blur-3xl"></div>
            <Link :href="route('shop-page','wonders')" class="absolute inset-0"></Link>
            <div class="flex min-w-fit flex-col items-center justify-between gap-x-6 gap-y-4 sm:flex-row lg:justify-start">
                <div class="i-unjs-destr size-10"></div>
                <div class="text-center text-base font-medium">
                    شـگـفـت انـگـیـز هـای مـنـتـخـب
                </div>
                <div class="rounded-full bg-primary-btn px-2 py-1 text-center text-sm text-white">
                    محصولات منتخب
                </div>
            </div>
            <div class="flex w-full min-w-fit flex-col items-center justify-between gap-4 sm:flex-row lg:justify-end">
                <!-- Products -->
                <div class="flex flex-wrap items-center justify-center gap-2">
                    <Link
                        v-for="product in products"
                        :key="product.id"
                        :href="route('product-details',{id: product.id,slug: product.slug})"
                        class="relative flex size-18 items-center justify-center rounded-full bg-secondary"
                    >
                        <img
                            :src="`/storage/${product.main_image}`"
                            :alt="product.title"
                            class="size-14 rounded-full object-cover"
                        />
                        <div v-show="product.discount > 0" class="absolute bottom-0 right-0">
                            <div class="flex w-10 items-center justify-center rounded-full bg-warning py-px text-sm font-medium text-white">
                                {{product.discount}}%
                            </div>
                        </div>
                    </Link>
                </div>
                <div class="order-first flex items-center justify-center gap-2 rounded-full bg-success/10 px-4 py-3 text-sm text-success sm:order-last">
                    <p>بیش از {{count - 1}} کالا</p>
                    <div class="i-lucide-chevron-left size-5"></div>
                </div>
            </div>
        </div>
    </section>
</template>

<style scoped>

</style>
