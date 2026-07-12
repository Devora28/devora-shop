<script setup>
    import moment from "moment-jalaali";
    import {nextTick, onMounted, ref, watch} from "vue";
    import {initFlowbite} from "flowbite";
    import {initAllSwipers} from "@/Scripts/swiper.js";
    const props = defineProps({
        comments: Object,
        pageNext: String,
        isLoading: Boolean,
        theBuyers: Array
    });
    defineEmits(['load-more']);
    const selectedComment = ref(null);
    function openCommentDrawer(comment) {
        selectedComment.value = comment;
    }
    const toPersianDayMonth = (date) => {
        if (!date) return '';
        return moment(date).format('dddd jDD jMMMM jYYYY');
    };
    const authorName = (comment) => {
        const firstName = comment.user?.first_name;
        const lastName = comment.user?.last_name;
        if (!firstName && !lastName) return 'کاربر اهرون‌شاپ';
        const fullName = `${firstName} ${lastName}`;
        return fullName.length > 20 ? `${fullName.slice(0,20)}...` : fullName ;
    }
    watch(
        () => props.comments.length,
        async () => {
            await nextTick()
            const swiper = document.querySelector('.product-comment-swiper')?.swiper
            swiper?.update()
        }
    )
    const isBuyers = (comment) => {
        return props.theBuyers.includes(comment.user.id);
    }
</script>

