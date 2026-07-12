<script setup>
    import Main from "@/Layouts/Main.vue";
    import ProfileSidebar from "@/Components/ProfileSidebar.vue";
    import OrderSummaryCard from "@/Components/OrderSummaryCard.vue";
    import axios from "axios";
    import {nextTick, ref} from "vue";
    import ShopPagination from "@/Components/Paginations/ShopPagination.vue";
    import {Head} from "@inertiajs/vue3";
    defineOptions({layout:Main});
    const props = defineProps({
        sidebarData: Object,
        orders: Object
    });
    const theOrders = ref(props.orders);
    const loading = ref(false);
    const orderSection = ref(null);
    const sort = async (status = null,page = 1) => {
        currentState.value = status;
        const url = new URL(window.location.href);
        try {
            loading.value = true;
            const params = {};
            if (status) {
                params.status = status;
                url.searchParams.set('status',status);
            }
            else {
                url.searchParams.delete('status');
            }
            if (page > 1) {
                url.searchParams.set('page',page);
                params.page = page;
            }
            else url.searchParams.delete('page');
            const response = await axios.get(route('profile-orders'),{
                params,
            });
            if (response.data){
                theOrders.value = response.data;
            }
            window.history.replaceState({}, '', url);
        }
        catch(e) {
            console.error(e)
        }
        finally {
            loading.value = false;
        }
    }
    const currentState = ref(
        new URLSearchParams(window.location.search).get('status')
    );
    const changePage = async (page) => {
        await sort(currentState.value,page);
        await nextTick();
        orderSection.value?.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
        });
    }
</script>

<template>
    <Head title="سفارشات"/>
    <main class="flex-grow bg-background pt-[106px]">
        <div class="container grid grid-cols-12 gap-4 pb-28 pt-10 lg:pb-10">
            <!-- Sidebar -->
            <ProfileSidebar
                :sidebar-data="sidebarData"
            />
            <!-- Content -->
            <div class="col-span-12 lg:col-span-9">
                <div class="rounded-lg bg-muted shadow">
                    <div ref="orderSection" class="p-5">
                        <h1 class="relative mb-16 w-fit font-medium lg:text-lg">
                            سفارشات شما
                            <span
                                class="absolute right-0 top-10 h-[3px] w-full animate-fill-border rounded-full bg-primary"
                            ></span>
                        </h1>
                        <div class="mb-8">
                            <div class="mb-8 flex flex-wrap items-center justify-between gap-4">
                                <h3 class="flex items-center gap-x-4 text-lg text-text/80">
                                    <span class="h-2 w-2 rounded-full bg-primary"></span>
                                    سفارشات
                                </h3>
                            </div>
                            <!-- Filter Tabs -->
                            <ul class="mb-8 flex flex-wrap items-center justify-center gap-2 md:justify-start">
                                <li>
                                    <button
                                        @click="sort()"
                                        type="button"
                                        class="flex items-center gap-2 rounded-lg px-6 py-2 text-sm"
                                        :class="!currentState ? 'btn-primary' : 'bg-background'"
                                    >
                                        همه
                                        <span>1</span>
                                    </button>
                                </li>
                                <li>
                                    <button
                                        @click="sort('pending')"
                                        type="button"
                                        class="flex items-center gap-2 rounded-lg px-6 py-2 text-sm"
                                        :class="currentState === 'pending' ? 'btn-primary' : 'bg-background' "
                                    >
                                        فعلی
                                        <span>1</span>
                                    </button>
                                </li>
                                <li>
                                    <button
                                        @click="sort('completed')"
                                        type="button"
                                        class="flex items-center gap-2 rounded-lg px-6 py-2 text-sm"
                                        :class="currentState === 'completed' ? 'btn-primary' : 'bg-background' "
                                    >
                                        تحویل شده
                                        <span>1</span>
                                    </button>
                                </li>
                                <li>
                                    <button
                                        @click="sort('cancelled')"
                                        type="button"
                                        class="flex items-center gap-2 rounded-lg px-6 py-2 text-sm"
                                        :class="currentState === 'cancelled' ? 'btn-primary' : 'bg-background' "
                                    >
                                        لغو شده
                                        <span>1</span>
                                    </button>
                                </li>
                            </ul>
                            <div v-if="loading" class="loading">
                                <span></span>
                                <span></span>
                                <span></span>
                            </div>
                            <div v-else-if="theOrders.data.length">
                                <OrderSummaryCard
                                    :orders="theOrders.data"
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
                            <ShopPagination
                                :links="theOrders.links"
                                @change="changePage"
                            />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</template>

<style scoped>
.loading {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 8px;
    padding: 24px 0;
}

.loading span {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background: var(--color-primary, #3b82f6);
    animation: loadingDots .8s infinite ease-in-out;
}

.loading span:nth-child(2) {
    animation-delay: .15s;
}

.loading span:nth-child(3) {
    animation-delay: .3s;
}

@keyframes loadingDots {
    0%, 80%, 100% {
        transform: scale(.6);
        opacity: .35;
    }

    40% {
        transform: scale(1);
        opacity: 1;
    }
}
</style>
