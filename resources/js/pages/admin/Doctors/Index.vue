<script setup lang="ts">
import DoctorProfileForm from '@/components/forms/DoctorProfileForm.vue';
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
    doctors: Array<Record<string, any>>;
}>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Admin', href: route('admin.dashboard') },
    { title: 'Doctors', href: route('admin.doctors.index') },
];

const dialogOpen = ref(false);
const editingId = ref<number | null>(null);
const currentPreview = ref<string | null>(null);

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
    specialty: '',
    phone: '',
    room: '',
    biography: '',
    consultation_fee: '',
    profile_photo: null as File | null,
});

const dialogTitle = computed(() => (editingId.value ? 'Edit doctor' : 'Add doctor'));

function openCreate() {
    editingId.value = null;
    currentPreview.value = null;
    form.reset();
    form.clearErrors();
    dialogOpen.value = true;
}

function openEdit(doctor: Record<string, any>) {
    editingId.value = doctor.id;
    currentPreview.value = doctor.profile_photo_url;
    form.name = doctor.name;
    form.email = doctor.email;
    form.password = '';
    form.password_confirmation = '';
    form.specialty = doctor.specialty ?? '';
    form.phone = doctor.phone ?? '';
    form.room = doctor.room ?? '';
    form.biography = doctor.biography ?? '';
    form.consultation_fee = doctor.consultation_fee ?? '';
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
        form.transform((data) => ({ ...data, _method: 'put' })).post(route('admin.doctors.update', editingId.value), options);
        return;
    }

    form.transform((data) => data);
    form.post(route('admin.doctors.store'), options);
}

function destroyDoctor(id: number) {
    if (window.confirm('Delete this doctor account?')) {
        router.delete(route('admin.doctors.destroy', id), { preserveScroll: true });
    }
}

function search(event: Event) {
    const value = (event.target as HTMLInputElement).value;
    router.get(route('admin.doctors.index'), { search: value }, { preserveState: true, replace: true });
}
</script>

<template>
    <Head title="Doctors" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="space-y-6">
            <PageIntro title="Doctor management" description="Create doctor accounts, upload profile images, and keep specialties current.">
                <Button class="rounded-2xl" @click="openCreate">Add doctor</Button>
            </PageIntro>

            <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="mb-4 flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                    <Input :default-value="filters.search" placeholder="Search by doctor name or specialty" class="md:max-w-sm" @input="search" />
                    <p class="text-sm text-slate-500">{{ doctors.length }} doctors</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100 text-sm">
                        <thead class="text-left text-slate-500">
                            <tr>
                                <th class="py-3 pr-4">Doctor</th>
                                <th class="py-3 pr-4">Specialty</th>
                                <th class="py-3 pr-4">Room</th>
                                <th class="py-3 pr-4">Phone</th>
                                <th class="py-3 pr-4">Schedules</th>
                                <th class="py-3 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr v-for="doctor in doctors" :key="doctor.id">
                                <td class="py-3 pr-4">
                                    <div class="font-medium text-slate-900">{{ doctor.name }}</div>
                                    <div class="text-slate-500">{{ doctor.email }}</div>
                                </td>
                                <td class="py-3 pr-4 text-slate-600">{{ doctor.specialty }}</td>
                                <td class="py-3 pr-4 text-slate-600">{{ doctor.room || 'Not set' }}</td>
                                <td class="py-3 pr-4 text-slate-600">{{ doctor.phone || 'Not set' }}</td>
                                <td class="py-3 pr-4 text-slate-600">{{ doctor.schedule_count }}</td>
                                <td class="py-3 text-right">
                                    <div class="flex justify-end gap-2">
                                        <Button variant="outline" class="rounded-xl" @click="openEdit(doctor)">Edit</Button>
                                        <Button variant="destructive" class="rounded-xl" @click="destroyDoctor(doctor.id)">Delete</Button>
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
                        <DialogDescription>Manage credentials and professional details for clinic doctors.</DialogDescription>
                    </DialogHeader>

                    <form class="space-y-6" @submit.prevent="submit">
                        <DoctorProfileForm :form="form" :preview="currentPreview" />
                        <div class="flex justify-end gap-3">
                            <Button type="button" variant="outline" class="rounded-xl" @click="dialogOpen = false">Cancel</Button>
                            <Button type="submit" class="rounded-xl" :disabled="form.processing">
                                {{ editingId ? 'Save changes' : 'Create doctor' }}
                            </Button>
                        </div>
                    </form>
                </DialogContent>
            </Dialog>
        </div>
    </AppLayout>
</template>
