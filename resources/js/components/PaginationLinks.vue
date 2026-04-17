<script setup lang="ts">
import { Link } from '@inertiajs/vue3';

defineProps<{
    links: Array<{ active: boolean; label: string; url: null | string }>;
}>();
</script>

<template>
    <div class="flex flex-wrap items-center gap-2">
        <Link
            v-for="link in links"
            :key="`${link.label}-${link.url}`"
            :href="link.url ?? '#'"
            class="rounded-xl border px-3 py-2 text-sm"
            :class="link.active ? 'border-sky-500 bg-sky-50 text-sky-700' : 'border-slate-200 text-slate-600'"
            v-html="link.label"
        />
    </div>
</template>
