<script setup>
    import Main from "@/Layouts/Main.vue";
    import {useCartStore} from "@/stores/cart.js";
    import {computed} from "vue";
    import {persianPrice} from "../Scripts/app.js";
    import {Head, useForm, usePage} from "@inertiajs/vue3";
    import {toast} from "vue-sonner";
    defineOptions({layout:Main});
    const cart = useCartStore();
    const page = usePage();
    const totalOriginalPrice = computed(() =>
        cart.items.reduce((sum, item) => {
            return sum + (item.price * item.quantity);
        }, 0)
    );
    const final = computed(() => {
        return cart.totalPrice >= 5000000 ? cart.totalPrice : cart.totalPrice + 80000;
    });
    const form = useForm({});
    const storeOrder = () => {

        form.post(route('store-order'),{
            onSuccess: () => {
                if (page.props.flash.error) {
                    toast.error(page.props.flash.error);
                }
            }
        });
    }
</script>

<template>
    <Head title="پرداخت سفارش"/>
    <main class="flex-grow bg-background pt-[106px]">
        <div class="container pb-28 pt-6 lg:pb-10">
            <!--  Breadcrumb -->
            <div class="mb-2 rounded-lg bg-muted shadow lg:mb-6">
                <ol class="relative grid grid-cols-3 overflow-hidden rounded-lg">
                    <li class="z-10 flex flex-col items-center justify-center gap-2 p-4 text-xs text-primary/50 sm:text-sm md:text-base">
                        <div class="i-lucide-shopping-cart h-6 w-6 md:h-8 md:w-8"></div>
                        <p class="leading-none">سبد خرید</p>
                    </li>
                    <li class="z-10 flex flex-col items-center justify-center gap-2 p-4 text-xs text-primary/50 sm:text-sm md:text-base">
                        <div class="i-lucide-clipboard-pen-line h-6 w-6 md:h-8 md:w-8"></div>
                        <p class="leading-none">شیوه ارسال</p>
                    </li>
                    <li class="z-10 flex flex-col items-center justify-center gap-2 p-4 text-xs text-primary sm:text-sm md:text-base">
                        <div class="i-lucide-credit-card h-6 w-6 md:h-8 md:w-8"></div>
                        <p class="leading-none">پرداخت</p>
                    </li>
                    <!--  for position set value 0 , 33.33% , 66.66%  -->
                    <div class="absolute bottom-0 z-0 h-full w-1/3 touch-none bg-primary/10 transition-all duration-300" style="inset-inline-start: 66.66%"></div>
                </ol>
            </div>
            <!-- Content -->
            <div class="relative mx-auto max-w-[450px] overflow-hidden rounded-lg bg-muted p-3 shadow md:p-6">
                <div class="relative h-10 w-full">
                    <div class="absolute -top-24 h-full w-full">
                        <div class="relative flex h-full w-full items-center justify-center [--baseOpacity:1] [--baseSize:80px] [--duration:1.5s] [--opacityStep:0.05] [--scale:1.2] [--sizeStep:64px]">
                            <div class="border- ripple absolute rounded-full bg-primary/30 [--i:0]"></div>
                            <div class="border- ripple absolute rounded-full bg-primary/30 [--i:1]"></div>
                            <div class="border- ripple absolute rounded-full bg-primary/30 [--i:2]"></div>
                            <div class="border- ripple absolute rounded-full bg-primary/30 [--i:3]"></div>
                        </div>
                    </div>
                </div>
                <div class="relative">
                    <h1 class="mb-8 text-center text-lg lg:text-xl">جزئیات سفارش</h1>
                    <div class="mb-6">
                        <div class="flex items-center justify-between gap-x-2 py-6">
                            <div class="text-sm text-text/95 lg:text-base">
                                قیمت کالا ها ({{cart.count ?? 0}})
                            </div>
                            <div class="flex items-center gap-1 text-sm text-primary lg:text-base">
                                <div class="font-bold">{{persianPrice(totalOriginalPrice)}}</div>
                                <div class="text-xs lg:text-sm">تومان</div>
                            </div>
                        </div>
                        <div class="flex items-center justify-between gap-x-2 py-6">
                            <div class="text-sm text-text/95 lg:text-base">
                                تخفیف کالا ها
                            </div>
                            <div
                                class="flex items-center gap-1 text-sm font-medium text-warning lg:text-base"
                            >
                                <div class="font-bold">{{persianPrice(totalOriginalPrice - cart.totalPrice)}}</div>
                                <div class="text-xs lg:text-sm">تومان</div>
                            </div>
                        </div>
                        <div class="flex items-center justify-between gap-x-2 py-6">
                            <div class="text-sm text-text/95 lg:text-base">
                                هزینه ارسال
                            </div>
                            <div class="text-sm text-primary lg:text-base">
                                <div class="flex items-center gap-1">
                                    <div class="font-bold">{{cart.totalPrice >= 5000000 ? 'رایگان' : persianPrice(80000)}}</div>
                                    <div v-if="cart.totalPrice < 5000000" class="text-xs lg:text-sm">تومان</div>
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center justify-between gap-x-2 py-6">
                            <div class="text-sm text-text/95 lg:text-base">
                                مبلغ قابل پرداخت
                            </div>
                            <div class="flex items-center gap-1 text-sm font-medium text-primary lg:text-base">
                                <div class="font-bold">{{persianPrice(final)}}</div>
                                <div class="text-xs lg:text-sm">تومان</div>
                            </div>
                        </div>
                    </div>
                    <div class="space-y-4">
                        <p class="text-center text-xs text-text/80 sm:text-sm">
                            پس از تایید امکان ویرایش سبد خرید وجود ندارد
                        </p>
                        <button
                            @click="storeOrder"
                            type="button"
                            class="btn-primary w-full py-2.5">
                            تایید و پرداخت
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </main>
</template>

<style scoped>

</style>
