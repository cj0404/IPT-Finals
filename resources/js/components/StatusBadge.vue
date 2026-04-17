<script setup lang="ts">
import { computed } from 'vue';

const props = defineProps<{
    status: string;
    label?: string;
}>();

const badgeClass = computed(() => {
    return {
        pending: 'bg-amber-100 text-amber-800',
        confirmed: 'bg-sky-100 text-sky-800',
        completed: 'bg-emerald-100 text-emerald-800',
        cancelled: 'bg-rose-100 text-rose-800',
        rescheduled: 'bg-violet-100 text-violet-800',
        no_show: 'bg-slate-200 text-slate-700',
    }[props.status] ?? 'bg-slate-100 text-slate-700';
});
</script>

<template>
    <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold capitalize" :class="badgeClass">
        {{ label ?? status.replace('_', ' ') }}
    </span>
</template>
