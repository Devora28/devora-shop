<script setup>
    import {Link} from "@inertiajs/vue3";
    import {computed} from "vue";
    import moment from "moment-jalaali";
    moment.loadPersian({ usePersianDigits: true, dialect: 'persian-modern' });
    const props = defineProps({
        thePost: Object,
    });
    const authorName = computed( ()=> {
        const firstName = props.thePost?.user?.first_name;
        const lastName = props.thePost?.user?.last_name;
        if (props.thePost?.user) return firstName && lastName ? `${firstName} ${lastName}` : 'اهرون شاپ';
    });
    const toPersianDayMonth = (date) => {
        if (!date) return '';
        return moment(date).format('dddd jDD jMMMM jYYYY');
    };
</script>
<template>
    <div
        class="border-gradient group relative rounded-[--blog-card-radius] p-px [--blog-card-radius:theme(borderRadius.2xl)] before:absolute before:-inset-px before:h-[calc(100%+2px)] before:w-[calc(100%+2px)] before:rounded-[--blog-card-radius] before:content-['']"
    >
        <Link
            :href="route('post-details',{id: thePost.id,slug: thePost.slug})"
            class="relative block overflow-hidden rounded-[calc(var(--blog-card-radius)-1px)] bg-muted"
        >
            <div class="mb-4 bg-border p-2">
                <!-- Image -->
                <div class="overflow-hidden rounded-xl rounded-br-[50px]">
                    <img
                        :src="thePost.thumbnail ? `/storage/${thePost.thumbnail}` : 'images/blog4.jpg'"
                        :alt="thePost.title"
                        class="aspect-video w-full rounded-xl rounded-br-[50px] object-cover duration-500 group-hover:scale-110"
                    />
                </div>
            </div>
            <div class="mb-4 px-2 lg:px-4">
                <p class="line-clamp-2 h-10 text-sm xs:h-12 xs:text-base">
                    {{thePost.title}}
                </p>
            </div>
            <!-- Author & Date-->
            <div class="mb-4 flex items-center justify-between gap-4 px-2 lg:px-4">
                <!-- Author -->
                <div class="flex items-center gap-2 truncate">
                    <div class="size-8">
                        <img
                            src="/images/user.png"
                            alt="blog author"
                        />
                    </div>
                    <div class="truncate text-sm">{{authorName}}</div>
                </div>
                <!-- Date -->
                <div class="min-w-fit text-sm text-primary">
                    {{toPersianDayMonth(thePost.created_at)}}
                </div>
            </div>
        </Link>
    </div>
</template>

<style scoped>

</style>
