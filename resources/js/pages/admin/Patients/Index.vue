<script setup lang="ts">
import PatientProfileForm from '@/components/forms/PatientProfileForm.vue';
import PageIntro from '@/components/PageIntro.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { Button } from '@/components/ui/button';
import { Dialog, DialogContent, DialogDescription, DialogHeader, DialogTitle } from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import type { BreadcrumbItem } from '@/types';
import { Head, router, useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

const props = defineProps<{
    filters: { search: string };
    patients: Array<Record<string, any>>;
}>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Admin', href: route('admin.dashboard') },
    { title: 'Patients', href: route('admin.patients.index') },
];

const dialogOpen = ref(false);
const editingId = ref<number | null>(null);
const currentPreview = ref<string | null>(null);

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
    phone: '',
    date_of_birth: '',
    gender: '',
    address: '',
    emergency_contact_name: '',
    emergency_contact_phone: '',
    profile_photo: null as File | null,
});

const dialogTitle = computed(() => (editingId.value ? 'Edit patient' : 'Add patient'));

function openCreate() {
    editingId.value = null;
    currentPreview.value = null;
    form.reset();
    form.clearErrors();
    dialogOpen.value = true;
}

function openEdit(patient: Record<string, any>) {
    editingId.value = patient.id;
    currentPreview.value = patient.profile_photo_url;
    form.name = patient.name;
    form.email = patient.email;
    form.password = '';
    form.password_confirmation = '';
    form.phone = patient.phone ?? '';
    form.date_of_birth = patient.date_of_birth ?? '';
    form.gender = patient.gender ?? '';
    form.address = patient.address ?? '';
    form.emergency_contact_name = patient.emergency_contact_name ?? '';
    form.emergency_contact_phone = patient.emergency_contact_phone ?? '';
    form.profile_photo = null;
    form.clearErrors();
    dialogOpen.value = true;
}

function submit() {
    const options = {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => {
            dialogOpen.value = false;
            form.reset();
        },
    };

    if (editingId.value) {
        form.transform((data) => ({ ...data, _method: 'put' })).post(route('admin.patients.update', editingId.value), options);
        return;
    }

    form.transform((data) => data);
    form.post(route('admin.patients.store'), options);
}

function destroyPatient(id: number) {
    if (window.confirm('Delete this patient account?')) {
        router.delete(route('admin.patients.destroy', id), { preserveScroll: true });
    }
}

function search(event: Event) {
    router.get(route('admin.patients.index'), { search: (event.target as HTMLInputElement).value }, { preserveState: true, replace: true });
}
</script>

<template>
    <Head title="Patients" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="space-y-6">
            <PageIntro title="Patient records" description="Manage patient accounts, emergency contacts, and profile photos.">
                <Button class="rounded-2xl" @click="openCreate">Add patient</Button>
            </PageIntro>

            <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="mb-4 flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                    <Input :default-value="filters.search" placeholder="Search by patient name or phone" class="md:max-w-sm" @input="search" />
                    <p class="text-sm text-slate-500">{{ patients.length }} patients</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100 text-sm">
                        <thead class="text-left text-slate-500">
                            <tr>
                                <th class="py-3 pr-4">Patient</th>
                                <th class="py-3 pr-4">Phone</th>
                                <th class="py-3 pr-4">DOB</th>
                                <th class="py-3 pr-4">Emergency contact</th>
                                <th class="py-3 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr v-for="patient in patients" :key="patient.id">
                                <td class="py-3 pr-4">
                                    <div class="font-medium text-slate-900">{{ patient.name }}</div>
                                    <div class="text-slate-500">{{ patient.email }}</div>
                                </td>
                                <td class="py-3 pr-4 text-slate-600">{{ patient.phone || 'Not set' }}</td>
                                <td class="py-3 pr-4 text-slate-600">{{ patient.date_of_birth || 'Not set' }}</td>
                                <td class="py-3 pr-4 text-slate-600">
                                    {{ patient.emergency_contact_name || 'Not set' }}
                                    <div class="text-xs text-slate-500">{{ patient.emergency_contact_phone || '' }}</div>
                                </td>
                                <td class="py-3 text-right">
                                    <div class="flex justify-end gap-2">
                                        <Button variant="outline" class="rounded-xl" @click="openEdit(patient)">Edit</Button>
                                        <Button variant="destructive" class="rounded-xl" @click="destroyPatient(patient.id)">Delete</Button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <Dialog v-model:open="dialogOpen">
                <DialogContent class="max-w-3xl">
                    <DialogHeader>
                        <DialogTitle>{{ dialogTitle }}</DialogTitle>
                        <DialogDescription>Maintain patient demographics, contacts, and account access.</DialogDescription>
                    </DialogHeader>

                    <form class="space-y-6" @submit.prevent="submit">
                        <PatientProfileForm :form="form" :preview="currentPreview" />
                        <div class="flex justify-end gap-3">
                            <Button type="button" variant="outline" class="rounded-xl" @click="dialogOpen = false">Cancel</Button>
                            <Button type="submit" class="rounded-xl" :disabled="form.processing">
                                {{ editingId ? 'Save changes' : 'Create patient' }}
                            </Button>
                        </div>
                    </form>
                </DialogContent>
            </Dialog>
        </div>
    </AppLayout>
</template>
