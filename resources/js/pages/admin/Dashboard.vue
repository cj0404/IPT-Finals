<script setup lang="ts">
import MetricCard from '@/components/MetricCard.vue';
import PageIntro from '@/components/PageIntro.vue';
import SimpleBarChart from '@/components/SimpleBarChart.vue';
import StatusBadge from '@/components/StatusBadge.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import type { AppointmentRecord, BreadcrumbItem } from '@/types';
import { Head, Link } from '@inertiajs/vue3';

defineProps<{
    summary: {
        totals: {
            total_appointments: number;
            upcoming_appointments: number;
            completed_appointments: number;
            pending_appointments: number;
        };
        status_breakdown: Array<{ status: string; label: string; total: number }>;
        appointments_per_doctor: Array<{ id: number; name: string; specialty: string; total: number }>;
        monthly_stats: Array<{ month: string; total: number }>;
    };
    recentAppointments: AppointmentRecord[];
    meta: {
        doctor_count: number;
        patient_count: number;
    };
}>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Admin', href: route('admin.dashboard') },
    { title: 'Dashboard', href: route('admin.dashboard') },
];
</script>

<template>
    <Head title="Admin Dashboard" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="space-y-6">
            <PageIntro
                title="Clinic operations dashboard"
                description="Track appointment load, doctor utilization, and patient activity from one place."
            >
                <div class="flex gap-3">
                    <Link :href="route('admin.appointments.index')" class="rounded-2xl bg-slate-900 px-4 py-2 text-sm font-medium text-white">
                        Manage appointments
                    </Link>
                    <Link :href="route('admin.reports.index')" class="rounded-2xl border border-slate-200 px-4 py-2 text-sm font-medium text-slate-700">
                        View reports
                    </Link>
                </div>
            </PageIntro>

            <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                <MetricCard title="Total appointments" :value="summary.totals.total_appointments" />
                <MetricCard title="Upcoming appointments" :value="summary.totals.upcoming_appointments" />
                <MetricCard title="Doctor accounts" :value="meta.doctor_count" />
                <MetricCard title="Patient accounts" :value="meta.patient_count" />
            </div>

            <div class="grid gap-4 xl:grid-cols-2">
                <SimpleBarChart title="Monthly appointment volume" :items="summary.monthly_stats" />
                <SimpleBarChart title="Appointments per doctor" :items="summary.appointments_per_doctor" />
            </div>

            <div class="grid gap-4 xl:grid-cols-[1.4fr,0.8fr]">
                <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <h2 class="text-lg font-semibold text-slate-900">Recent appointments</h2>
                        <Link :href="route('admin.appointments.index')" class="text-sm font-medium text-sky-700">See all</Link>
                    </div>
                    <div class="mt-4 overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-100 text-sm">
                            <thead class="text-left text-slate-500">
                                <tr>
                                    <th class="py-3 pr-4">Reference</th>
                                    <th class="py-3 pr-4">Patient</th>
                                    <th class="py-3 pr-4">Doctor</th>
                                    <th class="py-3 pr-4">Schedule</th>
                                    <th class="py-3">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <tr v-for="appointment in recentAppointments" :key="appointment.reference_code">
                                    <td class="py-3 pr-4 font-medium text-slate-900">
                                        <Link :href="appointment.detail_url" class="hover:text-sky-700">{{ appointment.reference_code }}</Link>
                                    </td>
                                    <td class="py-3 pr-4 text-slate-600">{{ appointment.patient.name }}</td>
                                    <td class="py-3 pr-4 text-slate-600">{{ appointment.doctor.name }}</td>
                                    <td class="py-3 pr-4 text-slate-600">{{ appointment.scheduled_at_human }}</td>
                                    <td class="py-3"><StatusBadge :status="appointment.status" :label="appointment.status_label" /></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
                    <h2 class="text-lg font-semibold text-slate-900">Status breakdown</h2>
                    <div class="mt-4 space-y-4">
                        <div v-for="item in summary.status_breakdown" :key="item.status" class="rounded-2xl bg-slate-50 p-4">
                            <div class="flex items-center justify-between">
                                <StatusBadge :status="item.status" :label="item.label" />
                                <span class="text-lg font-semibold text-slate-900">{{ item.total }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
