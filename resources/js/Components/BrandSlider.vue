<script setup>
    import {Link} from "@inertiajs/vue3";
    defineProps({
        theBrand: Object,
    })
</script>

<template>
    <div>
        <Link
            :href="route('shop-page')"
            class="flex flex-col items-center justify-center rounded-lg bg-muted px-5 py-5"
        >
            <img
                :src="theBrand.brand_image ? `/storage/${theBrand.brand_image}` : ''"
                class="mb-4 h-[50px] rounded-lg"
                :alt="theBrand.brand_slug"
            />
            <div class="line-clamp-1 h-5 text-center">{{theBrand.brand_name}}</div>
        </Link>
    </div>
</template>

<style scoped>

</style>
