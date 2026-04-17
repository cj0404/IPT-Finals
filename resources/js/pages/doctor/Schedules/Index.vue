<script setup lang="ts">
import ScheduleForm from '@/components/forms/ScheduleForm.vue';
import PageIntro from '@/components/PageIntro.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { Button } from '@/components/ui/button';
import { Dialog, DialogContent, DialogDescription, DialogHeader, DialogTitle } from '@/components/ui/dialog';
import type { BreadcrumbItem } from '@/types';
import { Head, router, useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

const props = defineProps<{
    schedules: Array<Record<string, any>>;
}>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Doctor', href: route('doctor.dashboard') },
    { title: 'Schedules', href: route('doctor.schedules.index') },
];

const days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
const dialogOpen = ref(false);
const editingId = ref<number | null>(null);

const form = useForm({
    day_of_week: 1,
    start_time: '09:00',
    end_time: '17:00',
    is_active: true,
});

const dialogTitle = computed(() => (editingId.value ? 'Edit schedule block' : 'Add schedule block'));

function openCreate() {
    editingId.value = null;
    form.reset();
    form.day_of_week = 1;
    form.start_time = '09:00';
    form.end_time = '17:00';
    form.is_active = true;
    dialogOpen.value = true;
}

function openEdit(schedule: Record<string, any>) {
    editingId.value = schedule.id;
    form.day_of_week = Number(schedule.day_of_week);
    form.start_time = schedule.start_time;
    form.end_time = schedule.end_time;
    form.is_active = schedule.is_active;
    dialogOpen.value = true;
}

function submit() {
    if (editingId.value) {
        form.put(route('doctor.schedules.update', editingId.value), {
            preserveScroll: true,
            onSuccess: () => (dialogOpen.value = false),
        });
        return;
    }

    form.post(route('doctor.schedules.store'), {
        preserveScroll: true,
        onSuccess: () => (dialogOpen.value = false),
    });
}

function destroySchedule(id: number) {
    if (window.confirm('Delete this availability block?')) {
        router.delete(route('doctor.schedules.destroy', id), { preserveScroll: true });
    }
}
</script>

<template>
    <Head title="Schedules" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="space-y-6">
            <PageIntro title="Weekly availability" description="Set recurring consultation blocks that help staff coordinate bookings and reschedules.">
                <Button class="rounded-2xl" @click="openCreate">Add availability</Button>
            </PageIntro>

            <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100 text-sm">
                        <thead class="text-left text-slate-500">
                            <tr>
                                <th class="py-3 pr-4">Day</th>
                                <th class="py-3 pr-4">Start</th>
                                <th class="py-3 pr-4">End</th>
                                <th class="py-3 pr-4">Availability</th>
                                <th class="py-3 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr v-for="schedule in schedules" :key="schedule.id">
                                <td class="py-3 pr-4 font-medium text-slate-900">{{ days[schedule.day_of_week] }}</td>
                                <td class="py-3 pr-4 text-slate-600">{{ schedule.start_time }}</td>
                                <td class="py-3 pr-4 text-slate-600">{{ schedule.end_time }}</td>
                                <td class="py-3 pr-4 text-slate-600">{{ schedule.is_active ? 'Available' : 'Disabled' }}</td>
                                <td class="py-3 text-right">
                                    <div class="flex justify-end gap-2">
                                        <Button variant="outline" class="rounded-xl" @click="openEdit(schedule)">Edit</Button>
                                        <Button variant="destructive" class="rounded-xl" @click="destroySchedule(schedule.id)">Delete</Button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <Dialog v-model:open="dialogOpen">
                <DialogContent class="max-w-2xl">
                    <DialogHeader>
                        <DialogTitle>{{ dialogTitle }}</DialogTitle>
                        <DialogDescription>Availability blocks shape how the clinic handles manual appointment requests.</DialogDescription>
                    </DialogHeader>
                    <form class="space-y-6" @submit.prevent="submit">
                        <ScheduleForm :form="form" />
                        <div class="flex justify-end gap-3">
                            <Button type="button" variant="outline" class="rounded-xl" @click="dialogOpen = false">Cancel</Button>
                            <Button type="submit" class="rounded-xl" :disabled="form.processing">
                                {{ editingId ? 'Save changes' : 'Create block' }}
                            </Button>
                        </div>
                    </form>
                </DialogContent>
            </Dialog>
        </div>
    </AppLayout>
</template>
