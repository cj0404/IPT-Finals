<script setup lang="ts">
defineProps<{
    title: string;
    value: number | string;
    subtitle?: string;
}>();
</script>

<template>
    <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
        <p class="text-sm font-medium text-slate-500">{{ title }}</p>
        <p class="mt-3 text-3xl font-semibold text-slate-900">{{ value }}</p>
        <p v-if="subtitle" class="mt-2 text-sm text-slate-500">{{ subtitle }}</p>
    </div>
</template>
