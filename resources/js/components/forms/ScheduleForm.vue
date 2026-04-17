<script setup lang="ts">
import InputError from '@/components/InputError.vue';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';

defineProps<{
    form: any;
}>();

const days = [
    { value: 0, label: 'Sunday' },
    { value: 1, label: 'Monday' },
    { value: 2, label: 'Tuesday' },
    { value: 3, label: 'Wednesday' },
    { value: 4, label: 'Thursday' },
    { value: 5, label: 'Friday' },
    { value: 6, label: 'Saturday' },
];
</script>

<template>
    <div class="grid gap-4 md:grid-cols-2">
        <div class="grid gap-2">
            <Label for="schedule_day">Day of week</Label>
            <select
                id="schedule_day"
                v-model="form.day_of_week"
                class="rounded-xl border border-slate-200 px-3 py-2 text-sm text-slate-900 shadow-xs focus:border-sky-500 focus:outline-none"
            >
                <option v-for="day in days" :key="day.value" :value="day.value">{{ day.label }}</option>
            </select>
            <InputError :message="form.errors.day_of_week" />
        </div>
        <div class="grid gap-2">
            <Label for="schedule_active">Available</Label>
            <div class="flex min-h-10 items-center gap-3 rounded-xl border border-slate-200 px-3">
                <Checkbox id="schedule_active" :checked="form.is_active" @update:checked="(value) => (form.is_active = !!value)" />
                <span class="text-sm text-slate-700">Doctor is available during this block</span>
            </div>
            <InputError :message="form.errors.is_active" />
        </div>
        <div class="grid gap-2">
            <Label for="schedule_start">Start time</Label>
            <Input id="schedule_start" type="time" v-model="form.start_time" />
            <InputError :message="form.errors.start_time" />
        </div>
        <div class="grid gap-2">
            <Label for="schedule_end">End time</Label>
            <Input id="schedule_end" type="time" v-model="form.end_time" />
            <InputError :message="form.errors.end_time" />
        </div>
    </div>
</template>
