<script setup>
    import {Head, Link, router} from "@inertiajs/vue3";
    import Main from "@/Layouts/Main.vue";
    import {computed, onMounted, ref, watch} from "vue";
    import { Swiper, SwiperSlide } from 'swiper/vue';
    import 'swiper/css';
    import 'swiper/css/pagination';
    import 'swiper/css/navigation';
    import {calcDiscount, persianPrice} from "../Scripts/app.js";
    import {initFlowbite} from "flowbite";
    import moment from "moment-jalaali";
    import CommentForm from "@/Components/CommentForm.vue";
    import DesktopComments from "@/Components/DesktopComments.vue";
    import MobileComments from "@/Components/MobileComments.vue";
    import {useCartStore} from "@/stores/cart.js";
    import {Dialog, DialogPanel, DialogTitle, TransitionChild, TransitionRoot} from "@headlessui/vue";
    const cart = useCartStore();
    moment.loadPersian({ usePersianDigits: true, dialect: 'persian-modern' });
    defineOptions({layout:Main})
    const props = defineProps({
        product: Object,
        relatedProducts: Object,
        comments: Object,
        commentsCount: Number,
        buyers: Array,
    });
    const shareModal = ref(false);
    const currentUrl = window.location.href;
    let attributes = props.product.attributes;
    attributes = Object.entries(JSON.parse(attributes));
    const productMainProps = computed(()=>{
        if (props.product?.attributes) return attributes.slice(0,3);
    });
    const allImages = ref(props.product.images || []);
    const mainGallery = computed(()=>{
        return allImages.value.slice(0,3);
    });
    const comments = ref(props.comments.data || []);
    const nextPage = ref(props.comments.next_page_url);
    const isLoading = ref(false);
    const loadMore = async () => {
        if (!nextPage.value || isLoading.value) return;
        isLoading.value = true;
        try {
            const result = await axios.get(nextPage.value);
            comments.value.push(...result.data.data);
            nextPage.value = result.data.next_page_url;
        }
        finally {
            isLoading.value = false;
        }
    }
    const reply = ref({
        id: null,
        content: '',
    });
    const replyCommentForm = (comment) => {
        if (comment){
            reply.value.id = comment.id;
            reply.value.content = comment.content;
        }
    }
    const cancelReply = () => {
        reply.value.id = null;
        reply.value.content = '';
    }
    onMounted(()=>{
        initFlowbite();
        if (variants.length) {
            selectedSize.value = variants[0].size;
        }
    });
    const variants = props.product.variants || [];
    const selectedSize = ref(null);
    const selectedColor = ref(null);
    const sizes = computed(() => {
        return [...new Set(variants.map(v => v.size))];
    });
    const colors = computed(() => {
        if (!selectedSize.value) return [];
        return variants
            .filter(v => v.size === selectedSize.value)
            .map(v => ({
                name: v.color_name,
                code: v.color_code
            }))
            .filter((c,index,arr) => {
                return arr.findIndex(x => x.code === c.code) === index
            });
    });
    const selectedVariant = computed(() => {
        return variants.find(v => v.size === selectedSize.value && v.color_code === selectedColor.value);
    });
    watch(selectedSize, (newSize) => {
        const firstVariant =
            variants.find(v => v.size === newSize);

        selectedColor.value =
            firstVariant?.color_code || null;
    });
    const cartItem = computed(() => {
        return cart.items.find(item =>
            item.product_id === props.product.id &&
            (item.variant_id ?? null) === (selectedVariant.value?.id ?? null)
        );
    });
    const isInCart = computed(() => !!cartItem.value);
</script>

