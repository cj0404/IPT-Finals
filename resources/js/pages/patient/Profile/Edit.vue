<script setup lang="ts">
import PatientProfileForm from '@/components/forms/PatientProfileForm.vue';
import PageIntro from '@/components/PageIntro.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { Button } from '@/components/ui/button';
import type { BreadcrumbItem } from '@/types';
import { Head, useForm } from '@inertiajs/vue3';

const props = defineProps<{
    patient: Record<string, any>;
}>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Patient', href: route('patient.dashboard') },
    { title: 'Profile', href: route('patient.profile.edit') },
];

const form = useForm({
    name: props.patient.name ?? '',
    email: props.patient.email ?? '',
    password: '',
    password_confirmation: '',
    phone: props.patient.phone ?? '',
    date_of_birth: props.patient.date_of_birth ?? '',
    gender: props.patient.gender ?? '',
    address: props.patient.address ?? '',
    emergency_contact_name: props.patient.emergency_contact_name ?? '',
    emergency_contact_phone: props.patient.emergency_contact_phone ?? '',
    profile_photo: null as File | null,
});

function submit() {
    form.transform((data) => ({ ...data, _method: 'put' })).post(route('patient.profile.update'), {
        forceFormData: true,
        preserveScroll: true,
    });
}
</script>

<template>
    <Head title="Patient Profile" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="space-y-6">
            <PageIntro title="Patient profile" description="Keep your contact details and emergency information current before your next visit." />

            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <form class="space-y-6" @submit.prevent="submit">
                    <PatientProfileForm :form="form" :preview="patient.profile_photo_url" />
                    <div class="flex justify-end">
                        <Button type="submit" class="rounded-xl" :disabled="form.processing">Save profile</Button>
                    </div>
                </form>
            </div>
        </div>
    </AppLayout>
</template>