<template>
    <div class="space-y-4 md:hidden">
        <div class="swiper product-comment-swiper">
            <div class="swiper-wrapper">
                <div v-for="comment in comments" :key="comment.id" class="swiper-slide">
                    <div class="flex h-64 flex-col rounded-lg border" @click="openCommentDrawer(comment)">
                        <div
                            type="button"
                            class="flex-grow cursor-pointer px-4 pt-6"
                        >
                            <div class="mb-4 flex items-center gap-2">
                                <div class="truncate">{{authorName(comment)}}</div>
                                <div v-if="isBuyers(comment)" class="rounded-full bg-success/10 px-4 py-1 text-sm text-success">
                                    خریدار
                                </div>
                            </div>
                            <div class="mb-4 flex items-center justify-between">
                                <div class="flex items-center gap-2 text-warning">
                                    <div class="i-lucide-thumbs-down size-5"></div>
                                    پیشنهاد نمیکنم
                                </div>
                                <div class="text-sm text-primary">
                                    پاسخ ({{comment.children.length}})
                                </div>
                            </div>
                            <div class="space-y-2">
                                <p class="line-clamp-2 text-sm leading-relaxed text-text/80">
                                    {{comment.content}}
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center justify-between px-4 pb-6">
                            <div class="flex items-center gap-6">
                                <button class="relative flex items-center gap-2 text-success duration-300 hover:text-success/80 disabled:text-success/50 disabled:hover:text-success/40">
                                    <span class="i-lucide-thumbs-up size-6"></span>
                                    <span class="absolute -right-2 top-6 text-sm">
                                      32
                                    </span>
                                </button>
                                <button class="relative flex items-center gap-2 text-warning duration-300 hover:text-warning/80 disabled:text-warning/50 disabled:hover:text-warning/40">
                                    <span class="i-lucide-thumbs-down size-6"></span>
                                    <span class="absolute -right-2 top-6 text-sm">
                                      76
                                    </span>
                                </button>
                            </div>
                            <div class="text-sm text-text/60">
                                {{toPersianDayMonth(comment.created_at)}}
                            </div>
                        </div>
                    </div>
                </div>
                <div v-if="pageNext" class="swiper-slide">
                    <button
                        @click="$emit('load-more')"
                        type="button"
                        class="flex h-64 w-full items-center justify-center"
                    >
                        <div class="flex flex-col items-center justify-center gap-y-4 text-primary">
                            <div class="rounded-full border border-primary p-2">
                                <div class="i-lucide-chevron-left size-6"></div>
                            </div>
                            <div>{{isLoading ? 'درحال بارگذاری...' : 'نمایش بیشتر'}}</div>
                        </div>
                    </button>
                </div>
            </div>
        </div>
    </div>
    <!-- Comment Detail Drawer -->
    <div
        id="comment-detail-drawer"
        class="fixed inset-x-0 bottom-0 z-40 mx-auto h-full max-h-[90dvh] w-full overflow-y-auto rounded-t-xl border-t bg-muted transition-transform duration-500 lg:max-w-3xl"
        :class="selectedComment ? 'translate-y-0' : 'translate-y-full'"
    >
        <div class="flex h-full flex-col gap-4">
            <div class="flex items-center justify-between p-4">
                <div class="text-lg font-medium">جزئیات دیدگاه</div>
                <button
                    @click="selectedComment = null"
                    class="text-text/60 duration-300 hover:text-text/95"
                    type="button"
                >
                    <div class="i-lucide-x size-6"></div>
                    <span class="sr-only">Close menu</span>
                </button>
            </div>

            <div class="grow overflow-y-auto pb-10">
                <!-- Detail -->
                <div class="mb-6 px-4 py-2">
                    <div class="mb-2 flex items-center gap-2">
                        <div>{{selectedComment?authorName(selectedComment):''}}</div>
                        <div v-if="selectedComment?isBuyers(selectedComment):''" class="rounded-full bg-success/10 px-4 py-1 text-sm text-success">
                            خریدار
                        </div>
                        <div class="text-sm text-text/60">{{toPersianDayMonth(selectedComment?.created_at)}}</div>
                    </div>
                    <div class="mb-6 flex items-center gap-x-4 pb-6">
                        <div class="flex items-center gap-x-2"
                             :class="selectedComment?.is_recommended === 1 ? 'text-success' : 'text-warning'"
                        >
                            <div
                                :class="selectedComment?.is_recommended === 1 ?
                                  'i-lucide-thumbs-up size-6' :
                                  'i-lucide-thumbs-down size-6'
                            ">
                            </div>
                            {{selectedComment?.is_recommended === 1 ? 'پیشنهاد می‌کنم' : 'پیشنهاد نمی‌کنم'}}
                        </div>
                    </div>
                    <div class="mb-6 border-b pb-6">
                        <p class="text-sm text-text/80">{{selectedComment?.content}}</p>
                    </div>
                    <div class="flex items-center justify-end gap-4">
                        <button
                            class="flex items-center gap-2 text-success duration-300 hover:text-success/80 disabled:text-success/50 disabled:hover:text-success/40"
                        >
                            <span class="text-sm"> 32 </span>
                            <span class="i-lucide-thumbs-up size-6"></span>
                        </button>
                        <button
                            class="flex items-center gap-2 text-warning duration-300 hover:text-warning/80 disabled:text-warning/50 disabled:hover:text-warning/40"
                        >
                            <span class="text-sm"> 76 </span>
                            <span class="i-lucide-thumbs-down size-6"></span>
                        </button>
                    </div>
                </div>
                <!-- Submit Reply-->
                <form class="mb-6 grid grid-cols-2 gap-4 px-4">
                    <div class="lg:text-lg">ثبت پاسخ</div>
                    <div class="col-span-2">
                        <label for="reply" class="sr-only"> متن پاسخ </label>
                        <textarea
                            rows="3"
                            placeholder="متن پاسخ"
                            type="text"
                            id="reply"
                            class="mb-2 w-full rounded-lg border bg-transparent px-4 py-2.5 outline-none duration-300 placeholder:duration-300 focus:border-primary focus:placeholder:-translate-x-2"
                        ></textarea>
                        <!--                                            <div class="text-warning h-5 text-sm">-->
                        <!--                                                                                    این فیلد الزامی می باشد-->
                        <!--                                            </div>-->
                    </div>
                    <div class="col-span-2 flex justify-end">
                        <button class="btn-primary px-4 py-2">ثبت پاسخ</button>
                    </div>
                </form>
                <!-- Replies -->
                <div class="px-4">
                    <p class="mb-8 text-lg font-medium">پاسخ ها ( {{selectedComment?.children.length}} )</p>
                    <ul class="space-y-4">
                        <li v-for="child in selectedComment?.children">
                            <div>
                                <div class="mb-8 flex items-center gap-2">
                                    <div>{{authorName(child)}}</div>
                                    <div v-if="isBuyers(selectedComment)" class="rounded-full bg-primary/10 px-4 py-1 text-sm text-primary">
                                        خریدار
                                    </div>
                                    <div class="text-sm text-text/60">{{toPersianDayMonth(child.created_at)}}</div>
                                </div>
                                <div class="border-b pb-6">
                                    <p class="text-sm text-text/80">{{child.content}}</p>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>

</style>
