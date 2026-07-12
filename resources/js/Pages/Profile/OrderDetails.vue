<script setup>
    import ProfileSidebar from "@/Components/ProfileSidebar.vue";
    import Main from "@/Layouts/Main.vue";
    import {Head, Link} from "@inertiajs/vue3";
    import {persianPrice} from "../../Scripts/app.js";
    import moment from "moment-jalaali";
    moment.loadPersian({ usePersianDigits: true, dialect: 'persian-modern' });
    import {computed, onMounted, onUnmounted, ref} from "vue";
    defineOptions({layout:Main});
    const props = defineProps({
        sidebarData: Object,
        order: Object,
    });
    const toPersianDayMonth = (date) => {
        if (!date) return '';
        return moment(date).format('jDD / jMMMM / jYYYY');
    };
    const jTime = (date) => moment(date).format("mm : HH");
    const now = ref(Date.now());
    let timer;
    const expiresTime = (expiresAt) => {
        const diff = new Date(expiresAt).getTime() - now.value;
        return Math.max(Math.floor(diff / 60000),0);
    }
    onMounted(() => {
        timer = setInterval(() => {
            now.value = Date.now();
        }, 1000);
    });
    onUnmounted(() => {
        clearInterval(timer);
    });
    const orderAddress = computed(() => {
        const base = props.order.shipping_address;
        return `${base.state},${base.city} ${base.address} پلاک ${base.plaque} واحد ${base.unit}`;
    });
    const recipient = computed(() => {
        const base = props.order.shipping_address;
        const fullName = `${base.first_name ?? ''} ${base.last_name ?? ''}`.trim();
        return fullName || 'اعلام نشده'
    });
    const orderStatusMap = {
        pending: {
            text: 'در انتظار تایید',
            textColor: 'text-yellow-500 dark:text-yellow-400',
            bgColor: 'bg-yellow-500 dark:bg-yellow-400',
            progress: 'width: 25%',
            icon: 'i-ic-baseline-pending-actions'
        },
        processing: {
            text: 'درحال پردازش',
            textColor: 'text-sky-500 dark:text-sky-400',
            bgColor: 'bg-sky-500 dark:bg-sky-400',
            progress: 'width: 50%',
            icon: 'i-clarity-process-on-vm-line'
        },
        shipped: {
            text: 'ارسال شده',
            textColor: 'text-teal-500 dark:text-teal-400',
            bgColor: 'bg-teal-500 dark:bg-teal-400',
            progress: 'width: 75%',
            icon: 'i-carbon-delivery'
        },
        completed: {
            text: 'تحویل داده شده',
            textColor: 'text-success',
            bgColor: 'bg-success',
            progress: 'width: 100%',
            icon: 'i-icon-park-outline-delivery'
        },
        cancelled: {
            text: 'لغو شده',
            textColor: 'text-warning',
            bgColor: 'bg-warning',
            progress: 'width: 100%',
            icon: 'i-lucide-circle-x'
        }
    }
    const paymentStatusMap = {
        paid: {
            text: 'پرداخت شده',
            color: 'text-success',
            icon: 'i-lucide-circle-check'
        },
        unpaid: {
            text: 'در انتظار پرداخت',
            color: 'text-yellow-500 dark:text-yellow-400',
            icon: 'i-lucide-circle-alert'
        },
        refunded: {
            text: 'برگشت داده شده',
            color: 'text-secondary',
            icon: 'i-lucide-circle-check'
        },
    }
</script>

