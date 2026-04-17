<script setup lang="ts">
import PageIntro from '@/components/PageIntro.vue';
import PaginationLinks from '@/components/PaginationLinks.vue';
import StatusBadge from '@/components/StatusBadge.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import axios from '@/lib/axios';
import { Button } from '@/components/ui/button';
import { Dialog, DialogContent, DialogDescription, DialogHeader, DialogTitle } from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import type { AppointmentRecord, BreadcrumbItem, Paginated } from '@/types';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps<{
    filters: Record<string, string>;
    appointments: Paginated<AppointmentRecord>;
    statusOptions: Array<{ value: string; label: string }>;
}>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Doctor', href: route('doctor.dashboard') },
    { title: 'Appointments', href: route('doctor.appointments.index') },
];

const filters = ref({
    search: props.filters.search ?? '',
    status: props.filters.status ?? '',
    from_date: props.filters.from_date ?? '',
    to_date: props.filters.to_date ?? '',
});

const dialogOpen = ref(false);
const selectedAppointment = ref<AppointmentRecord | null>(null);
const statusForm = ref({
    status: 'confirmed',
    scheduled_at: '',
    status_notes: '',
    internal_notes: '',
});

function applyFilters(event?: Event) {
    if (event) event.preventDefault();
    router.get(route('doctor.appointments.index'), filters.value, { preserveState: true, replace: true });
}

function openStatusDialog(appointment: AppointmentRecord) {
    selectedAppointment.value = appointment;
    statusForm.value = {
        status: appointment.status,
        scheduled_at: appointment.scheduled_at.slice(0, 16),
        status_notes: appointment.status_notes ?? '',
        internal_notes: appointment.internal_notes ?? '',
    };
    dialogOpen.value = true;
}

async function submitStatus() {
    if (!selectedAppointment.value) return;

    await axios.patch(route('doctor.appointments.status.update', selectedAppointment.value.reference_code), statusForm.value);
    dialogOpen.value = false;
    router.reload({ only: ['appointments'] });
}
</script>

<template>
    <Head title="Doctor Appointments" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="space-y-6">
            <PageIntro title="Your appointments" description="Review today’s lineup, update statuses, and reschedule requests quickly." />

            <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
                <form class="grid gap-3 md:grid-cols-4" @submit="applyFilters">
                    <Input v-model="filters.search" placeholder="Search patient or reason" class="md:col-span-2" />
                    <select v-model="filters.status" class="rounded-xl border border-slate-200 px-3 py-2 text-sm text-slate-900">
                        <option value="">All statuses</option>
                        <option v-for="status in statusOptions" :key="status.value" :value="status.value">{{ status.label }}</option>
                    </select>
                    <Button type="submit" class="rounded-xl">Apply filters</Button>
                </form>
                <div class="mt-3 grid gap-3 md:grid-cols-2">
                    <Input v-model="filters.from_date" type="date" />
                    <Input v-model="filters.to_date" type="date" />
                </div>
            </div>

            <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100 text-sm">
                        <thead class="text-left text-slate-500">
                            <tr>
                                <th class="py-3 pr-4">Patient</th>
                                <th class="py-3 pr-4">Schedule</th>
                                <th class="py-3 pr-4">Reason</th>
                                <th class="py-3 pr-4">Status</th>
                                <th class="py-3 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr v-for="appointment in appointments.data" :key="appointment.reference_code">
                                <td class="py-3 pr-4 text-slate-900">{{ appointment.patient.name }}</td>
                                <td class="py-3 pr-4 text-slate-600">{{ appointment.scheduled_at_human }}</td>
                                <td class="py-3 pr-4 text-slate-600">{{ appointment.reason }}</td>
                                <td class="py-3 pr-4"><StatusBadge :status="appointment.status" :label="appointment.status_label" /></td>
                                <td class="py-3 text-right">
                                    <div class="flex justify-end gap-2">
                                        <Link :href="appointment.detail_url" class="rounded-xl border border-slate-200 px-3 py-2 text-sm text-slate-700">Details</Link>
                                        <Button class="rounded-xl" @click="openStatusDialog(appointment)">Update status</Button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="mt-4 flex justify-end">
                    <PaginationLinks :links="appointments.links" />
                </div>
            </div>

            <Dialog v-model:open="dialogOpen">
                <DialogContent class="max-w-2xl">
                    <DialogHeader>
                        <DialogTitle>Update appointment status</DialogTitle>
                        <DialogDescription>Change status, add notes, or reschedule without leaving the list.</DialogDescription>
                    </DialogHeader>

                    <div class="grid gap-4">
                        <div class="grid gap-2">
                            <label class="text-sm font-medium text-slate-700">Status</label>
                            <select v-model="statusForm.status" class="rounded-xl border border-slate-200 px-3 py-2 text-sm text-slate-900">
                                <option v-for="status in statusOptions" :key="status.value" :value="status.value">{{ status.label }}</option>
                            </select>
                        </div>
                        <div class="grid gap-2">
                            <label class="text-sm font-medium text-slate-700">Schedule</label>
                            <Input v-model="statusForm.scheduled_at" type="datetime-local" />
                        </div>
                        <div class="grid gap-2">
                            <label class="text-sm font-medium text-slate-700">Status notes</label>
                            <textarea v-model="statusForm.status_notes" class="min-h-24 rounded-xl border border-slate-200 px-3 py-2 text-sm text-slate-900" />
                        </div>
                        <div class="grid gap-2">
                            <label class="text-sm font-medium text-slate-700">Internal notes</label>
                            <textarea v-model="statusForm.internal_notes" class="min-h-24 rounded-xl border border-slate-200 px-3 py-2 text-sm text-slate-900" />
                        </div>
                        <div class="flex justify-end gap-3">
                            <Button variant="outline" class="rounded-xl" @click="dialogOpen = false">Cancel</Button>
                            <Button class="rounded-xl" @click="submitStatus">Save status</Button>
                        </div>
                    </div>
                </DialogContent>
            </Dialog>
        </div>
    </AppLayout>
</template>