<template>
    <Head>
        <title>قیمت و خرید {{product.title}}</title>
    </Head>
    <main class="flex-grow bg-background pt-[106px]">
        <div class="container pt-10">
            <!-- Breadcrumb -->
            <div class="mb-8 flex flex-wrap items-center gap-2 text-sm text-text/60">
                <Link :href="route('home')" class="flex items-center gap-x-1">
                    Devora
                    <div class="i-lucide-chevron-left size-4"></div>
                </Link>
                <div>
                    <Link href="" class="flex items-center gap-x-1">
                        سالومون
                        <div class="i-lucide-chevron-left size-4"></div>
                    </Link>
                </div>
            </div>
            <!-- Detail -->
            <div class="mb-16 grid grid-cols-12 gap-4">
                <div
                    class="col-span-12 flex-grow rounded-lg bg-muted px-4 py-6 shadow-md lg:col-span-9"
                >
                    <div class="mb-6 grid grid-cols-12 gap-6">
                        <div class="col-span-12 space-y-4 lg:col-span-4 lg:min-w-fit">
                            <!-- Special Countdown -->
                            <div class="flex flex-wrap items-center justify-between gap-x-2 font-medium md:justify-center 2xl:justify-between">
                                <div class="text-warning">پیشنهاد شگفت انگیز</div>
                                <div
                                    class="product-special-timer text-warning"
                                    dir="ltr"
                                    data-expire-date="2026-12-01T00:00:00">
                                </div>
                            </div>
                            <div>
                                <!-- Desktop Gallery -->
                                <div class="hidden space-y-4 lg:block">
                                    <!-- Main image -->
                                    <button
                                        type="button"
                                        data-modal-target="gallery-modal"
                                        data-modal-toggle="gallery-modal"
                                    >
                                        <img
                                            :src="product.main_image ? `/storage/${product.main_image}` : ''"
                                            :alt="product.title"
                                            loading="lazy"
                                            class="mx-auto h-full w-full cursor-pointer rounded-xl"
                                        />
                                    </button>
                                    <!-- Gallery -->
                                    <div class="flex w-full items-center justify-center gap-2">
                                        <button
                                            v-for="(gallery,index) in mainGallery"
                                            :key="gallery.id"
                                            type="button"
                                            data-modal-target="gallery-modal"
                                            data-modal-toggle="gallery-modal"
                                            class="relative cursor-pointer overflow-hidden rounded-xl border"
                                        >
                                            <img
                                                :src="gallery.image_path??''"
                                                :alt="gallery.alt_text"
                                                loading="lazy"
                                                class="h-16 w-16"
                                            />
                                            <span v-if="index === 2 && mainGallery.length > 2" class="absolute inset-0 flex items-center justify-center backdrop-blur-md">
                                                <div class="i-lucide-ellipsis size-6"></div>
                                            </span>
                                        </button>
                                    </div>
                                </div>
                                <!-- Mobile Gallery -->
                                <div class="lg:hidden">
                                    <div class="mb-4">
                                        <div class="swiper product-gallery-mobile-swiper">
                                            <div class="swiper-wrapper">
                                                <div class="swiper-slide">
                                                    <img
                                                        :src="product.main_image"
                                                        :alt="product.title"
                                                        class="mx-auto h-[250px] rounded-lg object-cover"
                                                    />
                                                </div>
                                                <div v-for="gallery in allImages" class="swiper-slide">
                                                    <img
                                                        :src="gallery.image_path"
                                                        :alt="gallery.alt_text"
                                                        class="mx-auto h-[250px] rounded-lg object-cover"
                                                    />
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Mobile Actions ( Favorite, Compare, Share )-->
                            <div class="flex items-center justify-end gap-2 text-text/95 lg:hidden">
                                <button
                                    class="icon-btn h-10 w-10"
                                    title="Product add to Favorite"
                                >
                                    <div class="i-lucide-heart size-6"></div>
                                </button>
                                <button class="icon-btn h-10 w-10">
                                    <div class="i-lucide-align-horizontal-justify-center size-6"></div>
                                </button>

                                <button
                                    class="icon-btn h-10 w-10"
                                    data-state="closed"
                                    type="button"
                                    data-modal-target="share-modal"
                                    data-modal-toggle="share-modal"
                                >
                                    <div class="i-lucide-share-2 size-6"></div>
                                </button>
                            </div>
                        </div>
                        <div class="col-span-12 flex min-h-full flex-col lg:col-span-8">
                            <div class="flex gap-4">
                                <div class="flex-grow">
                                    <h1 class="mb-4 text-lg font-semibold">
                                        {{product.title}}
                                    </h1>
                                    <div
                                        class="mb-4 flex items-center gap-4 border-b pb-6 text-sm font-light"
                                    >
                                        <div class="text-text/95">
                                            کد کالا {{selectedVariant?.sku ?? product.sku}}</div>
                                        <span class="h-4 w-px rounded-full bg-secondary"></span>
                                        <div class="cursor-pointer text-primary">{{commentsCount??'0'}} دیدگاه</div>
                                    </div>
                                </div>
                                <!-- Desktop Actions ( Favorite, Compare, Share )-->
                                <div
                                    class="hidden flex-col items-center gap-2 text-text/95 lg:flex"
                                >
                                    <div>
                                        <button
                                            data-popover-target="popover-favorite"
                                            data-popover-placement="right"
                                            type="button"
                                            class="icon-btn h-10 w-10"
                                            title="Product add to Favorite"
                                        >
                                            <div class="i-lucide-heart size-6"></div>
                                        </button>

                                        <div
                                            data-popover
                                            id="popover-favorite"
                                            role="tooltip"
                                            class="invisible absolute z-10 inline-block rounded-lg border bg-background px-2 py-1 text-sm opacity-0 shadow-sm transition-opacity duration-300"
                                        >
                                            <div class="px-3 py-2">
                                                <p>افزودن به لیست علاقه‌مندی ها</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div>
                                        <button
                                            data-popover-target="popover-compare"
                                            data-popover-placement="right"
                                            type="button"
                                            class="icon-btn h-10 w-10"
                                            title="Product add to Favorite"
                                        >
                                            <div class="i-lucide-align-horizontal-justify-center size-6"></div>
                                        </button>
                                        <div
                                            data-popover
                                            id="popover-compare"
                                            role="tooltip"
                                            class="invisible absolute z-10 inline-block rounded-lg border bg-background px-2 py-1 text-sm opacity-0 shadow-sm transition-opacity duration-300"
                                        >
                                            <div class="px-3 py-2">
                                                <p>افزودن به لیست مقایسه</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div>
                                        <button
                                            @click="shareModal = true"
                                            type="button"
                                            class="icon-btn h-10 w-10"
                                        >
                                            <div class="i-lucide-share-2 size-6"></div>
                                        </button>
                                        <div
                                            id="popover-share"
                                            role="tooltip"
                                            class="invisible absolute z-10 inline-block rounded-lg border bg-background px-2 py-1 text-sm opacity-0 shadow-sm transition-opacity duration-300"
                                        >
                                            <div class="px-3 py-2">
                                                <p>اشتراک گذاری</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-grow flex-col">
                                <div class="mb-8 space-y-4">
                                    <div>
                                        <div v-if="selectedSize" class="mb-4">انتخاب سایز</div>
                                        <fieldset class="flex flex-wrap items-center gap-3">
                                            <legend class="sr-only">سایز</legend>
                                            <div v-for="(size,index) in sizes" :key="size">
                                                <div>
                                                    <input
                                                        :id="`variant-desktop-${index}`"
                                                        type="radio"
                                                        name="variant-option"
                                                        class="peer hidden"
                                                        v-model="selectedSize"
                                                        :value="size"
                                                    /><label
                                                    :for="`variant-desktop-${index}`"
                                                    class="relative flex h-10 w-10 cursor-pointer items-center justify-center rounded-full border-2 p-1 text-text/95 shadow duration-200 peer-checked:border-primary peer-disabled:cursor-default 2xl:h-12 2xl:w-12"
                                                >
                                                    <p class="text-sm font-bold md:text-base">{{size}}</p>
                                                </label>
                                                </div>
                                            </div>
                                        </fieldset>
                                    </div>
                                    <div>
                                        <div v-if="selectedColor" class="mb-4">انتخاب رنگ</div>
                                        <fieldset class="flex flex-wrap items-center gap-3">
                                            <legend class="sr-only">رنگ</legend>
                                            <div v-for="(color,index) in colors" :key="color.code">
                                                <div>
                                                    <label
                                                        :for="index"
                                                        class="relative block h-8 w-8"
                                                    ><input
                                                        :id="index"
                                                        type="radio"
                                                        name="color"
                                                        class="peer sr-only"
                                                        v-model="selectedColor"
                                                        :value="color.code"
                                                    /><span
                                                        class="inline-flex h-full w-full cursor-pointer items-center justify-center rounded-full border shadow ring-primary ring-offset-2 duration-150 peer-checked:border-none peer-checked:ring"
                                                        :style="{backgroundColor: color.code}">
                                                    </span>
                                                        <div class="i-lucide-check pointer-events-none absolute inset-0 z-0 m-auto hidden h-5 w-5 text-black duration-150 peer-checked:block">
                                                        </div>
                                                    </label>
                                                </div>
                                            </div>
                                        </fieldset>
                                    </div>
                                </div>
                                <!-- Properties -->
                                <div>
                                    <p class="mb-6 font-medium">ویژگی های محصول</p>
                                    <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                                        <div v-for="([key,value],index) in productMainProps" :key="index" class="space-y-1 rounded-lg bg-background px-4 py-2">
                                            <div class="line-clamp-1 text-xs text-text/60">
                                                {{key}}
                                            </div>
                                            <div class="line-clamp-1 text-sm text-text/95">
                                                {{value}}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="hidden gap-2 md:grid md:grid-cols-2 xl:grid-cols-4">
                        <div
                            class="flex w-full items-center gap-2 rounded-lg border px-2 py-4 text-sm text-text/60"
                        >
                            <div class="i-lucide-timer-reset size-6"></div>
                            هفت روز ضمانت بازگشت کالا
                        </div>
                        <div
                            class="flex w-full items-center gap-2 rounded-lg border px-2 py-4 text-sm text-text/60"
                        >
                            <div class="i-lucide-badge-check size-6"></div>

                            تضمین اصالت کالا
                        </div>
                        <div
                            class="flex w-full items-center gap-2 rounded-lg border px-2 py-4 text-sm text-text/60"
                        >
                            <div class="i-lucide-headset size-6"></div>

                            هفت روز هفته
                        </div>
                        <div
                            class="flex w-full items-center gap-2 rounded-lg border px-2 py-4 text-sm text-text/60"
                        >
                            <div class="i-lucide-earth size-6"></div>

                            ارسال به سراسر ایران
                        </div>
                    </div>
                </div>
                <!-- Desktop Add to Cart -->
                <div class="sticky top-36 col-span-3 hidden h-fit rounded-lg bg-muted px-4 py-6 shadow-md lg:block">
                    <div class="mb-5 rounded-lg p-3"
                         :class="product.stock_status === 'in_stock'
                            ? 'bg-success/10'
                            : 'bg-rose-500'"
                    >
                        <div class="flex items-center justify-between">
                            <span class="text-sm">وضعیت کالا</span>
                            <span class="text-sm font-medium">{{product.stock_status === 'in_stock'? 'موجود در انبار' : 'ناموجود'}}</span>
                        </div>
                    </div>
                    <div class="mb-5 border-b border-text/10 pb-4">
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-text/70">گارانتی</span>
                            <span class="text-sm">۱۸ ماهه</span>
                        </div>
                    </div>
                    <div class="mb-6">
                        <div class="flex justify-between">
                            <div v-show="product.discount > 0">
                                <div class="flex flex-col gap-1">
                                    <div class="w-9 rounded-full bg-warning text-center text-sm text-white">
                                        {{ product.discount }}%
                                    </div>
                                    <del class="text-sm text-text/60">
                                        {{ persianPrice(selectedVariant?.price ?? product.price) }}
                                    </del>
                                </div>
                            </div>
                            <div class="flex flex-col items-end">
                                <div class="flex items-center gap-1">
                                    <span class="text-xl font-bold">
                                        {{ persianPrice(calcDiscount(selectedVariant?.price ?? product.price, product.discount)) }}
                                    </span>
                                    <span class="text-xs text-text/60">تومان</span>
                                </div>
                                <span class="text-xs text-text/60">
                                    قیمت با احتساب تخفیف
                                </span>
                            </div>
                        </div>
                    </div>
                    <button
                        v-if="product.stock <= 0"
                        disabled
                        class="bg-secondary mb-4 w-full py-2.5"
                    >
                        ناموجود
                    </button>
                    <button
                        v-else-if="!isInCart"
                        @click="cart.add(product,selectedVariant)"
                        class="btn-primary mb-4 w-full py-2.5"
                        aria-label="Add to Cart"
                    >
                        افزودن به سبد خرید
                    </button>
                    <div
                        v-else
                        class="mb-4 flex items-center justify-between gap-3 rounded-2xl border p-3 shadow-sm"
                    >
                        <div class="flex flex-col text-right">
                            <button
                                @click="router.get(route('checkout-cart'))"
                                class="mt-1 text-sm text-primary transition hover:text-primary/80"
                            >
                                مشاهده سبد خرید
                            </button>
                        </div>
                        <div class="flex items-center rounded-2xl border px-2 py-1 shadow-sm">
                            <button
                                @click="cart.updateQty(product.id, selectedVariant?.id ?? null, cartItem.quantity + 1)"
                                :disabled="cartItem.quantity >= (selectedVariant?.stock ?? product.stock)"
                                type="button"
                                class="i-lucide-plus size-6 text-success">
                            </button>
                            <input
                                :value="cartItem.quantity"
                                disabled=""
                                type="number"
                                class="flex h-5 w-10 grow select-none items-center justify-center bg-transparent text-center text-sm outline-none"
                            />
                            <button
                                @click="cart.updateQty(product.id, selectedVariant?.id ?? null, cartItem.quantity - 1)"
                                type="button"
                                class="i-lucide-minus size-6 text-warning"
                                :class="cartItem.quantity <= 1 ? 'i-lucide-trash' : 'i-lucide-minus'"
                            >
                            </button>
                        </div>
                    </div>
                    <div class="space-y-3 text-sm text-text/70">
                        <div>✓ تضمین اصالت کالا</div>
                        <div>✓ امکان بازگشت کالا</div>
                        <div>✓ پشتیبانی ۲۴ ساعته</div>
                    </div>
                </div>
                <!-- Mobile Add to Cart -->
                <div
                    data-onscrollclass="translate-y-1/2"
                    class="fixed inset-x-0 bottom-0 z-20 rounded-t-xl bg-muted px-4 pb-20 pt-4 transition-all duration-300 lg:hidden"
                >
                    <div v-if="!isInCart">
                        <button
                            @click="cart.add(product,selectedVariant)"
                            class="btn-primary w-full py-2"
                            aria-label="Add to Cart">
                            افزودن | {{persianPrice(calcDiscount(selectedVariant?.price ?? product.price, product.discount)) }} <span class="text-xs"> تومان </span>
                        </button>
                    </div>
                    <div
                        v-else
                        class="flex items-center justify-between gap-2 rounded-2xl border bg-background px-3 py-2 shadow-sm"
                    >
                        <button
                            @click="router.get(route('checkout-cart'))"
                            class="text-sm font-medium text-primary"
                        >
                            مشاهده سبد خرید
                        </button>
                        <div class="flex items-center rounded-xl border px-1.5 py-1">
                            <button
                                @click="cart.updateQty(product.id, selectedVariant?.id ?? null, cartItem.quantity + 1)"
                                type="button"
                                class="i-lucide-plus size-5 text-success"
                            >
                            </button>
                            <span class="w-6 text-center text-sm font-bold">
                                {{ cartItem.quantity }}
                            </span>
                            <button
                                @click="cart.updateQty(product.id, selectedVariant?.id ?? null, cartItem.quantity - 1)"
                                type="button"
                                class="size-5 text-warning"
                                :class="cartItem.quantity <= 1 ? 'i-lucide-trash' : 'i-lucide-minus'"
                            >
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Related Products -->
            <div v-show="relatedProducts.length" class="mb-16">
                <div class="mb-6 flex items-center justify-between gap-x-6 text-nowrap">
                    <h2 class="font-semiBold lg:text-xl">محصولات های مرتبط</h2>
                    <div class="h-[0.25px] w-full bg-secondary"></div>
                </div>
                <div>
                    <Swiper
                        :breakpoints="{
                            0: { slidesPerView: 2.1, spaceBetween: 6 },
                            480: { slidesPerView: 2.8, spaceBetween: 15 },
                            640: { slidesPerView: 3.3, spaceBetween: 15 },
                            768: { slidesPerView: 4, spaceBetween: 15 },
                            1024: { slidesPerView: 5, spaceBetween: 20 },
                            1280: { slidesPerView: 6, spaceBetween: 20 }
                        }"
                        class="product-slider !px-px pt-4"
                    >
                        <SwiperSlide
                            v-for="relatedProduct in relatedProducts"
                            :key="relatedProduct.id"
                        >
                            <div
                                class="border-gradient relative rounded-[--product-card-radius] p-px [--product-card-radius:theme(borderRadius.2xl)] before:absolute before:-inset-px before:h-[calc(100%+2px)] before:w-[calc(100%+2px)] before:rounded-[--product-card-radius] before:content-['']"
                            >
                                <Link
                                    :href="route('product-details', {
                                        id: relatedProduct.id,
                                        slug: relatedProduct.slug
                                    })"
                                    class="relative block overflow-hidden rounded-[calc(var(--product-card-radius)-1px)] bg-muted"
                                >
                                    <div class="mb-4 bg-secondary p-2 lg:p-4">
                                        <div
                                            v-show="relatedProduct.discount > 0"
                                            class="absolute right-2 top-0 rounded-b-full bg-warning px-1 py-1.5 text-center text-sm font-medium text-white md:text-base"
                                        >
                                            {{ relatedProduct.discount }}%
                                        </div>

                                        <img
                                            :src="relatedProduct.main_image ? `/storage/${relatedProduct.main_image}` : ''"
                                            :alt="relatedProduct.title"
                                            class="aspect-[1/1] w-full rounded-xl object-cover"
                                        />
                                    </div>
                                    <div class="mb-1 px-2 lg:px-4">
                                        <p class="line-clamp-2 h-10 text-sm xs:h-12 xs:text-base">
                                            {{ relatedProduct.title }}
                                        </p>
                                        <div class="gap-x-1 text-end font-bold text-primary">
                                            <div class="h-5 text-end text-sm text-text/50 xs:text-base">
                                                <del v-show="relatedProduct.discount > 0">
                                                    {{ persianPrice(relatedProduct.price) }}
                                                </del>
                                            </div>
                                            <span class="text-sm xs:text-base">
                                                {{ persianPrice(calcDiscount(relatedProduct.price, relatedProduct.discount)) }}
                                            </span>
                                            <span class="text-sm font-light">
                                                تومان
                                            </span>
                                        </div>
                                    </div>
                                    <div class="h-8 px-2 lg:px-4"></div>
                                </Link>
                            </div>
                        </SwiperSlide>
                    </Swiper>
                </div>
            </div>
            <!-- Information -->
            <div class="rounded-lg bg-muted px-4 py-6 shadow-md">
                <!-- Tabs -->
                <ul class="mb-6 flex justify-between gap-x-2 border-b text-center text-sm font-medium xs:justify-start xs:gap-x-4 xs:text-base">
                    <li>
                        <div
                            data-scroll-to="description"
                            class="inline-block cursor-pointer rounded-t-lg border-b-2 border-transparent px-2 pb-2 duration-200 hover:text-primary"
                        >
                            معرفی
                        </div>
                    </li>
                    <li>
                        <div
                            data-scroll-to="specs"
                            class="inline-block cursor-pointer rounded-t-lg border-b-2 border-transparent px-2 pb-2 duration-200 hover:text-primary"
                        >
                            مشخصات
                        </div>
                    </li>
                    <li>
                        <div
                            data-scroll-to="comment"
                            class="inline-block cursor-pointer rounded-t-lg border-b-2 border-transparent px-2 pb-2 duration-200 hover:text-primary"
                        >
                            دیدگاه ها
                        </div>
                    </li>
                </ul>
                <div class="divide-y divide-border">
                    <!-- description -->
                    <div class="py-6">
                        <div id="description" class="-translate-y-36"></div>
                        <div class="relative mb-16 w-fit text-2xl font-medium">
                            معرفی
                            <span class="absolute right-0 top-10 h-[3px] w-full rounded-full bg-primary"></span>
                        </div>
                        <div data-show-more>
                            <div
                                data-show-max="450"
                                class="mb-4 max-w-full overflow-hidden"
                            >
                                <article
                                    class="prose !max-w-full dark:prose-invert [&_a]:text-primary [&_a]:no-underline [&_img]:mx-auto [&_img]:rounded-xl [&_ul]:list-inside"
                                >
                                    <h2>{{product.title}}</h2>
                                    <h3>توضیحات محصول</h3>
                                    <p>{{product.description}}</p>
                                    <p>
                                        <img
                                            :src="product.main_image"
                                            :alt="product.title"
                                        />
                                    </p>
                                </article >
                            </div>
                            <div class="relative flex justify-center">
                                <button
                                    data-show-more-button
                                    type="button"
                                    data-drawer-target="description-drawer"
                                    data-drawer-show="description-drawer"
                                    data-drawer-placement="bottom"
                                    class="hidden text-primary duration-300 hover:text-primary/80"
                                >
                                    مشاهده بیشتر
                                </button>
                            </div>
                        </div>
                    </div>
                    <!-- Specs -->
                    <div class="py-6">
                        <div id="specs" class="-translate-y-60"></div>
                        <div class="relative mb-16 w-fit text-2xl font-medium">
                            مشخصات
                            <span class="absolute right-0 top-10 h-[3px] w-full rounded-full bg-primary"></span>
                        </div>

                        <div data-show-more>
                            <div
                                data-show-max="450"
                                class="prose mb-4 max-w-full overflow-hidden dark:prose-invert"
                            >
                                <ul class="w-full space-y-6 text-sm">
                                    <li v-for="([key,value],index) in attributes" class="grid grid-cols-3 gap-x-2 lg:grid-cols-5" :key="index">
                                        <div class="col-span-1 text-text/60">{{key}}</div>
                                        <div class="col-span-2 border-b pb-4 text-text/95 lg:col-span-4">
                                            <ul class="space-y-4">
                                                <li>{{value}}</li>
                                            </ul>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                            <div class="relative flex justify-center">
                                <button
                                    data-show-more-button
                                    type="button"
                                    data-drawer-target="specs-drawer"
                                    data-drawer-show="specs-drawer"
                                    data-drawer-placement="bottom"
                                    class="hidden text-primary duration-300 hover:text-primary/80"
                                >
                                    مشاهده بیشتر
                                </button>
                            </div>
                        </div>
                    </div>
                    <!-- Comments -->
                    <div class="py-6">
                        <div id="comment" class="-translate-y-60"></div>
                        <div class="relative mb-16 w-fit text-2xl font-medium">
                            دیدگاه ها
                            <span class="absolute right-0 top-10 h-[3px] w-full rounded-full bg-primary"></span>
                        </div>
                        <div class="grid grid-cols-12 gap-y-8 md:gap-8">
                            <!-- Submit new Comment -->
                            <CommentForm
                                :theProduct="product"
                                :replyComment="reply"
                                @cancel-reply="cancelReply"
                            />
                            <div class="order-first col-span-12 mb-10 overflow-hidden md:order-last md:col-span-8 lg:col-span-9">
                                <!-- Desktop Comment -->
                                <DesktopComments
                                    :comments="comments"
                                    :pageNext="nextPage"
                                    :isLoading="isLoading"
                                    :theBuyers="buyers"
                                    @load-more="loadMore"
                                    @reply-comment="replyCommentForm"
                                />
                                <!-- Mobile Comment -->
                                <MobileComments
                                    :comments="comments"
                                    :pageNext="nextPage"
                                    :isLoading="isLoading"
                                    :theBuyers="buyers"
                                    @load-more="loadMore"
                                />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <!-- Modals -->
    <!-- Share Modal -->
    <TransitionRoot appear :show="shareModal" as="template">
        <Dialog as="div" class="relative z-50" @close="shareModal = false">
            <TransitionChild
                as="template"
                enter="duration-300 ease-out"
                enter-from="opacity-0"
                enter-to="opacity-100"
                leave="duration-200 ease-in"
                leave-from="opacity-100"
                leave-to="opacity-0"
            >
                <div class="fixed inset-0 bg-black/40 backdrop-blur-sm" />
            </TransitionChild>
            <div class="fixed inset-0 overflow-y-auto">
                <div class="flex min-h-full items-center justify-center p-4">
                    <TransitionChild
                        as="template"
                        enter="duration-300 ease-out"
                        enter-from="opacity-0 scale-95"
                        enter-to="opacity-100 scale-100"
                        leave="duration-200 ease-in"
                        leave-from="opacity-100 scale-100"
                        leave-to="opacity-0 scale-95"
                    >
                        <DialogPanel
                            class="w-full max-w-sm overflow-hidden rounded-lg border bg-muted shadow"
                        >
                            <!-- Header -->
                            <div class="px-4 py-5 sm:px-6">
                                <div class="flex items-center justify-between">
                                    <DialogTitle class="text-lg">
                                        اشتراک گذاری
                                    </DialogTitle>

                                    <button
                                        @click="shareModal = false"
                                        class="text-text/60 transition hover:text-text/95"
                                    >
                                        <div class="i-lucide-x size-6"></div>
                                    </button>
                                </div>
                            </div>

                            <!-- Body -->
                            <div class="space-y-6 px-4 py-5 sm:p-6">
                                <div class="flex items-center gap-4">
                                    <button
                                        class="text-primary"
                                        :data-copy-clipboard="currentUrl"
                                    >
                                        <div class="i-lucide-copy size-6"></div>
                                        <div class="i-lucide-check hidden size-6"></div>
                                    </button>

                                    <div class="w-full">
                                        <div
                                            class="line-clamp-1 w-full select-none rounded-lg border px-4 py-3"
                                        >
                                            <input
                                                :value="currentUrl"
                                                readonly
                                                class="w-full bg-transparent text-left outline-none"
                                            />
                                        </div>
                                    </div>
                                </div>

                                <!-- Footer -->
                                <div class="flex justify-end">
                                    <button
                                        @click="shareModal = false"
                                        class="btn-warning w-full rounded-lg px-4 py-2 md:w-auto"
                                    >
                                        بستن
                                    </button>
                                </div>
                            </div>
                        </DialogPanel>
                    </TransitionChild>
                </div>
            </div>
        </Dialog>
    </TransitionRoot>
    <!-- Gallery Modal -->
    <div
        v-if="allImages.length"
        id="gallery-modal"
        tabindex="-1"
        aria-hidden="true"
        class="fixed left-0 right-0 top-0 z-50 hidden h-[calc(100%-1rem)] max-h-full w-full overflow-y-auto overflow-x-hidden p-4 md:inset-0"
    >
        <div class="relative max-h-full w-full max-w-5xl">
            <div class="overflow-hidden rounded-lg border bg-muted shadow">
                <!-- Header -->
                <div class="px-4 py-5 sm:px-6">
                    <div class="flex items-center justify-between">
                        <h3 class="md:text-lg text-primary">
                            تصاویر {{product.title}}
                        </h3>

                        <button
                            class="text-text/60 duration-300 hover:text-text/95"
                            data-modal-hide="gallery-modal"
                            type="button"
                        >
                            <div class="i-lucide-x size-6"></div>
                            <span class="sr-only">Close menu</span>
                        </button>
                    </div>
                </div>
                <div class="space-y-6 px-4 py-5 sm:p-6">
                    <!-- Content -->
                    <div class="flex flex-col gap-4">
                        <div>
                            <div class="swiper product-gallery-swiper">
                                <div class="swiper-wrapper">
                                    <div v-for="img in allImages" :key="img.id" class="swiper-slide">
                                        <img
                                            :src="img.image_path??''"
                                            :alt="img.alt_text"
                                            class="mx-auto min-h-[500px] min-w-[500px]"
                                            loading="lazy"
                                        />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Drawers -->
    <!-- Description Drawer -->
    <div
        id="description-drawer"
        class="fixed inset-x-0 bottom-0 z-40 mx-auto h-[90dvh] w-full translate-y-full overflow-y-auto rounded-t-xl border-t bg-muted transition-transform duration-500 lg:max-w-3xl"
        tabindex="-1"
        aria-labelledby="description-drawer"
    >
        <div class="flex h-full flex-col gap-4">
            <div class="flex items-center justify-between p-4">
                <div class="text-lg font-medium">معرفی</div>
                <button
                    class="text-text/60 duration-300 hover:text-text/95"
                    data-drawer-hide="description-drawer"
                    type="button"
                >
                    <div class="i-lucide-x size-6"></div>

                    <span class="sr-only">Close menu</span>
                </button>
            </div>

            <div class="grow overflow-y-auto px-4">
                <article
                    class="container prose !max-w-xl dark:prose-invert [&_a]:text-primary [&_a]:no-underline [&_img]:mx-auto [&_img]:rounded-xl [&_ul]:list-inside"
                >
                    <h2>{{product.title}}</h2>
                    <h3>توضیحات محصول</h3>
                    <p>{{product.description}}</p>
                    <p>
                        <img
                            :src="product.main_image??''"
                            :alt="product.title"
                        />
                    </p>
                </article>
            </div>
        </div>
    </div>
    <!-- Specs Drawer -->
    <div
        id="specs-drawer"
        class="fixed inset-x-0 bottom-0 z-40 mx-auto max-h-[90dvh] w-full translate-y-full overflow-y-auto rounded-t-xl border-t bg-muted transition-transform duration-500 lg:max-w-3xl"
        tabindex="-1"
        aria-labelledby="specs-drawer"
    >
        <div class="flex h-full flex-col gap-4">
            <div class="flex items-center justify-between p-4">
                <div class="text-lg font-medium">مشخصات</div>
                <button
                    class="text-text/60 duration-300 hover:text-text/95"
                    data-drawer-hide="specs-drawer"
                    type="button"
                >
                    <div class="i-lucide-x size-6"></div>

                    <span class="sr-only">Close menu</span>
                </button>
            </div>

            <div class="grow overflow-y-auto pb-20">
                <ul class="container w-full space-y-6 text-sm">
                    <li v-for="([key,value]) in attributes" :key="key" class="grid grid-cols-3 gap-x-2 lg:grid-cols-5">
                        <div class="col-span-1 text-text/60">{{key}}</div>
                        <div class="col-span-2 border-b pb-4 text-text/95 lg:col-span-4">
                            <ul class="space-y-4">
                                <li>{{value}}</li>
                            </ul>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</template>

<style scoped>

</style>
