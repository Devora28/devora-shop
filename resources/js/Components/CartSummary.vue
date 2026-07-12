<script setup>
    import {persianPrice} from "@/Scripts/app.js";
    import {useCartStore} from "@/stores/cart.js";
    import {computed, ref} from "vue";
    const cart = useCartStore();
    const totalOriginalPrice = computed(() =>
        cart.items.reduce((sum, item) => {
            return sum + (item.price * item.quantity);
        }, 0)
    );
    const final = computed(() => {
        return cart.totalPrice >= 5000000 ? cart.totalPrice : cart.totalPrice + 80000;
    });
</script>

<template>
    <div v-if="cart.count > 0" class="lg:col-span-4">
        <div class="hidden rounded-lg bg-muted p-4 shadow lg:block">
            <div class="mb-2 divide-y">
                <div class="flex items-center justify-between gap-x-2 py-6">
                    <div class="text-sm text-text/95 lg:text-base">
                        قیمت کالا ها ({{cart.count ?? 0}})
                    </div>
                    <div class="flex items-center gap-1 text-sm lg:text-base">
                        <div class="font-bold">{{persianPrice(totalOriginalPrice)}}</div>
                        <div class="text-xs lg:text-sm">تومان</div>
                    </div>
                </div>
                <div class="flex items-center justify-between gap-x-2 py-6">
                    <div class="text-sm text-text/95 lg:text-base">
                        تخفیف کالا ها
                    </div>
                    <div class="flex items-center gap-1 text-sm font-medium text-warning lg:text-base">
                        <div class="font-bold">{{persianPrice(totalOriginalPrice - cart.totalPrice)}}</div>
                        <div class="text-xs lg:text-sm">تومان</div>
                    </div>
                </div>
                <div v-if="route().current('checkout-shipping')" class="flex items-center justify-between gap-x-2 py-6">
                    <div class="text-sm text-text/95 lg:text-base">
                        هزینه ارسال
                    </div>
                    <div class="flex items-center gap-1 text-sm lg:text-base">
                        <div class="font-bold">{{cart.totalPrice >= 5000000 ? 'رایگان' : persianPrice(80000)}}</div>
                        <div v-if="cart.totalPrice < 5000000" class="text-xs lg:text-sm">تومان</div>
                    </div>
                </div>
                <div class="flex items-center justify-between gap-x-2 py-6">
                    <div class="text-sm text-text/95 lg:text-base">
                        مبلغ قابل پرداخت
                    </div>
                    <div
                        class="flex items-center gap-1 text-sm text-primary lg:text-base"
                    >
                        <div class="font-bold">{{persianPrice(final)}}</div>
                        <div class="text-xs lg:text-sm">تومان</div>
                    </div>
                </div>
            </div>
            <div>
                <button
                    @click="$emit('checkout-summary')"
                    class="inline-flex h-11 w-full items-center justify-center gap-x-2 whitespace-nowrap rounded-md bg-primary-btn px-8 text-sm font-medium text-white ring-offset-background transition-colors hover:bg-primary/90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50"
                >
                    ادامه فرایند خرید
                </button>
            </div>
        </div>
        <div
            class="fixed inset-x-0 bottom-0 z-20 rounded-t-2xl bg-muted px-4 pb-20 pt-4 shadow-[0_-4px_20px_rgba(0,0,0,0.08)] transition-all duration-300 lg:hidden"
            data-onscrollclass="translate-y-1/2"
        >
            <div class="space-y-4">
                <div class="space-y-2 rounded-xl border border-border/50 bg-background/40 p-3">
                    <div class="flex items-center justify-between gap-x-2 text-sm">
                        <span class="text-text/80">
                            قیمت کالاها ({{ cart.count ?? 0 }})
                        </span>
                        <span class="font-bold">
                            {{ persianPrice(totalOriginalPrice) }}
                            <span class="mr-1 text-xs font-normal">تومان</span>
                        </span>
                    </div>
                    <div class="flex items-center justify-between gap-x-2 text-sm">
                        <span class="text-text/80">تخفیف کالاها</span>
                        <span class="font-bold text-warning">
                            {{ persianPrice(totalOriginalPrice - cart.totalPrice) }}
                            <span class="mr-1 text-xs font-normal">تومان</span>
                        </span>
                    </div>
                    <div class="flex items-center justify-between gap-x-2 border-t border-border/50 pt-3">
                        <span class="text-sm text-text/90">هزینه ارسال</span>
                        <span class="text-base font-extrabold text-primary">
                            {{cart.totalPrice >= 5000000 ? 'رایگان' : persianPrice(80000)}}
                            <span v-if="cart.totalPrice < 5000000" class="mr-1 text-xs font-medium">تومان</span>
                        </span>
                    </div>
                    <div class="flex items-center justify-between gap-x-2 border-t border-border/50 pt-3">
                        <span class="text-sm text-text/90">مبلغ قابل پرداخت</span>
                        <span class="text-base font-extrabold text-primary">
                            {{ persianPrice(cart.totalPrice) }}
                            <span class="mr-1 text-xs font-medium">تومان</span>
                        </span>
                    </div>
                </div>
                <button
                    type="button"
                    @click="$emit('checkout-summary')"
                    class="inline-flex h-11 w-full items-center justify-center rounded-md bg-primary-btn px-4 text-sm font-medium text-white transition-colors hover:bg-primary/90"
                >
                    ادامه فرایند خرید
                </button>
            </div>
        </div>
    </div>
</template>

<style scoped>

</style>
