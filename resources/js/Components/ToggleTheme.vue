<script setup>
    import {toggleDark} from "@/Scripts/theme.js";
</script>

<template>
    <button @click="toggleDark" class="icon-btn h-10 w-10">
        <span class="i-carbon-moon !h-6 !w-6 dark:i-carbon-sun"></span>
    </button>
</template>