<template>
    <Head title="جزئیات سفارش"/>
    <main class="flex-grow bg-background pt-[106px]">
        <div class="container grid grid-cols-12 gap-4 pb-28 pt-10 lg:pb-10">
            <!-- Sidebar -->
            <ProfileSidebar
                :sidebar-data="sidebarData"
            />
            <!-- Content -->
            <div class="col-span-12 lg:col-span-9">
                <div class="rounded-lg bg-muted shadow">
                    <div class="p-5">
                        <div class="mb-16 flex justify-between">
                            <h1 class="relative w-fit font-medium lg:text-lg">
                                جزئیات سفارش {{order.id}}
                                <span class="absolute right-0 top-10 h-[3px] w-full animate-fill-border rounded-full bg-primary"></span>
                            </h1>
                            <Link
                                :href="route('profile-orders')"
                                class="btn-primary flex items-center gap-1 px-4 py-1.5"
                            >
                                برگشت
                                <span class="i-lucide-chevron-left size-5"></span>
                            </Link>
                        </div>
                        <div class="mb-8">
                            <div class="block rounded-lg border p-4 shadow">
                                <div class="pb-6">
                                    <div
                                        class="flex items-center gap-x-2"
                                        :class="paymentStatusMap[order.payment_status].color"
                                    >
                                        <div class="i-lucide-circle-check size-6"></div>
                                        <p class="font-medium md:text-lg">
                                            {{paymentStatusMap[order.payment_status].text}}
                                        </p>
                                    </div>
                                </div>
                                <div class="mb-6 flex flex-col gap-6 xl:flex-row xl:justify-between xl:gap-16">
                                    <div class="flex flex-col gap-4 md:flex-row">
                                        <div v-show="order.payment_status === 'unpaid'" class="flex items-center justify-between gap-x-2 md:justify-start">
                                            <div class="text-sm text-text/60 md:text-base">
                                                زمان باقیمانده
                                            </div>
                                            <div class="text-sm text-warning md:text-base">
                                                <div>{{expiresTime(order.expires_at)}} دقیقه</div>
                                            </div>
                                        </div>
                                        <div class="flex items-center justify-between gap-x-2 md:justify-start">
                                            <div class="text-sm text-text/60 md:text-base">
                                                شماره سفارش
                                            </div>
                                            <div class="text-sm text-text/95 md:text-base">
                                                {{order.id}}
                                            </div>
                                        </div>
                                        <div class="flex items-center justify-between gap-x-2 md:justify-start">
                                            <div class="text-sm text-text/60 md:text-base">
                                                مبلغ کل
                                            </div>
                                            <div class="flex items-center gap-1 text-primary">
                                                <div class="font-bold md:text-lg">
                                                    {{persianPrice(order.amount)}}
                                                </div>
                                                <div class="text-sm md:text-base">تومان</div>
                                            </div>
                                        </div>
                                        <div class="flex items-center justify-between gap-x-2 md:justify-start">
                                            <div class="text-sm text-text/60 md:text-base">
                                                تاریخ
                                            </div>
                                            <div class="flex items-center gap-1 text-text/95">
                                                {{toPersianDayMonth(order.paid_at)}}
                                            </div>
                                        </div>
                                    </div>
                                    <div v-show="order.payment_status !== 'unpaid'" class="flex flex-grow flex-col gap-y-4">
                                        <div
                                            class="flex items-center gap-x-2"
                                            :class="orderStatusMap[order.status].textColor"
                                        >
                                            <div class="i-icon-park-outline-delivery size-5"></div>
                                            <p class="text-sm font-medium md:text-base">
                                                {{orderStatusMap[order.status].text}}
                                            </p>
                                        </div>
                                        <div class="relative h-2 w-full rounded-full bg-secondary">
                                            <span
                                                class="absolute inset-y-0 right-0 rounded-full"
                                                :class="orderStatusMap[order.status].bgColor"
                                                :style="orderStatusMap[order.status].progress"
                                            ></span>
                                        </div>
                                        <div
                                            class="flex items-center justify-between text-sm md:text-base"
                                            :class="orderStatusMap[order.status].textColor"
                                        >
                                            <span>{{toPersianDayMonth(order.updated_at)}}</span>
                                            <span> ساعت {{jTime(order.updated_at)}} </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="mb-8">
                            <div class="rounded-lg border p-4 shadow">
                                <div class="mb-6 flex flex-col flex-wrap gap-4 md:flex-row">
                                    <div class="flex items-center justify-between gap-x-2 lg:justify-start">
                                        <div class="text-sm text-text/60 md:text-base">
                                            مبلغ مرسوله ها
                                        </div>
                                        <div class="flex items-center gap-1 text-primary">
                                            <span class="font-bold md:text-lg">
                                                {{persianPrice(order.total_price)}}
                                            </span>
                                            <span class="text-sm md:text-base">تومان</span>
                                        </div>
                                    </div>
                                    <div class="flex items-center justify-between gap-x-2 lg:justify-start">
                                        <div class="text-sm text-text/60 md:text-base">
                                            تخفیف
                                        </div>
                                        <div class="flex items-center gap-1 text-warning">
                                            <span class="font-bold md:text-lg">
                                                {{persianPrice(order.discount_amount)}}
                                            </span>
                                            <span class="text-sm md:text-base">تومان</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="flex flex-col gap-4 md:flex-row">
                                    <div class="flex justify-between gap-x-2 lg:justify-start">
                                        <div class="text-sm text-text/60 md:text-base">
                                            روش ارسال
                                        </div>
                                        <div class="text-sm text-text/95 md:text-base">
                                            تیپاکس
                                        </div>
                                    </div>
                                    <div class="flex justify-between gap-x-2 lg:justify-start">
                                        <div class="text-sm text-text/60 md:text-base">
                                            هزینه ارسال
                                        </div>
                                        <div>
                                            <div class="flex items-center gap-1 text-primary">
                                                <span class="font-bold md:text-lg">
                                                    {{(order.total_price - order.discount_amount) >= 5000000 ? 'رایگان' : '80,000'}}
                                                </span>
                                                <span
                                                    v-show="(order.total_price - order.discount_amount) < 5000000" class="text-sm md:text-base"
                                                >تومان</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex justify-between gap-x-2 lg:justify-start">
                                        <div class="text-sm text-text/60 md:text-base">
                                            کد پیگیری مرسوله
                                        </div>
                                        <div class="text-sm text-text/95 md:text-base">
                                            ثبت نشده
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="mb-8">
                            <h3 class="mb-8 flex items-center gap-x-4 text-lg text-text/80">
                                <span class="h-2 w-2 rounded-full bg-primary"></span>
                                آدرس تحویل سفارش
                            </h3>
                            <div class="rounded-lg border p-4 shadow">
                                <div class="mb-4 flex items-center justify-between gap-x-2 sm:mb-2">
                                    <p class="line-clamp-2 h-10 text-sm text-text/95 xs:text-base sm:line-clamp-1 sm:h-6">
                                        {{orderAddress}}
                                    </p>
                                </div>
                                <div class="flex items-center justify-between gap-x-2">
                                    <p class="line-clamp-1 text-sm text-text/60">
                                        {{recipient}}
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="mb-8">
                            <h3 class="mb-8 flex items-center gap-x-4 text-lg text-text/80">
                                <span class="h-2 w-2 rounded-full bg-primary"></span>
                                اقلام سفارش
                                <span class="text-sm text-text/60"> ( {{order.order_items.length}} کالا ) </span>
                            </h3>
                            <ul class="divide-y divide-border">
                                <li v-for="item in order.order_items" :key="item.id">
                                    <div class="py-4 sm:py-6">
                                        <div
                                            class="grid grid-cols-2 items-center justify-start gap-2 xs:grid-cols-3 xs:gap-6 sm:grid-cols-4 xl:grid-cols-6"
                                        >
                                            <div class="row-span-2 min-w-fit xs:mx-auto">
                                                <Link :href="route('product-details',
                                                {id:item.product_id,slug:item.product.slug})">
                                                    <img
                                                        src="/images/p1.png"
                                                        :alt="item.product.title"
                                                        class="h-25 w-25 rounded-lg object-cover sm:h-28 sm:w-28"
                                                    />
                                                </Link>
                                            </div>
                                            <div
                                                class="row-span-2 space-y-3 xs:col-span-2 sm:col-span-3 xl:col-span-5"
                                            >
                                                <Link
                                                    :href="route('product-details',
                                                {id:item.product_id,slug:item.product.slug})"
                                                    class="line-clamp-2 text-sm md:text-base">
                                                    {{item.product.title}}
                                                </Link>
                                                <div v-if="item.variant" class="flex flex-col gap-2">
                                                    <div class="flex items-center gap-2">
                                                        <div class="flex items-center gap-2">
                                                            <div>سایز</div>
                                                            <div>
                                                                <div>{{item.variant.size}}</div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="flex items-center gap-2">
                                                        <div>رنگ</div>
                                                        <div>
                                                            <div
                                                                class="h-6 w-6 rounded-full border-2"
                                                                :style="{backgroundColor : item.variant.color_code}">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="flex items-center gap-x-2 xs:justify-center">
                                                <div
                                                    class="flex h-10 w-24 items-center justify-center gap-x-3 rounded-lg border px-4 py-1 sm:w-28"
                                                >
                                                    <div class="flex h-5 w-5 select-none items-center justify-center text-sm font-medium sm:h-6 sm:w-6 sm:text-lg">
                                                        {{item.quantity}}
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row-span-2 xs:col-span-2 sm:col-span-3 xl:col-span-5">
                                                <del v-if="item.product.discount > 0" class="flex items-center gap-1 text-sm text-warning xs:col-span-2 sm:col-span-3 lg:text-lg xl:col-span-5">
                                                    {{persianPrice(item.price)}}
                                                </del>
                                                <div
                                                    class="flex items-center gap-1 text-primary xs:col-span-2 sm:col-span-3 lg:text-lg xl:col-span-5"
                                                >
                                                    <span class="font-bold">{{persianPrice(item.price - item.discount_amount)}}</span>
                                                    <span class="text-sm lg:text-base"> تومان</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</template>

<style scoped>

</style>
