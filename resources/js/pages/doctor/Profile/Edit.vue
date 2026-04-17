<script setup lang="ts">
import DoctorProfileForm from '@/components/forms/DoctorProfileForm.vue';
import PageIntro from '@/components/PageIntro.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { Button } from '@/components/ui/button';
import type { BreadcrumbItem } from '@/types';
import { Head, useForm } from '@inertiajs/vue3';

const props = defineProps<{
    doctor: Record<string, any>;
}>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Doctor', href: route('doctor.dashboard') },
    { title: 'Profile', href: route('doctor.profile.edit') },
];

const form = useForm({
    name: props.doctor.name ?? '',
    email: props.doctor.email ?? '',
    password: '',
    password_confirmation: '',
    specialty: props.doctor.specialty ?? '',
    phone: props.doctor.phone ?? '',
    room: props.doctor.room ?? '',
    biography: props.doctor.biography ?? '',
    consultation_fee: props.doctor.consultation_fee ?? '',
    profile_photo: null as File | null,
});

function submit() {
    form.transform((data) => ({ ...data, _method: 'put' })).post(route('doctor.profile.update'), {
        forceFormData: true,
        preserveScroll: true,
    });
}
</script>

<template>
    <Head title="Doctor Profile" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="space-y-6">
            <PageIntro title="Doctor profile" description="Keep your public clinic profile up to date for staff and patients." />

            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <form class="space-y-6" @submit.prevent="submit">
                    <DoctorProfileForm :form="form" :preview="doctor.profile_photo_url" />
                    <div class="flex justify-end">
                        <Button type="submit" class="rounded-xl" :disabled="form.processing">Save profile</Button>
                    </div>
                </form>
            </div>
        </div>
    </AppLayout>
</template>
