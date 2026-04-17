<script setup lang="ts">
import AppointmentForm from '@/components/forms/AppointmentForm.vue';
import PageIntro from '@/components/PageIntro.vue';
import PaginationLinks from '@/components/PaginationLinks.vue';
import StatusBadge from '@/components/StatusBadge.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { Button } from '@/components/ui/button';
import { Dialog, DialogContent, DialogDescription, DialogHeader, DialogTitle } from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import type { AppointmentRecord, BreadcrumbItem, Paginated } from '@/types';
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

const props = defineProps<{
    filters: Record<string, string>;
    appointments: Paginated<AppointmentRecord>;
    doctors: Array<{ id: number; name: string; specialty?: string }>;
    patients: Array<{ id: number; name: string }>;
    statusOptions: Array<{ value: string; label: string }>;
}>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Admin', href: route('admin.dashboard') },
    { title: 'Appointments', href: route('admin.appointments.index') },
];

const dialogOpen = ref(false);
const editingReference = ref<string | null>(null);

const form = useForm({
    doctor_profile_id: '',
    patient_profile_id: '',
    scheduled_at: '',
    duration_minutes: 30,
    reason: '',
    notes: '',
    status: 'pending',
    status_notes: '',
    internal_notes: '',
});

const dialogTitle = computed(() => (editingReference.value ? 'Edit appointment' : 'Create appointment'));

function toLocalValue(value?: string) {
    if (!value) return '';
    return value.slice(0, 16);
}

function openCreate() {
    editingReference.value = null;
    form.reset();
    form.status = 'pending';
    form.duration_minutes = 30;
    dialogOpen.value = true;
}

function openEdit(appointment: AppointmentRecord) {
    editingReference.value = appointment.reference_code;
    form.doctor_profile_id = String(appointment.doctor.id);
    form.patient_profile_id = String(appointment.patient.id);
    form.scheduled_at = toLocalValue(appointment.scheduled_at);
    form.duration_minutes = appointment.duration_minutes;
    form.reason = appointment.reason;
    form.notes = appointment.notes ?? '';
    form.status = appointment.status;
    form.status_notes = appointment.status_notes ?? '';
    form.internal_notes = appointment.internal_notes ?? '';
    dialogOpen.value = true;
}

function submit() {
    const options = {
        preserveScroll: true,
        onSuccess: () => {
            dialogOpen.value = false;
            form.reset();
        },
    };

    if (editingReference.value) {
        form.put(route('admin.appointments.update', editingReference.value), options);
        return;
    }

    form.post(route('admin.appointments.store'), options);
}

function destroyAppointment(referenceCode: string) {
    if (window.confirm('Delete this appointment?')) {
        router.delete(route('admin.appointments.destroy', referenceCode), { preserveScroll: true });
    }
}

function applyFilters(event?: Event) {
    if (event) event.preventDefault();

    router.get(
        route('admin.appointments.index'),
        {
            search: filters.search,
            status: filters.status,
            doctor_id: filters.doctor_id,
            from_date: filters.from_date,
            to_date: filters.to_date,
        },
        { preserveState: true, replace: true },
    );
}

const filters = ref({
    search: props.filters.search ?? '',
    status: props.filters.status ?? '',
    doctor_id: props.filters.doctor_id ?? '',
    from_date: props.filters.from_date ?? '',
    to_date: props.filters.to_date ?? '',
});
</script>

<template>
    <Head title="Appointments" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="space-y-6">
            <PageIntro title="Appointment desk" description="Review all bookings, adjust schedules, and manage status updates for the entire clinic.">
                <Button class="rounded-2xl" @click="openCreate">Create appointment</Button>
            </PageIntro>

            <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
                <form class="grid gap-3 md:grid-cols-5" @submit="applyFilters">
                    <Input v-model="filters.search" placeholder="Search doctor, patient, reason, reference" class="md:col-span-2" />
                    <select v-model="filters.status" class="rounded-xl border border-slate-200 px-3 py-2 text-sm text-slate-900">
                        <option value="">All statuses</option>
                        <option v-for="status in statusOptions" :key="status.value" :value="status.value">{{ status.label }}</option>
                    </select>
                    <select v-model="filters.doctor_id" class="rounded-xl border border-slate-200 px-3 py-2 text-sm text-slate-900">
                        <option value="">All doctors</option>
                        <option v-for="doctor in doctors" :key="doctor.id" :value="doctor.id">{{ doctor.name }}</option>
                    </select>
                    <Button type="submit" class="rounded-xl">Apply filters</Button>
                </form>
                <div class="mt-3 grid gap-3 md:grid-cols-3">
                    <Input v-model="filters.from_date" type="date" />
                    <Input v-model="filters.to_date" type="date" />
                </div>
            </div>

            <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100 text-sm">
                        <thead class="text-left text-slate-500">
                            <tr>
                                <th class="py-3 pr-4">Reference</th>
                                <th class="py-3 pr-4">Patient</th>
                                <th class="py-3 pr-4">Doctor</th>
                                <th class="py-3 pr-4">When</th>
                                <th class="py-3 pr-4">Reason</th>
                                <th class="py-3 pr-4">Status</th>
                                <th class="py-3 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr v-for="appointment in appointments.data" :key="appointment.reference_code">
                                <td class="py-3 pr-4 font-medium text-slate-900">
                                    <Link :href="appointment.detail_url" class="hover:text-sky-700">{{ appointment.reference_code }}</Link>
                                </td>
                                <td class="py-3 pr-4 text-slate-600">{{ appointment.patient.name }}</td>
                                <td class="py-3 pr-4 text-slate-600">{{ appointment.doctor.name }}</td>
                                <td class="py-3 pr-4 text-slate-600">{{ appointment.scheduled_at_human }}</td>
                                <td class="py-3 pr-4 text-slate-600">{{ appointment.reason }}</td>
                                <td class="py-3 pr-4"><StatusBadge :status="appointment.status" :label="appointment.status_label" /></td>
                                <td class="py-3 text-right">
                                    <div class="flex justify-end gap-2">
                                        <Button variant="outline" class="rounded-xl" @click="openEdit(appointment)">Edit</Button>
                                        <Button variant="destructive" class="rounded-xl" @click="destroyAppointment(appointment.reference_code)">Delete</Button>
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
                <DialogContent class="max-w-4xl">
                    <DialogHeader>
                        <DialogTitle>{{ dialogTitle }}</DialogTitle>
                        <DialogDescription>Assign the patient, doctor, and appointment status from one modal.</DialogDescription>
                    </DialogHeader>
                    <form class="space-y-6" @submit.prevent="submit">
                        <AppointmentForm
                            :form="form"
                            :doctors="doctors"
                            :patients="patients"
                            :show-patient-select="true"
                            :show-status-fields="true"
                            :status-options="statusOptions"
                        />
                        <div class="flex justify-end gap-3">
                            <Button type="button" variant="outline" class="rounded-xl" @click="dialogOpen = false">Cancel</Button>
                            <Button type="submit" class="rounded-xl" :disabled="form.processing">
                                {{ editingReference ? 'Save changes' : 'Create appointment' }}
                            </Button>
                        </div>
                    </form>
                </DialogContent>
            </Dialog>
        </div>
    </AppLayout>
</template>
