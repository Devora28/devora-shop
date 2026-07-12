<script setup>
    import {Head, Link} from "@inertiajs/vue3";
    import moment from "moment-jalaali";
    import Main from "@/Layouts/Main.vue";
    import { Swiper, SwiperSlide } from 'swiper/vue';
    import 'swiper/css';
    moment.loadPersian({ usePersianDigits: true, dialect: 'persian-modern' });
    defineOptions({layout:Main});
    const props = defineProps({
        post: Object,
        hotPosts: Object,
        relatedPosts: Object
    });
    const author = (user) => {
        const name = `${user.first_name ?? ''} ${user.last_name ?? ''}`.trim();
        return name || 'فروشگاه';
    };
    const toPersianDayMonth = (date) => {
        if (!date) return '';
        return moment(date).format('jDD jMMMM jYYYY');
    };
</script>

<template>
    <Head :title="post?.title ?? 'جزئیات پست' "/>
    <main class="flex-grow bg-background pt-[106px]">
        <div class="container pt-10">
            <!-- Breadcrumb -->
            <div
                class="mb-8 flex flex-wrap items-center gap-2 text-sm text-text/60"
            >
                <Link :href="route('home')" class="flex items-center gap-x-1">
                    Devora
                    <div class="i-lucide-chevron-left size-4"></div>
                </Link>
                <div>
                    <Link href="" class="flex items-center gap-x-1">
                        خواندنی
                        <div class="i-lucide-chevron-left size-4"></div>
                    </Link>
                </div>
            </div>
            <!-- Detail -->
            <div class="mb-16 grid grid-cols-12 grid-rows-[60px_min(500px,_1fr)] gap-4">
                <div class="col-span-12 space-y-4 md:col-span-8 lg:col-span-9">
                    <div class="rounded-lg bg-muted p-3 shadow md:p-5">
                        <h1 class="mb-8 font-medium md:text-xl">
                            {{post.title}}
                        </h1>
                        <div class="mb-8 flex items-center gap-2 text-sm">
                            <div class="flex items-center gap-2">
                                <div class="size-8">
                                    <img src="/images/user.png" alt="blog author" />
                                </div>
                                <p class="font-medium text-text/90">{{author(post.user)}}</p>
                            </div>
                            <div class="h-3 w-px rounded-full bg-background"></div>
                            <div class="flex items-center gap-2 text-text/60">
                                <div class="i-lucide-clock size-5"></div>
                                <div>{{toPersianDayMonth(post.created_at)}}</div>
                            </div>
                        </div>
                        <div class="mb-8">
                            <img
                                src="/images/blog.jpg"
                                alt="blog"
                                class="w-full rounded-xl rounded-br-[50px]"
                            />
                        </div>
                        <div class="mb-8 leading-loose text-text/90">
                            <p class="mb-6">
                                {{post.summary}}
                            </p>
                            <p class="mb-6">
                                {{post.content}}
                            </p>
                        </div>
                        <div class="flex justify-end">
                            <div class="text-text-/70 flex items-center justify-center gap-x-6 text-center">
                                <button
                                    class="duration-150 hover:text-primary"
                                    data-state="closed"
                                    type="button"
                                >
                                    <div class="i-lucide-share-2 size-6"></div>
                                </button>
                                <a href="#" class="duration-150 hover:text-primary">
                                    <i class="i-carbon-logo-twitter h-7 w-7"></i>
                                </a>
                                <a href="#" class="duration-150 hover:text-primary">
                                    <i class="i-file-icons-telegram h-5 w-5"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Desktop Filter Section -->
                <div class="col-span-4 row-span-2 hidden md:block lg:col-span-3">
                    <div class="sticky top-32 mb-4 overflow-hidden">
                        <!-- hot Blogs -->
                        <div class="mb-8 rounded-lg bg-muted px-2 py-3 shadow xl:px-4">
                            <p class="mb-4 text-center text-sm font-medium xl:text-base">
                                مطالب محبوب
                            </p>
                            <ul v-if="hotPosts.length" class="space-y-8">
                                <li v-for="hotPost in hotPosts" :key="hotPost.id">
                                    <Link :href="route('post-details',{id: hotPost.id,slug: hotPost.slug})">
                                        <div class="group flex gap-x-2 xl:gap-x-4">
                                            <div class="min-w-fit overflow-hidden rounded-xl">
                                                <img
                                                    src="/images/blog.jpg"
                                                    alt="blog"
                                                    class="aspect-[1.2/1] w-25 rounded-xl object-cover duration-300 group-hover:scale-110"
                                                />
                                            </div>
                                            <div class="flex flex-col gap-y-2">
                                                <p class="line-clamp-2 text-sm text-text/90 xl:text-base">
                                                    {{hotPost.title}}
                                                </p>
                                                <div class="flex items-center gap-2 text-text/60">
                                                    <div class="i-lucide-clock size-4"></div>
                                                    <p class="text-xs text-text/60 xl:text-sm">
                                                        {{toPersianDayMonth(hotPost.created_at)}}
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </Link>
                                </li>
                            </ul>
                            <div v-else class="flex items-center justify-center py-8 text-center text-text/60">هیچ مطلبی وجود ندارد</div>
                        </div>
                        <!-- Categories Blogs -->
                        <div class="mb-8 rounded-lg bg-muted px-2 py-3 shadow xl:px-4">
                            <p class="mb-4 text-center text-sm font-medium xl:text-base">
                                دسته‌بندی ها
                            </p>
                            <ul class="space-y-4">
                                <li v-for="cat in post.categories" :key="cat.id">
                                    <a href="#" class="group py-2">
                                        <div class="flex items-center justify-between">
                                            <p
                                                class="group-hover: flex items-center gap-x-2 text-sm text-text/90 transition-all duration-200 xl:text-base"
                                            >
                                                {{cat.cat_name}}
                                                <span class="i-lucide-chevron-left size-4"></span>
                                            </p>
                                            <div
                                                class="w-6 rounded-lg bg-primary py-px text-center text-sm font-medium text-white dark:bg-emerald-600"
                                            >
                                                {{cat.posts_count}}
                                            </div>
                                        </div>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Related Blogs -->
            <div v-if="relatedPosts.length" class="mb-16">
                <div
                    class="mb-6 flex items-center justify-between gap-x-6 text-nowrap"
                >
                    <h2 class="font-semiBold lg:text-xl">خواندنی های مرتبط</h2>
                    <div class="h-[0.25px] w-full bg-secondary"></div>
                </div>

                <div>
                    <Swiper
                        :slides-per-view="1.3"
                        :space-between="14"
                        :free-mode="true"
                        :breakpoints="{
                             360: { slidesPerView: 1.4, spaceBetween: 10 },
                            460: { slidesPerView: 1.8, spaceBetween: 15 },
                            640: { slidesPerView: 2.4, spaceBetween: 10 },
                            768: { slidesPerView: 2.8, spaceBetween: 15 },
                            1024: { slidesPerView: 4, spaceBetween: 20 },
                            1380: { slidesPerView: 4, spaceBetween: 20 }
                        }"
                        class="blog-swiper !px-px pt-4"
                    >
                        <SwiperSlide
                            v-for="relatedPost in relatedPosts"
                            :key="relatedPost.id"
                        >
                            <div
                                class="border-gradient group relative rounded-[--blog-card-radius] p-px [--blog-card-radius:theme(borderRadius.2xl)] before:absolute before:-inset-px before:h-[calc(100%+2px)] before:w-[calc(100%+2px)] before:rounded-[--blog-card-radius] before:content-['']"
                            >
                                <Link
                                    href=""
                                    class="relative block overflow-hidden rounded-[calc(var(--blog-card-radius)-1px)] bg-muted"
                                >
                                    <div class="mb-4 bg-border p-2">
                                        <!-- Image -->
                                        <div class="overflow-hidden rounded-xl rounded-br-[50px]">
                                            <img
                                                src="/images/blog.jpg"
                                                alt="Blesser"
                                                class="aspect-video w-full rounded-xl rounded-br-[50px] object-cover duration-500 group-hover:scale-110"
                                            />
                                        </div>
                                    </div>
                                    <div class="mb-4 px-2 lg:px-4">
                                        <p class="line-clamp-2 h-10 text-sm xs:h-12 xs:text-base">
                                            {{ relatedPost.title }}
                                        </p>
                                    </div>
                                    <!-- Author & Date -->
                                    <div class="mb-4 flex items-center justify-between gap-4 px-2 lg:px-4">
                                        <div class="flex items-center gap-2 truncate">
                                            <div class="size-8">
                                                <img
                                                    src="/images/user.png"
                                                    alt="blog author"
                                                />
                                            </div>

                                            <div class="truncate text-sm">
                                                {{ author(relatedPost.user) }}
                                            </div>
                                        </div>

                                        <div class="min-w-fit text-sm text-primary">
                                            {{ toPersianDayMonth(relatedPost.created_at) }}
                                        </div>
                                    </div>
                                </Link>
                            </div>
                        </SwiperSlide>
                    </Swiper>
                </div>
            </div>
        </div>
    </main>
</template>

<style scoped>

</style>
