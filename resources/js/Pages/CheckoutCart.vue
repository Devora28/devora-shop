<script setup>
    import Main from "@/Layouts/Main.vue";
    import {Head, Link, router, usePage} from "@inertiajs/vue3";
    import {useCartStore} from "@/stores/cart.js";
    import {persianPrice} from "../Scripts/app.js";
    import {toast} from "vue-sonner";
    import CartSummary from "@/Components/CartSummary.vue";
    defineOptions({layout: Main});
    const page = usePage();
    const cart = useCartStore();
    const clearCart = () => {
        const user = page.props.auth.user;
        if (user){
            router.post(route('clear-cart'),{},{
                onSuccess: () => {
                    toast.success('سبد خرید خالی شد');
                    cart.load();
                }
            });
        }
        else {
            cart.clear();
        }
    }
</script>

<template>
    <Head title="سبد خرید"/>
    <main class="flex-grow bg-background pt-[106px]">
        <div class="container pb-28 pt-6 lg:pb-10">
            <!--  Breadcrumb -->
            <div class="mb-2 rounded-lg bg-muted shadow lg:mb-6">
                <ol class="relative grid grid-cols-3 overflow-hidden rounded-lg">
                    <li class="z-10 flex flex-col items-center justify-center gap-2 p-4 text-xs text-primary sm:text-sm md:text-base">
                        <div class="i-lucide-shopping-cart h-6 w-6 md:h-8 md:w-8"></div>
                        <p class="leading-none">سبد خرید</p>
                    </li>
                    <li class="z-10 flex flex-col items-center justify-center gap-2 p-4 text-xs text-primary/50 sm:text-sm md:text-base">
                        <div class="i-lucide-clipboard-pen-line h-6 w-6 md:h-8 md:w-8"></div>
                        <p class="leading-none">شیوه ارسال</p>
                    </li>
                    <li class="z-10 flex flex-col items-center justify-center gap-2 p-4 text-xs text-primary/50 sm:text-sm md:text-base">
                        <div class="i-lucide-credit-card h-6 w-6 md:h-8 md:w-8"></div>
                        <p class="leading-none">پرداخت</p>
                    </li>
                    <!--  for position set value 0 , 33.33% , 66.66%  -->
                    <div class="absolute bottom-0 z-0 h-full w-1/3 touch-none bg-primary/10 transition-all duration-300" style="inset-inline-start: 0">
                    </div>
                </ol>
            </div>
            <!-- Content -->
            <div class="grid grid-cols-12 gap-2 lg:gap-6">
                <div
                    class="col-span-12"
                    :class="cart.count <= 0 ? 'lg:col-span-10' : 'lg:col-span-8'"
                >
                    <div v-if="cart.count > 0" class="rounded-lg bg-muted shadow">
                        <div class="flex items-center justify-between gap-2 p-4">
                            <h1 class="flex items-center gap-x-4 text-sm xs:text-base md:text-lg">
                                سبد خرید
                                <span class="text-sm text-text/60"> ( {{cart.count ?? 0}} کالا ) </span>
                            </h1>
                            <button
                                @click="clearCart"
                                class="inline-flex h-9 items-center justify-center gap-x-2 whitespace-nowrap rounded-md px-3 text-sm font-medium text-warning ring-offset-background transition-colors hover:text-warning/70 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50"
                                type="button"
                            >
                                <div class="i-lucide-trash-2 h-5 w-5"></div>
                                <span>حذف همه</span>
                            </button>
                        </div>
                        <ul class="divide-y">
                            <li v-for="item in cart.items" :key="`${item.product_id}-${item.variant_id ?? 'no-variant'}`">
                                <div class="px-4 py-4 sm:py-6">
                                    <div
                                        class="grid grid-cols-2 items-center justify-start gap-2 xs:grid-cols-3 xs:gap-6 sm:grid-cols-4 xl:grid-cols-6"
                                    >
                                        <div class="relative row-span-2 min-w-fit xs:mx-auto">
                                            <Link :href="route('product-details',{id:item.product_id,slug:item.slug})">
                                                <img
                                                    src="/images/p1.png"
                                                    alt="نایک زوم پگاسوس توربو مشکی"
                                                    class="h-25 w-25 rounded-lg object-cover sm:h-28 sm:w-28"
                                                />
                                            </Link>
                                            <button
                                                @click="cart.remove(item.product_id,item.variant_id)"
                                                class="absolute -top-2 right-0 rounded-lg border bg-muted duration-200 hover:bg-background">
                                                <div class="i-lucide-trash m-2 h-5 w-5 text-warning"></div>
                                            </button>
                                        </div>
                                        <div class="row-span-2 space-y-4 xs:col-span-2 sm:col-span-3 xl:col-span-5">
                                            <Link
                                                :href="route('product-details',{id:item.product_id,slug:item.slug})"
                                                class="line-clamp-2 text-sm xs:text-base"
                                            >
                                                {{item.title}}
                                            </Link>
                                            <div v-show="item.size && item.color" class="space-y-2 text-text/95">
                                                <div class="flex flex-col gap-2">
                                                    <div class="flex items-center gap-2">
                                                        <div>سایز</div>
                                                        <div>
                                                            <div>{{item.size}}</div>
                                                        </div>
                                                    </div>
                                                    <div class="flex items-center gap-2">
                                                        <div>رنگ</div>
                                                        <div>
                                                            <div>{{item.color}}</div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-x-2 xs:justify-center">
                                            <div class="flex h-10 w-24 items-center justify-between rounded-lg border px-2 py-1">
                                                <button
                                                    @click="cart.updateQty(item.product_id,item.variant_id,item.quantity + 1)"
                                                    type="button"
                                                    class="text-success disabled:text-text/60"
                                                >
                                                    <div class="i-lucide-plus size-6"></div>
                                                </button>
                                                <div
                                                    class="flex h-5 w-full grow select-none items-center justify-center bg-transparent text-center text-sm text-text outline-none"
                                                >
                                                    {{item.quantity}}
                                                </div>
                                                <button
                                                    @click="cart.updateQty(item.product_id,item.variant_id,item.quantity - 1)"
                                                    type="button"
                                                    class="text-warning disabled:text-text/60"
                                                >
                                                    <div class="i-lucide-minus size-6"></div>
                                                </button>
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-2 text-primary xs:col-span-2 sm:col-span-3 lg:text-lg xl:col-span-5">
                                            <span class="font-bold">{{persianPrice(item.finalPrice)}}</span>
                                            <span class="text-sm lg:text-base">تومان</span>
                                        </div>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                    <!-- Empty Cart -->
                    <div v-else class="flex items-center justify-center ">
                        <div class="flex flex-col items-center justify-center gap-4">

                            <div class="i-lucide-package-x w-50 h-50"></div>
                            <div>سبد خرید شما خالی می‌باشد</div>
                        </div>
                    </div>
                </div>
                <CartSummary
                    @checkout-summary="router.get(route('checkout-shipping'))"
                />
            </div>
        </div>
    </main>
</template>

<style scoped>

</style>
