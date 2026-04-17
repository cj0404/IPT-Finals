<script setup lang="ts">
import InputError from '@/components/InputError.vue';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';

defineProps<{
    form: any;
    doctors: Array<{ id: number; name: string; specialty?: string }>;
    patients?: Array<{ id: number; name: string }>;
    showPatientSelect?: boolean;
    showStatusFields?: boolean;
    statusOptions?: Array<{ value: string; label: string }>;
}>();
</script>

<template>
    <div class="grid gap-4 md:grid-cols-2">
        <div class="grid gap-2">
            <Label for="appointment_doctor">Doctor</Label>
            <select
                id="appointment_doctor"
                v-model="form.doctor_profile_id"
                class="rounded-xl border border-slate-200 px-3 py-2 text-sm text-slate-900 shadow-xs focus:border-sky-500 focus:outline-none"
            >
                <option value="">Select doctor</option>
                <option v-for="doctor in doctors" :key="doctor.id" :value="doctor.id">
                    {{ doctor.name }}<span v-if="doctor.specialty"> - {{ doctor.specialty }}</span>
                </option>
            </select>
            <InputError :message="form.errors.doctor_profile_id" />
        </div>

        <div v-if="showPatientSelect" class="grid gap-2">
            <Label for="appointment_patient">Patient</Label>
            <select
                id="appointment_patient"
                v-model="form.patient_profile_id"
                class="rounded-xl border border-slate-200 px-3 py-2 text-sm text-slate-900 shadow-xs focus:border-sky-500 focus:outline-none"
            >
                <option value="">Select patient</option>
                <option v-for="patient in patients" :key="patient.id" :value="patient.id">
                    {{ patient.name }}
                </option>
            </select>
            <InputError :message="form.errors.patient_profile_id" />
        </div>

        <div class="grid gap-2">
            <Label for="appointment_scheduled_at">Schedule</Label>
            <Input id="appointment_scheduled_at" type="datetime-local" v-model="form.scheduled_at" />
            <InputError :message="form.errors.scheduled_at" />
        </div>

        <div class="grid gap-2">
            <Label for="appointment_duration">Duration (minutes)</Label>
            <Input id="appointment_duration" type="number" min="15" max="180" v-model="form.duration_minutes" />
            <InputError :message="form.errors.duration_minutes" />
        </div>

        <div class="grid gap-2 md:col-span-2">
            <Label for="appointment_reason">Reason</Label>
            <Input id="appointment_reason" v-model="form.reason" />
            <InputError :message="form.errors.reason" />
        </div>

        <div class="grid gap-2 md:col-span-2">
            <Label for="appointment_notes">Patient notes</Label>
            <textarea
                id="appointment_notes"
                v-model="form.notes"
                class="min-h-24 rounded-xl border border-slate-200 px-3 py-2 text-sm text-slate-900 shadow-xs focus:border-sky-500 focus:outline-none"
            />
            <InputError :message="form.errors.notes" />
        </div>

        <template v-if="showStatusFields">
            <div class="grid gap-2">
                <Label for="appointment_status">Status</Label>
                <select
                    id="appointment_status"
                    v-model="form.status"
                    class="rounded-xl border border-slate-200 px-3 py-2 text-sm text-slate-900 shadow-xs focus:border-sky-500 focus:outline-none"
                >
                    <option value="">Select status</option>
                    <option v-for="status in statusOptions" :key="status.value" :value="status.value">{{ status.label }}</option>
                </select>
                <InputError :message="form.errors.status" />
            </div>
            <div class="grid gap-2">
                <Label for="appointment_status_notes">Status notes</Label>
                <Input id="appointment_status_notes" v-model="form.status_notes" />
                <InputError :message="form.errors.status_notes" />
            </div>
            <div class="grid gap-2 md:col-span-2">
                <Label for="appointment_internal_notes">Internal notes</Label>
                <textarea
                    id="appointment_internal_notes"
                    v-model="form.internal_notes"
                    class="min-h-24 rounded-xl border border-slate-200 px-3 py-2 text-sm text-slate-900 shadow-xs focus:border-sky-500 focus:outline-none"
                />
                <InputError :message="form.errors.internal_notes" />
            </div>
        </template>
    </div>
</template>
