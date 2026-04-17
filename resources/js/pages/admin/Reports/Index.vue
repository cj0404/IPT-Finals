<script setup lang="ts">
import MetricCard from '@/components/MetricCard.vue';
import PageIntro from '@/components/PageIntro.vue';
import PaginationLinks from '@/components/PaginationLinks.vue';
import SimpleBarChart from '@/components/SimpleBarChart.vue';
import StatusBadge from '@/components/StatusBadge.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import axios from '@/lib/axios';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import type { AppointmentRecord, BreadcrumbItem, Paginated } from '@/types';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps<{
    filters: Record<string, string>;
    summary: any;
    appointments: Paginated<AppointmentRecord>;
    doctors: Array<{ id: number; name: string }>;
}>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Admin', href: route('admin.dashboard') },
    { title: 'Reports', href: route('admin.reports.index') },
];

const filters = ref({
    search: props.filters.search ?? '',
    status: props.filters.status ?? '',
    doctor_id: props.filters.doctor_id ?? '',
    from_date: props.filters.from_date ?? '',
    to_date: props.filters.to_date ?? '',
});

const summary = ref(props.summary);

async function refreshAnalytics() {
    const response = await axios.get(route('admin.reports.analytics'), { params: filters.value });
    summary.value = response.data;
}

function applyFilters(event?: Event) {
    if (event) event.preventDefault();

    router.get(route('admin.reports.index'), filters.value, {
        preserveState: true,
        replace: true,
    });
}
</script>

<template>
    <Head title="Reports" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="space-y-6">
            <PageIntro title="Reporting and export" description="Filter clinic activity, inspect trends in-browser, and export polished PDF reports.">
                <div class="flex gap-3">
                    <Button class="rounded-2xl" @click="refreshAnalytics">Refresh analytics</Button>
                    <Link
                        :href="route('admin.reports.export', filters)"
                        class="rounded-2xl border border-slate-200 px-4 py-2 text-sm font-medium text-slate-700"
                    >
                        Export PDF
                    </Link>
                </div>
            </PageIntro>

            <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
                <form class="grid gap-3 md:grid-cols-5" @submit="applyFilters">
                    <Input v-model="filters.search" placeholder="Search by reference, doctor, patient, or reason" class="md:col-span-2" />
                    <select v-model="filters.status" class="rounded-xl border border-slate-200 px-3 py-2 text-sm text-slate-900">
                        <option value="">All statuses</option>
                        <option value="pending">Pending</option>
                        <option value="confirmed">Confirmed</option>
                        <option value="completed">Completed</option>
                        <option value="cancelled">Cancelled</option>
                        <option value="rescheduled">Rescheduled</option>
                        <option value="no_show">No show</option>
                    </select>
                    <select v-model="filters.doctor_id" class="rounded-xl border border-slate-200 px-3 py-2 text-sm text-slate-900">
                        <option value="">All doctors</option>
                        <option v-for="doctor in doctors" :key="doctor.id" :value="doctor.id">{{ doctor.name }}</option>
                    </select>
                    <Button type="submit" class="rounded-xl">Apply filters</Button>
                </form>
                <div class="mt-3 grid gap-3 md:grid-cols-2">
                    <Input v-model="filters.from_date" type="date" />
                    <Input v-model="filters.to_date" type="date" />
                </div>
            </div>

            <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                <MetricCard title="Total appointments" :value="summary.totals.total_appointments" />
                <MetricCard title="Upcoming" :value="summary.totals.upcoming_appointments" />
                <MetricCard title="Completed" :value="summary.totals.completed_appointments" />
                <MetricCard title="Pending" :value="summary.totals.pending_appointments" />
            </div>

            <div class="grid gap-4 xl:grid-cols-2">
                <SimpleBarChart title="Monthly totals" :items="summary.monthly_stats" />
                <SimpleBarChart title="Doctor load" :items="summary.appointments_per_doctor" />
            </div>

            <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100 text-sm">
                        <thead class="text-left text-slate-500">
                            <tr>
                                <th class="py-3 pr-4">Reference</th>
                                <th class="py-3 pr-4">Patient</th>
                                <th class="py-3 pr-4">Doctor</th>
                                <th class="py-3 pr-4">Scheduled</th>
                                <th class="py-3 pr-4">Status</th>
                                <th class="py-3 pr-4">Reason</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr v-for="appointment in appointments.data" :key="appointment.reference_code">
                                <td class="py-3 pr-4 font-medium text-slate-900">{{ appointment.reference_code }}</td>
                                <td class="py-3 pr-4 text-slate-600">{{ appointment.patient.name }}</td>
                                <td class="py-3 pr-4 text-slate-600">{{ appointment.doctor.name }}</td>
                                <td class="py-3 pr-4 text-slate-600">{{ appointment.scheduled_at_human }}</td>
                                <td class="py-3 pr-4"><StatusBadge :status="appointment.status" :label="appointment.status_label" /></td>
                                <td class="py-3 pr-4 text-slate-600">{{ appointment.reason }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="mt-4 flex justify-end">
                    <PaginationLinks :links="appointments.links" />
                </div>
            </div>
        </div>
    </AppLayout>
</template>
