<script setup lang="ts">
import InputError from '@/components/InputError.vue';
import ProfilePhotoField from '@/components/ProfilePhotoField.vue';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';

defineProps<{
    form: any;
    preview?: string | null;
}>();
</script>

<template>
    <div class="grid gap-4 md:grid-cols-2">
        <div class="grid gap-2">
            <Label for="patient_name">Name</Label>
            <Input id="patient_name" v-model="form.name" />
            <InputError :message="form.errors.name" />
        </div>
        <div class="grid gap-2">
            <Label for="patient_email">Email</Label>
            <Input id="patient_email" type="email" v-model="form.email" />
            <InputError :message="form.errors.email" />
        </div>
        <div class="grid gap-2">
            <Label for="patient_password">Password</Label>
            <Input id="patient_password" type="password" v-model="form.password" />
            <InputError :message="form.errors.password" />
        </div>
        <div class="grid gap-2">
            <Label for="patient_password_confirmation">Confirm password</Label>
            <Input id="patient_password_confirmation" type="password" v-model="form.password_confirmation" />
        </div>
        <div class="grid gap-2">
            <Label for="patient_phone">Phone</Label>
            <Input id="patient_phone" v-model="form.phone" />
            <InputError :message="form.errors.phone" />
        </div>
        <div class="grid gap-2">
            <Label for="patient_dob">Date of birth</Label>
            <Input id="patient_dob" type="date" v-model="form.date_of_birth" />
            <InputError :message="form.errors.date_of_birth" />
        </div>
        <div class="grid gap-2">
            <Label for="patient_gender">Gender</Label>
            <select
                id="patient_gender"
                v-model="form.gender"
                class="rounded-xl border border-slate-200 px-3 py-2 text-sm text-slate-900 shadow-xs focus:border-sky-500 focus:outline-none"
            >
                <option value="">Select gender</option>
                <option value="male">Male</option>
                <option value="female">Female</option>
                <option value="non_binary">Non-binary</option>
            </select>
            <InputError :message="form.errors.gender" />
        </div>
        <div class="grid gap-2 md:col-span-2">
            <Label for="patient_address">Address</Label>
            <textarea
                id="patient_address"
                v-model="form.address"
                class="min-h-24 rounded-xl border border-slate-200 px-3 py-2 text-sm text-slate-900 shadow-xs focus:border-sky-500 focus:outline-none"
            />
            <InputError :message="form.errors.address" />
        </div>
        <div class="grid gap-2">
            <Label for="emergency_contact_name">Emergency contact name</Label>
            <Input id="emergency_contact_name" v-model="form.emergency_contact_name" />
            <InputError :message="form.errors.emergency_contact_name" />
        </div>
        <div class="grid gap-2">
            <Label for="emergency_contact_phone">Emergency contact phone</Label>
            <Input id="emergency_contact_phone" v-model="form.emergency_contact_phone" />
            <InputError :message="form.errors.emergency_contact_phone" />
        </div>
        <div class="md:col-span-2">
            <ProfilePhotoField :form="form" :preview="preview" />
            <InputError class="mt-2" :message="form.errors.profile_photo" />
        </div>
    </div>
</template>
