<script setup>
    import moment from "moment-jalaali";
    const props = defineProps({
        comments: Object,
        pageNext: String,
        isLoading: Boolean,
        theBuyers: Array,
    });
    defineEmits(['load-more','reply-comment']);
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
    const isBuyers = (comment) => {
        return props.theBuyers.includes(comment.user.id);
    }
</script>
<template>
    <div class="hidden md:block">
        <ul class="mb-8 max-h-[500px] space-y-4 overflow-y-auto pl-4">
            <div v-if="!comments || comments.length === 0"
                 class="flex h-[300px] flex-col items-center justify-center text-text/60">

                <div class="mb-2 text-sm">
                    هنوز هیچ دیدگاهی ثبت نشده است
                </div>

                <div class="text-sm">
                    اولین نفر باشید که نظر می‌دهید
                </div>
            </div>
            <li v-else v-for="comment in comments" :key="comment.id">
                <div class="py-6">
                    <div class="mb-2 flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <div>{{authorName(comment)}}</div>
                            <div v-if="isBuyers(comment)" class="rounded-full bg-success/10 px-4 py-1 text-sm text-success">
                                خریدار
                            </div>
                            <div class="text-sm text-text/60">
                                {{toPersianDayMonth(comment.created_at)}}
                            </div>
                        </div>
                        <div class="flex items-center gap-1 text-sm text-primary duration-300 hover:text-primary/80">
                            پاسخ ({{comment.children.length}})
                        </div>
                    </div>
                    <div class="mb-6 flex items-center gap-x-4 pb-6">
                        <div class="flex items-center gap-x-2"
                             :class="comment.is_recommended === 1 ? 'text-success' : 'text-warning'">
                            <div
                                 :class="comment.is_recommended === 1 ?
                                  'i-lucide-thumbs-up size-6' :
                                  'i-lucide-thumbs-down size-6'
                            ">
                            </div>
                            {{comment.is_recommended === 1 ? 'پیشنهاد می‌کنم' : 'پیشنهاد نمی‌کنم'}}
                        </div>
                    </div>
                    <div class="mb-6 border-b pb-6">
                        <p class="line-clamp-4 text-sm text-text/80">
                            {{comment.content}}
                        </p>
                    </div>
                    <div class="flex items-center justify-end gap-8">
                        <button @click="$emit('reply-comment',{id: comment.id,content: comment.content})" class="text-sm text-primary duration-300 hover:text-primary/80">
                            پاسخ دادن
                        </button>
                        <div class="text-sm text-text/60">
                            آیا این دیدگاه برایتان مفید بود؟
                        </div>
                        <button class="flex items-center gap-2 text-success duration-300 hover:text-success/80 disabled:text-success/50 disabled:hover:text-success/40">
                            <span class="text-sm"> 32 </span>
                            <span class="i-lucide-thumbs-up size-6"></span>
                        </button>
                        <button class="flex items-center gap-2 text-warning duration-300 hover:text-warning/80 disabled:text-warning/50 disabled:hover:text-warning/40">
                            <span class="text-sm"> 76 </span>
                            <span class="i-lucide-thumbs-down size-6"></span>
                        </button>
                    </div>
                </div>
                <!-- Replies -->
                <ul class="mr-4 space-y-4 border-r border-primary pr-4">
                    <li v-for="child in comment.children">
                        <div>
                            <div class="mb-8 flex items-center gap-2">
                                <div>{{authorName(child)}}</div>
                                <div v-if="isBuyers(child)" class="rounded-full bg-primary/10 px-4 py-1 text-sm text-primary">
                                    خریدار
                                </div>
                                <div class="text-sm text-text/60">
                                    {{toPersianDayMonth(child.created_at)}}
                                </div>
                            </div>
                            <div class="border-b pb-6">
                                <p class="line-clamp-4 text-sm text-text/80">
                                    {{child.content}}
                                </p>
                            </div>
                        </div>
                    </li>
                </ul>
            </li>
            <button
                v-if="pageNext"
                @click="$emit('load-more')"
                :disabled="isLoading"
                class="flex h-10 items-center gap-2 rounded-lg border px-6 text-text/80 transition-all duration-200 hover:bg-background hover:text-primary disabled:opacity-50 m-auto">
                {{isLoading ? 'درحال بارگذاری...' : 'نمایش بیشتر'}}
            </button>
        </ul>
    </div>
</template>

<style scoped>

</style>
