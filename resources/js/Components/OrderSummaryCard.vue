<script setup>
    import {persianPrice} from "@/Scripts/app.js";
    import {Link} from "@inertiajs/vue3";
    import moment from "moment-jalaali";
    moment.loadPersian({ usePersianDigits: true, dialect: 'persian-modern' });
    import {onMounted, onUnmounted, ref} from "vue";
    const props = defineProps({
        orders: Object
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
    <Link
        v-for="order in orders"
        :key="order.id"
        :href="route('order-details',{id: order.id})"
        class="block rounded-lg border p-4 shadow"
    >
        <div class="flex items-center justify-between pb-6">
            <div
                class="flex items-center gap-x-2"
                :class="paymentStatusMap[order.payment_status].color"
            >
                <div
                    class="i-lucide-circle-check size-6"
                    :class="paymentStatusMap[order.payment_status].icon"
                ></div>
                <p class="font-medium md:text-lg">
                    {{paymentStatusMap[order.payment_status].text}}
                </p>
            </div>
            <div class="i-lucide-chevron-left size-6"></div>
        </div>
        <div class="flex flex-col gap-6 xl:flex-row xl:justify-between xl:gap-16">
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
                <div v-show="order.paid_at" class="flex items-center justify-between gap-x-2 md:justify-start">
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
                    <div class="i-ic-baseline-pending-actions size-5"></div>
                    <p class="text-sm font-medium md:text-base">
                        {{orderStatusMap[order.status].text}}
                    </p>
                </div>
                <div class="relative h-2 w-full rounded-full bg-secondary">
                    <span
                        class="absolute inset-y-0 right-0 rounded-full"
                        :class="orderStatusMap[order.status].bgColor"
                        :style="orderStatusMap[order.status].progress">
                    </span>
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
    </Link>
</template>

<style scoped>

</style>
