<script setup lang="ts">
import MetricCard from '@/components/MetricCard.vue';
import PageIntro from '@/components/PageIntro.vue';
import StatusBadge from '@/components/StatusBadge.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import type { AppointmentRecord, BreadcrumbItem } from '@/types';
import { Head, Link } from '@inertiajs/vue3';

defineProps<{
    summary: any;
    upcomingAppointments: AppointmentRecord[];
}>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Patient', href: route('patient.dashboard') },
    { title: 'Dashboard', href: route('patient.dashboard') },
];
</script>

<template>
    <Head title="Patient Dashboard" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="space-y-6">
            <PageIntro title="Patient dashboard" description="Track your upcoming visits, history, and appointment requests.">
                <Link :href="route('patient.appointments.index')" class="rounded-2xl bg-slate-900 px-4 py-2 text-sm font-medium text-white">
                    Manage appointments
                </Link>
            </PageIntro>

            <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                <MetricCard title="Total appointments" :value="summary.totals.total_appointments" />
                <MetricCard title="Upcoming" :value="summary.totals.upcoming_appointments" />
                <MetricCard title="Completed" :value="summary.totals.completed_appointments" />
                <MetricCard title="Pending" :value="summary.totals.pending_appointments" />
            </div>

            <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-slate-900">Upcoming appointments</h2>
                    <Link :href="route('patient.profile.edit')" class="text-sm font-medium text-sky-700">Update profile</Link>
                </div>
                <div class="mt-4 overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100 text-sm">
                        <thead class="text-left text-slate-500">
                            <tr>
                                <th class="py-3 pr-4">Doctor</th>
                                <th class="py-3 pr-4">Schedule</th>
                                <th class="py-3 pr-4">Reason</th>
                                <th class="py-3">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr v-for="appointment in upcomingAppointments" :key="appointment.reference_code">
                                <td class="py-3 pr-4 text-slate-900">{{ appointment.doctor.name }}</td>
                                <td class="py-3 pr-4 text-slate-600">{{ appointment.scheduled_at_human }}</td>
                                <td class="py-3 pr-4 text-slate-600">{{ appointment.reason }}</td>
                                <td class="py-3"><StatusBadge :status="appointment.status" :label="appointment.status_label" /></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
