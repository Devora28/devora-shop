<script setup>
    import {computed, reactive, ref} from "vue";
    import {Link, useForm} from "@inertiajs/vue3";
    import {toast} from "vue-sonner";
    const props = defineProps({
        theProduct: Object,
        replyComment: Object,
    });
    const sliceContent = computed(() => {
        const content = props.replyComment?.content || '';
        return content.length > 15 ? `${content.slice(0,20)}...` : content;
    });
    const form = useForm({
        is_recommended: null,
        comment_body: '',
        product_id: props.theProduct.id,
    });
    const clientErrors = reactive({
        comment_body: null
    });
    const validateBody = () => {
        const value = form.comment_body?.trim()

        if (!value) {
            clientErrors.comment_body = 'محتوای دیدگاه الزامی است'
        } else if (value.length < 5) {
            clientErrors.comment_body = 'حداقل ۵ کاراکتر الزامی است'
        } else if (value.length > 1500) {
            clientErrors.comment_body = 'حداکثر کاراکتر 1500'
        }
        else {
            clientErrors.comment_body = null
        }
    }
    const submit = () => {
        form.transform(data => ({
            ...data,
            parent_id: props.replyComment?.id || null
        })).post(route('submit-comment'),{
            preserveScroll: true,
            onSuccess: () => {
                toast.success('دیدگاه شما ثبت شد');
                form.reset();
            },
        });
    }
</script>

<template>
    <div v-if="$page.props.auth.user" class="col-span-12 md:col-span-4 lg:col-span-3">
        <div class="relative p-2">
            <div v-if="replyComment?.content" class="mb-2 text-sm text-text/80">
                در حال پاسخ به
                <span class="font-semibold text-primary">{{sliceContent}}</span>
                <button @click="$emit('cancel-reply')" type="button" id="cancel-reply" class="text-warning ml-2 underline hover:text-warning/80 cursor-pointer mr-2">لغو</button>
            </div>
            <form @submit.prevent="submit" class="grid grid-cols-2 gap-4 md:sticky md:top-32">
                <div class="lg:text-lg">ثبت دیدگاه</div>
                <div class="col-span-2 mb-2">
                    <div class="mb-4 text-sm text-text/80">
                        این محصول را به دیگران پیشنهاد :
                    </div>
                    <fieldset class="flex items-center gap-4">
                        <legend class="sr-only">پیشنهاد</legend>
                        <div class="w-full">
                            <input
                                v-model="form.is_recommended"
                                id="suggest-like"
                                type="radio"
                                :value="1"
                                class="peer hidden"
                            /><label
                            for="suggest-like"
                            class="relative block cursor-pointer rounded-lg border p-2 shadow duration-200 hover:border-border/50 peer-checked:border-success"
                        >
                            <div class="flex items-center justify-center gap-x-2 text-success">
                                <div class="i-lucide-thumbs-up size-5"></div>
                                <p class="text-sm xs:text-base">میکنم</p>
                            </div>
                        </label>
                        </div>
                        <div class="w-full">
                            <input
                                v-model="form.is_recommended"
                                id="suggest-dislike"
                                type="radio"
                                :value="0"
                                class="peer hidden"
                            /><label
                            for="suggest-dislike"
                            class="relative block cursor-pointer rounded-lg border p-2 shadow duration-200 hover:border-border/50 peer-checked:border-warning"
                        >
                            <div class="flex items-center justify-center gap-x-2 text-warning">
                                <div class="i-lucide-thumbs-down size-5"></div>
                                <p class="text-sm xs:text-base">نمیکنم</p>
                            </div>
                        </label>
                        </div>
                    </fieldset>
                </div>
                <div class="col-span-2">
                    <label for="message" class="sr-only">
                        متن دیدگاه
                    </label>
                    <textarea
                        @input="validateBody"
                        v-model="form.comment_body"
                        rows="3"
                        placeholder="متن دیدگاه"
                        type="text"
                        id="message"
                        class="mb-2 w-full rounded-lg border bg-transparent px-4 py-2.5 outline-none duration-300 placeholder:duration-300 focus:border-primary focus:placeholder:-translate-x-2">
                    </textarea>
                    <div v-if="clientErrors.comment_body || form.errors.comment_body" class="text-warning h-5 text-sm">
                        {{ clientErrors.comment_body || form.errors.comment_body }}
                    </div>
                </div>
                <div class="col-span-2 flex justify-end">
                    <button :disabled="clientErrors.comment_body || form.errors.comment_body || !form.comment_body?.trim() || form.processing" type="submit" class="btn-primary px-4 py-2">
                        {{form.processing ? 'درحال ارسال...' : 'ثبت دیدگاه'}}
                    </button>
                </div>
            </form>
        </div>
    </div>
    <div v-else class="col-span-12 md:col-span-4 lg:col-span-3">
        <div class="relative p-2">
            <form class="grid grid-cols-2 gap-4 md:sticky md:top-32">
                <div class="lg:text-lg">ثبت دیدگاه</div>
                <div class="col-span-2 mb-2">
                    <div class="mb-4 text-sm text-text/80">
                        این محصول را به دیگران پیشنهاد
                    </div>
                    <fieldset class="flex items-center gap-4">
                        <legend class="sr-only">پیشنهاد</legend>
                        <div class="w-full">
                            <input
                                id="suggest-like"
                                type="radio"
                                name="suggest"
                                value="پیشنهاد میکنم"
                                class="peer hidden"
                            /><label
                            for="suggest-like"
                            class="relative block cursor-pointer rounded-lg border p-2 shadow duration-200 hover:border-border/50 peer-checked:border-success"
                        >
                            <div
                                class="flex items-center justify-center gap-x-2 text-success"
                            >
                                <div class="i-lucide-thumbs-up size-5"></div>
                                <p class="text-sm xs:text-base">میکنم</p>
                            </div>
                        </label>
                        </div>
                        <div class="w-full">
                            <input
                                id="suggest-dislike"
                                type="radio"
                                name="suggest"
                                value="پیشنهاد نمی کنم"
                                class="peer hidden"
                            /><label
                            for="suggest-dislike"
                            class="relative block cursor-pointer rounded-lg border p-2 shadow duration-200 hover:border-border/50 peer-checked:border-warning"
                        >
                            <div
                                class="flex items-center justify-center gap-x-2 text-warning"
                            >
                                <div
                                    class="i-lucide-thumbs-down size-5"
                                ></div>
                                <p class="text-sm xs:text-base">نمیکنم</p>
                            </div>
                        </label>
                        </div>
                    </fieldset>
                </div>
                <div class="col-span-2">
                    <label for="message" class="sr-only">
                        متن دیدگاه
                    </label>
                    <textarea
                        rows="3"
                        placeholder="متن دیدگاه"
                        type="text"
                        id="message"
                        class="mb-2 w-full rounded-lg border bg-transparent px-4 py-2.5 outline-none duration-300 placeholder:duration-300 focus:border-primary focus:placeholder:-translate-x-2"
                    ></textarea>
                </div>

                <div class="col-span-2 flex justify-end">
                    <button disabled type="button" class="btn-primary px-4 py-2">
                        ثبت دیدگاه
                    </button>
                </div>
            </form>
            <div class="absolute inset-0 flex items-center justify-center rounded-lg backdrop-blur-sm">
                <Link as="button" method="post" :href="route('submit-comment')" class="btn-primary px-4 py-2">
                    ورود / ثبت نام
                </Link>
            </div>
        </div>
    </div>
</template>

<style scoped>

</style>
