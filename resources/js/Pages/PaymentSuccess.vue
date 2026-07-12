<script setup>
    import moment from "moment-jalaali";
    import {Head, Link} from "@inertiajs/vue3";
    moment.loadPersian({ usePersianDigits: true, dialect: 'persian-modern' });
    const props = defineProps({
        order: Object
    });
    const toPersianDayMonth = (date) => {
        if (!date) return '';
        return moment(date).format('dddd jDD jMMMM jYYYY');
    };
</script>

<template>
    <Head title="پرداخت موفق"/>
    <main class="flex-grow bg-background pt-[106px]">
        <div class="pt-10">
            <div class="container">
                <div class="relative mx-auto max-w-[500px] overflow-hidden rounded-lg bg-muted p-5">
                    <div>
                        <div class="relative h-10 w-full">
                            <div class="absolute -top-24 h-full w-full">
                                <div
                                    class="relative flex h-full w-full items-center justify-center [--baseOpacity:1] [--baseSize:80px] [--duration:1.5s] [--opacityStep:0.05] [--scale:1.2] [--sizeStep:64px]"
                                >
                                    <div class="ripple absolute rounded-full bg-success/10 [--i:0]"></div>
                                    <div class="ripple absolute rounded-full bg-success/10 [--i:1]"></div>
                                    <div class="ripple absolute rounded-full bg-success/10 [--i:2]"></div>
                                    <div class="ripple absolute rounded-full bg-success/10 [--i:3]"></div>
                                </div>
                            </div>
                        </div>
                        <div class="relative">
                            <h1 class="mb-10 flex items-center justify-center gap-2 text-center text-lg text-success lg:text-xl">
                                <div class="i-carbon-checkmark-outline size-7"></div>
                                پرداخت شما موفق بود!
                            </h1>
                            <ul class="mb-8 space-y-2">
                                <li class="grid grid-cols-2 rounded-lg bg-background px-4 py-3 text-sm md:text-base">
                                    <div class="col-span-1 text-text/60">شماره سفارش</div>
                                    <div class="col-span-1 break-words text-center tracking-wider text-text/95">
                                        {{order.id}}
                                    </div>
                                </li>
                                <li class="grid grid-cols-2 rounded-lg bg-background px-4 py-3 text-sm md:text-base">
                                    <div class="col-span-1 text-text/60">شماره پیگیری</div>
                                    <div class="col-span-1 break-words text-center tracking-wider text-text/95">
                                        {{order.ref_id}}
                                    </div>
                                </li>
                                <li class="grid grid-cols-2 rounded-lg bg-background px-4 py-3 text-sm md:text-base">
                                    <div class="col-span-1 text-text/60">تاریخ</div>
                                    <div class="col-span-1 break-words text-center text-text/95">
                                        {{toPersianDayMonth(order.paid_at)}}
                                    </div>
                                </li>
                            </ul>

                            <div class="flex items-center justify-center gap-2">
                                <button class="btn-primary w-32 py-2 text-center">
                                    پیگیری
                                </button>
                                <Link
                                    :href="route('home')"
                                    class="w-32 rounded-lg bg-secondary py-2 text-center"
                                >
                                    بازگشت
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>
                <div></div>
            </div>
        </div>
    </main>
</template>

<style scoped>

</style>
