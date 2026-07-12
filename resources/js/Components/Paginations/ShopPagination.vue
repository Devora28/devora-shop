<script setup>
import { computed } from "vue";
const props = defineProps({
    links: {
        type: Array,
        required: true,
    }
});
const emit = defineEmits(["change"]);
const go = (url) => {
    if (!url) return;
    const page = Number(new URL(url).searchParams.get("page"));
    emit("change", page);
};
const pagination = computed(() => {
    const prev = props.links[0];
    const next = props.links.at(-1);
    const pages = props.links.slice(1, -1);
    const current = pages.findIndex(p => p.active);
    let start = Math.max(current - 1, 0);
    let end = Math.min(current + 1, pages.length - 1);
    if (current <= 1) {
        end = Math.min(2, pages.length - 1);
    }
    if (current >= pages.length - 2) {
        start = Math.max(pages.length - 3, 0);
    }
    const result = [prev];
    if (start > 0) {
        result.push(pages[0]);

        if (start > 1) {
            result.push({ ellipsis: true });
        }
    }
    for (let i = start; i <= end; i++) {
        result.push(pages[i]);
    }
    if (end < pages.length - 1) {
        if (end < pages.length - 2) {
            result.push({ ellipsis: true });
        }
        result.push(pages.at(-1));
    }
    result.push(next);
    return result;
});
</script>

<template>
    <nav class="!mt-10" v-if="links.length > 3">
        <div class="flex items-center justify-center gap-1">

            <template
                v-for="(item,index) in pagination"
                :key="index"
            >

                <div
                    v-if="item.ellipsis"
                    class="flex h-9 w-9 items-center justify-center"
                >
                    <i class="i-lucide-ellipsis text-text/80"></i>
                </div>

                <button
                    v-else
                    type="button"
                    :disabled="!item.url"
                    @click="go(item.url)"
                    class="inline-flex h-10 w-10 items-center justify-center whitespace-nowrap rounded-md border bg-muted p-0 text-sm font-medium ring-offset-background transition-colors hover:bg-secondary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50"
                    :class="{
                        'border-primary-btn bg-primary-btn text-white': item.active
                    }"
                    v-html="
                        item.label
                            .replace('&laquo; Previous','<i class=\'i-lucide-chevron-right\'></i>')
                            .replace('قبلی &laquo;','<i class=\'i-lucide-chevron-right\'></i>')
                            .replace('Next &raquo;','<i class=\'i-lucide-chevron-left\'></i>')
                            .replace('بعدی &raquo;','<i class=\'i-lucide-chevron-left\'></i>')
                    "
                />

            </template>

        </div>
    </nav>
</template>
