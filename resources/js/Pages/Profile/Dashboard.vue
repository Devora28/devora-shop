<script setup>
    import Main from "@/Layouts/Main.vue";
    import ProfileSidebar from "@/Components/ProfileSidebar.vue";
    import {Head, Link} from "@inertiajs/vue3";
    import OrderSummaryCard from "@/Components/OrderSummaryCard.vue";
    defineOptions({layout:Main});
    const props = defineProps({
        sidebarData: Object,
        stats: Object,
        latestOrders: Object
    });
</script>

<template>
    <Head title="پنل کاربری"/>
    <main class="flex-grow bg-background pt-[106px]">
        <div class="container grid grid-cols-12 gap-4 pb-28 pt-10 lg:pb-10">
            <ProfileSidebar
                :sidebar-data="sidebarData"
            />
            <!-- Content -->
            <div class="col-span-12 lg:col-span-9">
                <div class="rounded-lg bg-muted shadow">
                    <div class="p-5">
                        <h1 class="relative mb-16 w-fit font-medium lg:text-lg">
                            پیشخوان
                            <span class="absolute right-0 top-10 h-[3px] w-full animate-fill-border rounded-full bg-primary"></span>
                        </h1>
                        <div class="mb-8">
                            <div class="mb-8 flex flex-wrap items-center justify-between gap-4">
                                <h3 class="flex items-center gap-x-4 text-lg text-text/80">
                                    <span class="h-2 w-2 rounded-full bg-primary"></span>
                                    وضعیت سفارش های شما
                                </h3>
                                <a
                                    href="./profile-order.html"
                                    class="flex items-center gap-1 text-sm text-primary duration-300 hover:text-primary/80 xl:text-base"
                                >
                                    <div>مشاهده همه</div>
                                    <div class="i-lucide-chevron-left size-5"></div>
                                </a>
                            </div>
                            <div class="grid grid-cols-2 gap-4 md:gap-6 xl:grid-cols-3">
                                <Link
                                    href=""
                                    class="col-span-2 flex flex-col items-center justify-center gap-4 rounded-lg border px-4 py-3 hover:border-border/50 md:flex-row md:justify-start xl:col-span-1"
                                >
                                    <div
                                        class="relative flex size-12 items-center justify-center rounded-full bg-primary-btn text-white"
                                    >
                                        <div class="i-carbon-process-automate size-8"></div>
                                        <div
                                            class="absolute -right-4 -top-2 flex size-8 items-center justify-center rounded-full border bg-muted text-text md:hidden"
                                        >
                                            {{stats.current}}
                                        </div>
                                    </div>
                                    <div class="flex flex-col items-center md:items-start">
                                        <p class="hidden font-medium md:block">{{stats.current}} سفارش</p>
                                        <p>جاری</p>
                                    </div>
                                </Link>
                                <Link
                                    href=""
                                    class="flex flex-col items-center justify-center gap-4 rounded-lg border px-4 py-3 hover:border-border/50 md:flex-row md:justify-start"
                                >
                                    <div
                                        class="relative flex size-12 items-center justify-center rounded-full bg-emerald-500 text-white dark:bg-emerald-600"
                                    >
                                        <div class="i-icon-park-outline-delivery size-8"></div>
                                        <div
                                            class="absolute -right-4 -top-2 flex size-8 items-center justify-center rounded-full border bg-muted text-text text-white md:hidden"
                                        >
                                            {{stats.completed}}
                                        </div>
                                    </div>
                                    <div class="flex flex-col items-center md:items-start">
                                        <p class="hidden font-medium md:block">{{stats.completed}} سفارش</p>
                                        <p>تحویل شده</p>
                                    </div>
                                </Link>
                                <a
                                    href="./profile-order.html"
                                    class="flex flex-col items-center justify-center gap-4 rounded-lg border px-4 py-3 hover:border-border/50 md:flex-row md:justify-start"
                                >
                                    <div class="relative flex size-12 items-center justify-center rounded-full bg-red-500 text-white dark:bg-red-600">
                                        <div class="i-mdi-close-circle-multiple-outline size-8"></div>
                                        <div class="absolute -right-4 -top-2 flex size-8 items-center justify-center rounded-full border bg-muted text-text text-white md:hidden">
                                            {{stats.cancelled}}
                                        </div>
                                    </div>
                                    <div class="flex flex-col items-center md:items-start">
                                        <p class="hidden font-medium md:block">{{stats.cancelled}} سفارش</p>
                                        <p>لغو شده</p>
                                    </div>
                                </a>
                            </div>
                        </div>
                        <div class="mb-8">
                            <div class="mb-8 flex flex-wrap items-center justify-between gap-4">
                                <h3 class="flex items-center gap-x-4 text-lg text-text/80">
                                    <span class="h-2 w-2 rounded-full bg-primary"></span>
                                    آخرین سفارشات فعال
                                </h3>
                            </div>
                            <div v-if="latestOrders.length" class="space-y-4">
                                <OrderSummaryCard
                                    :orders="latestOrders"
                                />
                            </div>
                            <div v-else class="flex justify-center">
                                <div class="flex flex-col items-center justify-center gap-y-4 text-text/60">
                                    <div class="i-material-symbols-light-content-paste-off-rounded size-20"></div>
                                    <p class="md:text-lg">
                                        لیست سفارش های شما خالی میباشد
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</template>

<style scoped>

</style>
