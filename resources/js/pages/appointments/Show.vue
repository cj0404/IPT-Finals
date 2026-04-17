<script setup lang="ts">
import StatusBadge from '@/components/StatusBadge.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { Button } from '@/components/ui/button';
import type { AppointmentRecord, BreadcrumbItem } from '@/types';
import { Head, Link } from '@inertiajs/vue3';

defineProps<{
    appointment: AppointmentRecord;
    can: {
        manage_status: boolean;
        edit: boolean;
        delete: boolean;
    };
    back_url: string;
    role: string;
}>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Appointment', href: '#' },
    { title: 'Details', href: '#' },
];
</script>

<template>
    <Head :title="`Appointment ${appointment.reference_code}`" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="space-y-6">
            <div class="flex flex-col gap-4 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm md:flex-row md:items-start md:justify-between">
                <div class="space-y-3">
                    <div class="flex items-center gap-3">
                        <h1 class="text-2xl font-semibold text-slate-900">Appointment {{ appointment.reference_code }}</h1>
                        <StatusBadge :status="appointment.status" :label="appointment.status_label" />
                    </div>
                    <p class="text-sm text-slate-600">{{ appointment.scheduled_at_human }} for {{ appointment.duration_minutes }} minutes.</p>
                    <p class="text-sm text-slate-600">{{ appointment.reason }}</p>
                </div>
                <Link :href="back_url" class="rounded-2xl border border-slate-200 px-4 py-2 text-sm font-medium text-slate-700">Back</Link>
            </div>

            <div class="grid gap-4 xl:grid-cols-[1.2fr,0.8fr]">
                <div class="space-y-4 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div>
                        <h2 class="text-lg font-semibold text-slate-900">Participants</h2>
                        <div class="mt-4 grid gap-4 md:grid-cols-2">
                            <div class="rounded-2xl bg-slate-50 p-4">
                                <p class="text-xs uppercase tracking-wide text-slate-500">Doctor</p>
                                <p class="mt-2 font-medium text-slate-900">{{ appointment.doctor.name }}</p>
                                <p class="text-sm text-slate-600">{{ appointment.doctor.specialty || 'General practice' }}</p>
                                <p class="text-sm text-slate-600">{{ appointment.doctor.room || 'Room not set' }}</p>
                            </div>
                            <div class="rounded-2xl bg-slate-50 p-4">
                                <p class="text-xs uppercase tracking-wide text-slate-500">Patient</p>
                                <p class="mt-2 font-medium text-slate-900">{{ appointment.patient.name }}</p>
                                <p class="text-sm text-slate-600">{{ appointment.patient.phone || 'Phone not available' }}</p>
                            </div>
                        </div>
                    </div>

                    <div>
                        <h2 class="text-lg font-semibold text-slate-900">Notes</h2>
                        <div class="mt-4 space-y-3 text-sm text-slate-600">
                            <div class="rounded-2xl bg-slate-50 p-4">
                                <p class="font-medium text-slate-900">Patient notes</p>
                                <p class="mt-2">{{ appointment.notes || 'No patient notes were added.' }}</p>
                            </div>
                            <div class="rounded-2xl bg-slate-50 p-4">
                                <p class="font-medium text-slate-900">Status notes</p>
                                <p class="mt-2">{{ appointment.status_notes || 'No status notes yet.' }}</p>
                            </div>
                            <div class="rounded-2xl bg-slate-50 p-4" v-if="role !== 'patient'">
                                <p class="font-medium text-slate-900">Internal notes</p>
                                <p class="mt-2">{{ appointment.internal_notes || 'No internal notes recorded.' }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h2 class="text-lg font-semibold text-slate-900">QR code</h2>
                    <p class="mt-2 text-sm text-slate-600">Scan to reopen this appointment details page after login.</p>
                    <div class="mt-5 flex justify-center rounded-3xl bg-slate-50 p-6" v-html="appointment.qr_svg" />
                </div>
            </div>
        </div>
    </AppLayout>
</template>
