<script setup lang="ts">
const props = defineProps<{
    title: string;
    items: Array<{ label?: string; month?: string; name?: string; total: number }>;
}>();

const maxValue = Math.max(...props.items.map((item) => item.total), 1);
</script>

<template>
    <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
        <h3 class="text-base font-semibold text-slate-900">{{ title }}</h3>
        <div class="mt-5 space-y-4">
            <div v-for="item in items" :key="item.label ?? item.month ?? item.name" class="space-y-2">
                <div class="flex items-center justify-between text-sm text-slate-600">
                    <span>{{ item.label ?? item.month ?? item.name }}</span>
                    <span class="font-medium text-slate-900">{{ item.total }}</span>
                </div>
                <div class="h-3 rounded-full bg-slate-100">
                    <div
                        class="h-3 rounded-full bg-gradient-to-r from-sky-500 to-emerald-500"
                        :style="{ width: `${Math.max((item.total / maxValue) * 100, 8)}%` }"
                    />
                </div>
            </div>
        </div>
    </div>
</template>
